# University Complaint Management System (UCMS)

## Overview

The University Complaint Management System (UCMS) is a web-based application that enables university students to submit and track complaints while administrators review, respond to and manage them.

Developed as an academic Software Engineering project for the Department of Intelligence Computing at Dong-Eui University, the system supports two user roles: Student and Administrator.

UCMS aims to improve complaint management, communication, transparency and administrative accountability through a centralized platform.

## Features

### Student

- Account registration and authentication.
- Complaint submission with optional attachments.
- Complaint status tracking and response history.
- Profile management and password changes.
- Email-based password recovery.

### Administrator

- Role-based administrator authentication.
- Dashboard and complaint management.
- Complaint filtering, status updates and responses.
- Student account activation and deactivation.
- Administrative activity logging.

## Technology Stack

| Component | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP 8.1+ |
| Database | MySQL / MariaDB |
| Database Access | PHP Data Objects (PDO) |
| Web Server | Apache 2.4 |
| Development Environment | XAMPP |
| Email Library | PHPMailer 7.2.0 |
| Dependency Management | Composer |
| Version Control | Git and GitHub |
| Testing | Python 3.9+ |

## System Architecture

UCMS follows a client-server architecture with a lightweight layered design.

| Layer / Component | Responsibility |
|---|---|
| Presentation Layer | HTML, CSS and JavaScript user interfaces |
| Application Layer | PHP authentication, validation and complaint management |
| Data Layer | MySQL/MariaDB database access through PDO |
| File Storage | Protected complaint attachment storage |
| External Service | SMTP email delivery through PHPMailer |

The application uses procedural PHP with shared functions and reusable components to improve maintainability and reduce code duplication.

## Project Structure

| File / Directory | Description |
|---|---|
| `admin/` | Administrator operations |
| `auth/` | Authentication and password recovery |
| `assets/` | CSS and JavaScript resources |
| `config/` | Database, email and application configuration |
| `database/` | Database schema and administrator setup |
| `includes/` | Shared functions, layouts and security |
| `student/` | Student operations |
| `uploads/` | Protected complaint attachments |
| `tests/` | Automated regression tests |
| `vendor/` | Composer dependencies |
| `attachment.php` | Authorized attachment access |
| `index.php` | Application landing page |
| `composer.json` | Dependency configuration |
| `composer.lock` | Locked dependency versions |
| `.htaccess` | Apache configuration and access restrictions |
| `.gitignore` | Files excluded from version control |
| `README.md` | Project documentation |

## Installation and Configuration

### 1. Requirements

- XAMPP with PHP 8.1 or newer.
- MySQL or MariaDB.
- PDO MySQL, Fileinfo and OpenSSL extensions.
- Apache mod_rewrite and .htaccess support.
- Composer.
- Git (optional, for cloning the repository).
- Python 3.9+ for regression testing.

### 2. Project Setup

Open PowerShell and clone the repository into the XAMPP `htdocs` directory:

```powershell
cd C:\xampp\htdocs
git clone https://github.com/deurai000/University_Complaint_Management_System.git
cd University_Complaint_Management_System
composer install
```

Alternatively, download the repository as a ZIP file and extract it into:

`C:\xampp\htdocs\University_Complaint_Management_System`

If using the ZIP file, open a terminal in the extracted project directory and install the dependencies:

```powershell
composer install
```

Start Apache and MySQL using the XAMPP Control Panel.

### 3. Database Setup

Open phpMyAdmin:

http://localhost/phpmyadmin/

Import the following SQL file:

`database/ucms_database.sql`

The SQL script creates the `ucms_db` database and its five required tables.

Default database configuration:

| Setting | Value |
|---|---|
| Host | localhost |
| Database | ucms_db |
| Username | root |
| Password | Empty |

Database connection settings are located in:

`config/db.php`

When using a different database name, update the SQL script and database configuration accordingly.

The default database credentials are intended for local development only.

### 4. Administrator Setup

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

The script creates an administrator account or updates the password of an existing administrator.

For security, the script can only be executed from the command line.

**Administrator credentials:**

- Email: `admin@ucms.local`
- Password: The password selected during administrator setup.

### 5. Email Configuration

Copy the example email configuration file:

```powershell
Copy-Item config/mail.example.php config/mail.local.php
```

Configure the SMTP credentials in `config/mail.local.php` to enable email-based password recovery.

Do not commit private credentials or local email configuration files to GitHub.

### 6. Run the Application

**Application:**

http://localhost/University_Complaint_Management_System/

**Administrator login:**

http://localhost/University_Complaint_Management_System/auth/admin_login.php

## Database Design

The system uses five relational database tables.

| Table | Purpose |
|---|---|
| `users` | Student and administrator accounts |
| `complaints` | Complaint records and administrator responses |
| `complaint_status_history` | Complaint status history |
| `admin_logs` | Administrative activity records |
| `password_resets` | Password recovery tokens |

