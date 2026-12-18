# University Complaint Management System

UCMS gives students one place to submit campus complaints, track progress, and read staff responses. Administrators can review supporting documents, update cases, and follow the history of each decision.

A team project for Software Engineering at Dong-Eui University, built with **PHP 8.1+**, **MySQL or MariaDB**, **Apache 2.4**, and **JavaScript**.

[Student experience](#student-experience) · [Administrator workspace](#administrator-workspace) · [Local setup](#local-setup) · [Security and testing](#security-and-testing) · [Contributors](#contributors)

## Student experience

After signing in, students can see how many complaints are pending, in progress, or resolved. Opening a case shows the administrator’s reply and the status history.

![Student dashboard with four complaints and a breakdown by status](docs/screenshots/student-dashboard.png)

<details>
<summary>View the complaint submission form</summary>

Students select a category, describe the issue, and optionally attach one PDF, PNG, or JPEG file up to 5 MiB. Each complaint belongs to the signed-in account.

![Submission form with title, category, description and supporting document fields](docs/screenshots/student-submit_complaint.png)

</details>

## Administrator workspace

The dashboard summarizes the queue and links directly to recent cases. Administrators can open a complaint, review its evidence, and record a response. Status changes appear in the student’s history and the administrative log.

![Administrator dashboard with six fictional complaints and links to review recent cases](docs/screenshots/admin-dashboard.png)

<details>
<summary>View the complaint queue and status filter</summary>

Filter by **Pending**, **In Progress**, **Resolved**, or **Rejected** to find cases that need attention. Administrators can also deactivate student accounts to end protected access.

![Complaint queue filtered by status with case titles, categories and review links](docs/screenshots/admin-view_complaint.png)

</details>

All four screenshots use fictional accounts, student numbers, and case records from a disposable database.

## Local setup

Use XAMPP on Windows with Apache, MySQL or MariaDB, Composer, and PHP extensions PDO MySQL, Fileinfo, and OpenSSL. Enable Apache `mod_rewrite` and allow the project’s [access rules](.htaccess). Use a local development environment with sample data.

### 1. Install the application

```powershell
Set-Location C:\xampp\htdocs
git clone https://github.com/deurai000/University_Complaint_Management_System.git
Set-Location University_Complaint_Management_System
composer install
```

Start Apache and MySQL in XAMPP. Import [the SQL schema](database/ucms_database.sql) in [local phpMyAdmin](http://localhost/phpmyadmin/). It creates `ucms_db` with five tables for users, complaints, status history, administrator logs, and password resets.

### 2. Configure the database and application

[Database configuration](config/db.php) and [application settings](config/settings.php) read environment variables. Set them for both Apache and command-line PHP when overriding defaults.

| Variables | Purpose |
| --- | --- |
| `UCMS_DB_HOST`, `UCMS_DB_NAME` | Default to `localhost` and `ucms_db`. |
| `UCMS_DB_USER`, `UCMS_DB_PASSWORD` | The XAMPP defaults are `root` and an empty password. Use a dedicated account with limited privileges for any shared environment. |
| `UCMS_BASE_URL`, `UCMS_APP_URL` | Set the application path and absolute URL for links, including password resets. |
| `UCMS_UPLOAD_DIR` | Defaults to `uploads/complaints/`. Prefer a writable location outside the web root. |

### 3. Create an administrator

The [command-line setup script](database/seed_admin.php) creates an account or resets the password and reactivates an existing administrator with the same email. Use at least eight characters including an uppercase letter, a digit, and a symbol.

Open PowerShell in the project directory and execute:

```powershell
$env:UCMS_ADMIN_EMAIL = 'admin@ucms.local'
$secret = Read-Host 'Admin password' -AsSecureString
$env:UCMS_ADMIN_PASSWORD = [System.Net.NetworkCredential]::new('', $secret).Password

try {
    & C:\xampp\php\php.exe database/seed_admin.php
} finally {
    Remove-Item Env:UCMS_ADMIN_PASSWORD
    Remove-Item Env:UCMS_ADMIN_EMAIL
    Remove-Variable secret
}
```

### 4. Sign in and configure recovery

Open the [student portal](http://localhost/University_Complaint_Management_System/) to register a sample account. Use the [administrator login](http://localhost/University_Complaint_Management_System/auth/admin_login.php) in a separate browser profile to review submissions.

For email recovery, copy [the SMTP template](config/mail.example.php) to `config/mail.local.php` and configure your mail provider, or use the environment variables in [config/mail.php](config/mail.php). Keep credentials and evidence out of Git. Use a test mailbox for delivery checks.

## Security and testing

The application checks user roles, active-account status, and complaint ownership. [Attachment downloads](attachment.php) require the owning student or an active administrator. Other controls include password hashing, session ID regeneration on login, CSRF tokens, PDO prepared statements, output escaping, and expiring single-use reset tokens.

Run the [HTTP regression suite](tests/regression.py) against a local database server with Python 3.9+ and a test account allowed to create and drop databases. The suite creates a randomly named database, temporary sessions, and separate uploads. It uses seeded reset tokens and sends no email.

```powershell
python tests/regression.py --php C:/xampp/php/php.exe
composer audit --locked
```

**Verification:** 38 regression checks passed with PHP 8.2 and MariaDB. Coverage included role separation, CSRF rejection, attachment access, status history, account deactivation, reset-token reuse, and logout. A separate local Apache check confirmed that protected paths rejected direct requests while public CSS loaded.

### Deployment limits

UCMS is an academic prototype for authenticated students and administrators. Anonymous reports and departmental accounts are outside its scope.

- Before collecting real complaints, configure HTTPS, secure session cookies, login and recovery rate limits, and restricted database privileges.
- Verify upload isolation on the actual server. PHP’s built-in server does not enforce Apache access rules.
- Review simultaneous case edits and make account changes and their audit records atomic.
- Test live SMTP delivery and restore both the database and attachment directory from a protected backup. Load testing and user acceptance remain open.

## Contributors

| Team member | Role | Contribution |
| --- | --- | --- |
| Saurav Upadhyaya | Product Owner / Analyst | Requirements and frontend development |
| Sophiya Shree Rijal | Scrum Master / Developer | Project coordination and management |
| Samir Rai | Lead Architect / Developer | Architecture, backend, and database |
| Subash Karki | QA Lead / Developer | Testing and release engineering |

**Dong-Eui University** · Department of Intelligence Computing · Software Engineering (502098) · Fall 2026

Instructor — Dr. Hamdi Abdurhman

Email delivery uses [PHPMailer 7.5.0](vendor/phpmailer/phpmailer/) under its [LGPL 2.1 license](vendor/phpmailer/phpmailer/LICENSE).
