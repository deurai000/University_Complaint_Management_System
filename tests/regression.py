"""UCMS HTTP regression checks using a disposable database, accounts and uploads.

Run: python tests/regression.py --php C:/xampp/php/php.exe
Requires the local MySQL service and permission to create/drop a test database.
No email is sent. SMTP delivery and visual browser checks remain manual.
"""
import argparse
import hashlib
import http.cookiejar
import json
import os
from pathlib import Path
import re
import secrets
import socket
import subprocess
import tempfile
import time
import urllib.error
import urllib.parse
import urllib.request

ROOT = Path(__file__).resolve().parents[1]
parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument('--php', default='php')
parser.add_argument('--report', type=Path)
args = parser.parse_args()
dbname = 'ucms_test_' + secrets.token_hex(6)
env = dict(os.environ, UCMS_DB_NAME=dbname, UCMS_BASE_URL='')
results = []

PHP_DB = r'''
$input = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR);
$name = getenv('UCMS_DB_NAME');
if (!preg_match('/\Aucms_test_[a-f0-9]{12}\z/', $name)) { throw new Exception('Unsafe test database'); }
$pdo = new PDO('mysql:host=' . (getenv('UCMS_DB_HOST') ?: 'localhost') . ';charset=utf8mb4',
    getenv('UCMS_DB_USER') ?: 'root', getenv('UCMS_DB_PASSWORD') ?: '',
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
if ($input['action'] === 'create') { $pdo->exec("CREATE DATABASE `$name` CHARACTER SET utf8mb4"); exit('{}'); }
if ($input['action'] === 'drop') { $pdo->exec("DROP DATABASE IF EXISTS `$name`"); exit('{}'); }
$pdo->exec("USE `$name`");
if ($input['action'] === 'schema') { $pdo->exec($input['sql']); exit('{}'); }
if ($input['action'] === 'hash') { echo json_encode(password_hash($input['password'], PASSWORD_DEFAULT)); exit; }
$stmt = $pdo->prepare($input['sql']);
$stmt->execute($input['params'] ?? []);
echo json_encode(['rows' => $stmt->columnCount() ? $stmt->fetchAll() : [], 'id' => $pdo->lastInsertId()]);
'''


def db(action='query', **data):
    run = subprocess.run([args.php, '-r', PHP_DB], input=json.dumps(dict(action=action, **data)),
                         text=True, capture_output=True, env=env, check=True)
    return json.loads(run.stdout)


def query(sql, params=()):
    return db(sql=sql, params=params)


def check(label, condition):
    if not condition:
        raise AssertionError(label)
    results.append({'check': label, 'result': 'PASS'})
    print('PASS ' + label, flush=True)


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None


class Browser:
    def __init__(self):
        self.client = urllib.request.build_opener(
            urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()), NoRedirect())

    def request(self, path, data=None, content_type=None):
        if isinstance(data, dict):
            data = urllib.parse.urlencode(data).encode()
        req = urllib.request.Request(base + path, data=data)
        if content_type:
            req.add_header('Content-Type', content_type)
        try:
            response = self.client.open(req, timeout=10)
        except urllib.error.HTTPError as error:
            response = error
        return response.code, response.read().decode('utf-8', errors='replace'), response.headers

    def token(self, path):
        code, body, _ = self.request(path)
        assert code == 200, (path, code)
        found = re.search(r'name="csrf_token"\s+value="([a-f0-9]+)"', body)
        assert found, path
        return found.group(1)

    def login(self, email, password='Testpass1!', admin=False):
        path = '/auth/admin_login.php' if admin else '/auth/login.php'
        return self.request(path, {'csrf_token': self.token(path), 'email': email, 'password': password})