The database supports user authentication, complaint ownership, status tracking, administrative accountability and password recovery.

## Complaint Workflow

1. A student registers and logs in.
2. The student submits a complaint with an optional attachment.
3. The complaint is assigned Pending status.
4. An administrator reviews the complaint and provides a response.
5. The administrator updates the complaint status.
6. The student views the updated status and response history.

### Supported Complaint Statuses

- Pending
- In Progress
- Resolved
- Rejected

Administrators can select any supported status. The system does not enforce a fixed forward-only status transition sequence.

## Attachment Management

- Supported formats: PDF, PNG and JPEG.
- Maximum file size: 5 MiB.
- Uploaded files are renamed and stored in `uploads/complaints/`.
- Generated filenames are stored in the database.
- Attachments are accessible only to the owning active student or an active administrator.
- Direct HTTP access to uploaded files is restricted.
- Authorized attachment delivery is handled through `attachment.php`.

## Security

UCMS implements the following security mechanisms:

- Password hashing and verification.
- Session-based authentication.
- Role-based access control.
- Active-account validation.
- Complaint ownership validation.
- Cross-Site Request Forgery (CSRF) protection.
- PDO prepared statements.
- Server-side input validation.
- HTML output escaping.
- File upload validation.
- Protected attachment access.
- Single-use password recovery tokens with one-hour expiration.

Private configuration credentials and uploaded complaint evidence must not be committed to the public repository.

## Configuration Management

Git and GitHub are used for source-code version control and change tracking.

The recommended development workflow is:

1. Identify the required change.
2. Create a development branch.
3. Implement and test the modification.
4. Commit the changes with a descriptive message.
5. Review and integrate the changes into the main branch.

Composer manages external dependencies, while `composer.lock` maintains consistent dependency versions.

Local SMTP configuration and uploaded complaint evidence are excluded from version control.

## Testing

The system includes an automated Python regression test suite covering application behavior and database operations.

Run the tests from the project directory:

```powershell
python tests/regression.py --php C:/xampp/php/php.exe
```

Testing requires Python 3.9+, a running MySQL server and database creation and deletion permissions.

The regression suite uses a temporary database to avoid modifying existing application records.

### Test Coverage

- Authentication and authorization.
- Complaint submission and validation.
- Complaint ownership restrictions.
- Administrator status updates.
- Complaint status history.
- Student account activation and deactivation.
- Protected attachment access.
- CSRF protection.
- Password recovery token handling.
- Database error handling.

### Previously Reported Test Results

Date: December 4, 2026

| Verification | Result |
|---|---|
| Automated regression checks | 38/38 passed |
| PHP syntax validation | Passed |
| Apache access restrictions | Passed |
| Git whitespace validation | Passed |

These results represent previously reported verification. Regression tests should be rerun after source-code modifications.

Live SMTP delivery, browser compatibility, user acceptance, performance and backup restoration require separate verification.

## Known Limitations

- The system is developed as an academic prototype.
- Concurrent complaint status updates require improved transaction handling.
- Student account activation and administrative logging require atomic transaction handling.
- Live SMTP delivery requires separate verification.
- Production performance, scalability and user acceptance have not been formally evaluated.

## Backup and Maintenance

To maintain the application:

- Regularly back up the application database.
- Back up the `uploads/complaints/` directory.
- Keep database and SMTP credentials private.
- Maintain and update external dependencies.
- Rerun regression tests after modifications.
- Verify backup restoration in a separate environment.

Future improvements may include enhanced reporting, accessibility, notification services, monitoring and improved database transaction handling.

## Project Team

| Member | Student ID | Role | Responsibility |
|---|---|---|---|
| Saurav Upadhyaya | Private | Product Owner / Analyst | Requirements and frontend development |
| Sophiya Shree Rijal | Private | ScrumMaster / Developer | Project coordination and management |
| Samir Rai | Private | Lead Architect / Developer | Architecture, backend and database |
| Subash Karki | Private | QA Lead / Developer | Testing and release engineering |

## Academic Information

| Item | Details |
|---|---|
| University | Dong-Eui University |
| Department | Intelligence Computing |
| Course | Software Engineering |
| Course Code | 502098 |
| Instructor | Dr. Hamdi Abdurhman |
| Semester | Fall 2026 |
| Project | University Complaint Management System |

## Project Scope

UCMS supports authenticated students and administrators within a centralized complaint management platform.

Anonymous complaint submissions and separate department accounts are outside the current project scope.

The application is intended for academic demonstration and software engineering practice rather than immediate production deployment.

## Third-Party Dependencies

- PHPMailer 7.2.0 — LGPL-2.1-only.

Third-party license notices are available in the installed Composer dependencies.

## Repository

https://github.com/deurai000/University_Complaint_Management_System