server = None
created = False
try:
    db('create')
    created = True
    schema = (ROOT / 'database/ucms_database.sql').read_text()
    schema = re.sub(r'CREATE DATABASE.*?;|USE ucms_db;', '', schema, flags=re.S)
    db('schema', sql=schema)
    setup_env = dict(env, UCMS_ADMIN_EMAIL='setup@example.test', UCMS_ADMIN_PASSWORD='Setupcheck1!')
    subprocess.run([args.php, str(ROOT / 'database/seed_admin.php')], env=setup_env, check=True, capture_output=True)
    check('CLI administrator setup creates account', len(query("SELECT id FROM users WHERE email='setup@example.test' AND role='admin'")['rows']) == 1)
    setup_env['UCMS_ADMIN_PASSWORD'] = 'Updatedsetup2!'
    subprocess.run([args.php, str(ROOT / 'database/seed_admin.php')], env=setup_env, check=True, capture_output=True)
    check('CLI administrator setup updates existing account', len(query("SELECT id FROM users WHERE email='setup@example.test'")['rows']) == 1)
    query('DELETE FROM users')
    query('ALTER TABLE users AUTO_INCREMENT = 1')
    password = db('hash', password='Testpass1!')
    for name, email, number, role in [
        ('Test Student', 'student@example.test', '12345678', 'student'),
        ('Other Student', 'other@example.test', '87654321', 'student'),
        ('Test Admin', 'admin@example.test', None, 'admin')]:
        query('INSERT INTO users (full_name,email,student_number,password_hash,role) VALUES (?,?,?,?,?)',
              [name, email, number, password, role])

    with tempfile.TemporaryDirectory(prefix='ucms-regression-') as directory:
        temp = Path(directory).resolve()
        uploads = temp / 'uploads'
        uploads.mkdir()
        sessions = temp / 'sessions'
        sessions.mkdir()
        env['UCMS_UPLOAD_DIR'] = str(uploads)
        with socket.socket() as sock:
            sock.bind(('127.0.0.1', 0))
            port = sock.getsockname()[1]
        base = f'http://127.0.0.1:{port}'
        env['UCMS_APP_URL'] = base
        with (temp / 'server.log').open('w') as log:
            server = subprocess.Popen([args.php, '-d', f'session.save_path={sessions}', '-d',
                'upload_max_filesize=6M', '-d', 'post_max_size=8M', '-S', f'127.0.0.1:{port}', '-t', str(ROOT)],
                env=env, stdout=log, stderr=log)
            try:
                guest, student, other, admin = Browser(), Browser(), Browser(), Browser()
                for attempt in range(50):
                    try:
                        guest.request('/auth/login.php')
                        break
                    except urllib.error.URLError:
                        time.sleep(0.1)
                check('TC-01 unauthenticated page redirects', guest.request('/student/dashboard.php')[0] == 302)
                check('Administrator setup blocked over HTTP', guest.request('/database/seed_admin.php')[0] == 403)
                check('TC-05 anonymous submission rejected', guest.request('/student/submit_complaint.php', {'title': 'Anonymous'})[0] == 302)
                check('TC-03 incorrect password rejected', 'Invalid email or password' in guest.login('student@example.test', 'wrong')[1])
                check('Malformed login is handled', guest.request('/auth/login.php', {'csrf_token': guest.token('/auth/login.php'), 'email[]': 'x', 'password[]': 'x'})[0] == 200)
                check('TC-02 student login', student.login('student@example.test')[0] == 302)
                check('Other student login', other.login('other@example.test')[0] == 302)
                check('TC-07 student cannot access admin', student.request('/admin/dashboard.php')[0] == 403)
                check('TC-08 admin login and list', admin.login('admin@example.test', admin=True)[0] == 302 and admin.request('/admin/view_complaint.php')[0] == 200)
                token = student.token('/student/submit_complaint.php')
                check('CSRF rejection', student.request('/student/submit_complaint.php', {'csrf_token': 'bad'})[0] == 419)
                description = "Broken room <script>alert('x')</script> ' OR 1=1 --"
                fields = {'csrf_token': token, 'title': 'Broken classroom', 'category': 'Facilities', 'description': description}
                for bad in [{'title': 'Room 123'}, {'category[]': 'Facilities'}, {'description[]': 'x'}]:
                    payload = dict(fields)
                    for key in bad:
                        payload.pop(key.removesuffix('[]'), None)
                    payload.update(bad)
                    code, body, _ = student.request('/student/submit_complaint.php', payload)
                    check('TC-10 invalid complaint ' + next(iter(bad)), code == 200 and 'alert error' in body)
                check('TC-10 invalid input not persisted', not query('SELECT id FROM complaints')['rows'])
                boundary = 'UCMS' + secrets.token_hex(8)
                parts = []
                for key, value in fields.items():
                    parts.append(f'--{boundary}\r\nContent-Disposition: form-data; name="{key}"\r\n\r\n{value}\r\n')
                parts.append(f'--{boundary}\r\nContent-Disposition: form-data; name="attachment"; filename="evidence.pdf"\r\nContent-Type: application/pdf\r\n\r\n%PDF-1.4\nUCMS test evidence\n%%EOF\r\n--{boundary}--\r\n')
                check('TC-04 complaint and attachment saved', student.request('/student/submit_complaint.php', ''.join(parts).encode(), f'multipart/form-data; boundary={boundary}')[0] == 302)
                complaint = query('SELECT * FROM complaints')['rows'][0]
                cid = complaint['id']
                check('FR-03 ownership and initial history', complaint['student_id'] == 1 and complaint['status'] == 'Pending' and len(query('SELECT * FROM complaint_status_history')['rows']) == 1)
                check('TC-06 complaint isolation', other.request(f'/student/complaint_details.php?id={cid}')[0] == 404)
                body = student.request(f'/student/complaint_details.php?id={cid}')[1]
                check('TC-11 escaped script and literal SQL text', '&lt;script&gt;' in body and '<script>alert' not in body and complaint['description'] == description)
                check('Attachment owner access', student.request(f'/attachment.php?id={cid}')[1].startswith('%PDF'))
                check('Attachment administrator access', admin.request(f'/attachment.php?id={cid}')[0] == 200)
                check('Attachment other student denied', other.request(f'/attachment.php?id={cid}')[0] == 404)
                check('Attachment anonymous denied', guest.request(f'/attachment.php?id={cid}')[0] == 302)
                form = {'csrf_token': admin.token(f'/admin/complaint_details.php?id={cid}'), 'complaint_id': cid, 'status': 'Resolved', 'response': 'The classroom has been repaired.'}
                check('TC-09 status update', admin.request('/admin/update_status.php', form)[0] == 302)
                check('TC-09 status/history/log persistence', query('SELECT status FROM complaints WHERE id=?', [cid])['rows'][0]['status'] == 'Resolved' and len(query('SELECT * FROM complaint_status_history')['rows']) == 2 and len(query('SELECT * FROM admin_logs')['rows']) == 1)
                check('TC-09 student sees response', 'The classroom has been repaired.' in student.request(f'/student/complaint_details.php?id={cid}')[1])
                admin.request('/admin/update_status.php', dict(form, status='Unknown'))
                check('Invalid status rejected', query('SELECT status FROM complaints WHERE id=?', [cid])['rows'][0]['status'] == 'Resolved')
                admin.request('/admin/manage_users.php', {'csrf_token': admin.token('/admin/manage_users.php'), 'user_id': 2})
                check('Deactivation ends protected access', other.request('/student/submit_complaint.php')[0] == 302 and other.request(f'/attachment.php?id={cid}')[0] == 302)
                check('Inactive login rejected', 'Invalid email or password' in other.login('other@example.test')[1])

                reset_token = secrets.token_hex(32)
                query('INSERT INTO password_resets(user_id,token_hash,expires_at) VALUES (1,?,DATE_ADD(NOW(), INTERVAL 1 HOUR))', [hashlib.sha256(reset_token.encode()).hexdigest()])
                reset_path = '/auth/reset_password.php?token=' + reset_token
                payload = {'csrf_token': guest.token(reset_path), 'token': reset_token, 'new_password': 'Changedpass2!', 'confirm_password': 'Changedpass2!'}
                check('TC-13 reset handler (seeded token, no SMTP)', guest.request('/auth/reset_password.php', payload)[0] == 302)
                check('TC-13 new password login', Browser().login('student@example.test', 'Changedpass2!')[0] == 302)
                check('TC-14 used token rejected', 'invalid or has expired' in guest.request('/auth/reset_password.php', dict(payload, new_password='Againpass3!', confirm_password='Againpass3!'))[1])
                expired = secrets.token_hex(32)
                query('INSERT INTO password_resets(user_id,token_hash,expires_at) VALUES (1,?,DATE_SUB(NOW(), INTERVAL 1 HOUR))', [hashlib.sha256(expired.encode()).hexdigest()])
                for token in [expired, '0'*64]:
                    check('TC-14 expired/invalid token rejected', 'invalid or has expired' in guest.request('/auth/reset_password.php', dict(payload, token=token))[1])
                check('TC-14 password unchanged by rejected resets', Browser().login('student@example.test', 'Changedpass2!')[0] == 302)
                student.request('/auth/logout.php')
                check('TC-12 logout invalidates access', student.request('/student/dashboard.php')[0] == 302)
                # Break only the disposable database to test safe error responses.
                query('RENAME TABLE complaints TO complaints_unavailable')
                code, body, _ = admin.request('/admin/view_complaint.php')
                check('FR-10 database failure is safe', code == 500 and 'SQLSTATE' not in body and 'Stack trace' not in body and 'Unable to complete' in body)
            finally:
                server.terminate()
                server.wait(timeout=10)
                server = None
except Exception as error:
    results.append({'check': str(error), 'result': 'FAIL'})
    raise
finally:
    if server:
        server.terminate()
        server.wait(timeout=10)
    if created:
        db('drop')
    if args.report:
        args.report.write_text(json.dumps({'checks': results, 'manual_pending': ['TC-13 real SMTP email delivery', 'Visual/browser compatibility and user acceptance', 'Apache direct upload blocking (separate check)', 'Backup restoration']}, indent=2), encoding='utf-8')
