# University Complaint Management System (UCMS)

## Overview

The University Complaint Management System (UCMS) is a web-based application that enables university students to submit and track complaints while administrators review, respond to and manage them.

Developed as an academic Software Engineering project for the Department of Intelligence Computing, the system supports two user roles: Student and Administrator.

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
| Web Server | Apache 2.4 |
| Development Environment | XAMPP |
| Email Library | PHPMailer 7.2.0 |
| Dependency Management | Composer |
| Version Control | Git and GitHub |
| Testing | Python |

## Project Structure

| File / Directory | Description |
|---|---|
| `admin/` | Administrator operations |
| `auth/` | Authentication and password recovery |
| `assets/` | CSS and JavaScript |
| `config/` | Application configuration |
| `database/` | Database schema and administrator setup |
| `includes/` | Shared functions and security |
| `student/` | Student operations |
| `uploads/` | Complaint attachments |
| `tests/` | Automated regression tests |
| `vendor/` | Composer dependencies |
| `attachment.php` | Protected attachment access |
| `index.php` | Application landing page |
| `composer.json` | Dependency configuration |
| `README.md` | Project documentation |

## Installation and Configuration

### 1. Requirements

- XAMPP with PHP 8.1 or newer.
- MySQL or MariaDB.
- PDO MySQL, Fileinfo and OpenSSL extensions.
- Apache mod_rewrite and .htaccess support.
- Composer.
- Python 3.9+ for regression testing.

### 2. Project Setup

Copy the project into:

`C:\xampp\htdocs\University_Complaint_Management_System`

Start Apache and MySQL using the XAMPP Control Panel.

Open a terminal in the project directory and install the required dependencies:

`composer install`

### 3. Database Setup

Open phpMyAdmin:

http://localhost/phpmyadmin/

Import `database/ucms_database.sql`.

The SQL script creates the `ucms_db` database and its five required tables.

Default database configuration:

| Setting | Value |
|---|---|
| Host | localhost |
| Database | ucms_db |
| Username | root |
| Password | Empty |

Database connection settings are located in `config/db.php`.

When using a different database name, update the SQL script and database configuration accordingly.

The default credentials are intended for local development only.

### 4. Administrator Setup

Open PowerShell in the project directory and execute the following commands:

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

The script creates an administrator account or updates the password of an existing administrator. For security, it can only be executed from the command line.

**Administrator credentials:**

- Email: `admin@ucms.local`
- Password: The password selected during administrator setup.

### 5. Email Configuration

Copy `config/mail.example.php` to `config/mail.local.php` and configure the SMTP credentials required for email-based password recovery.

Do not commit private credentials to GitHub.

### 6. Run the Application

Open the following URL:

http://localhost/University_Complaint_Management_System/

Administrator login:

http://localhost/University_Complaint_Management_System/auth/admin_login.php

## Database Design

| Table | Purpose |
|---|---|
| `users` | Student and administrator accounts |
| `complaints` | Complaint records and administrator responses |
| `complaint_status_history` | Complaint status history |
| `admin_logs` | Administrative activity records |
| `password_resets` | Password recovery tokens |

## Complaint Workflow

1. A student registers and logs in.
2. The student submits a complaint with an optional attachment.
3. The complaint receives Pending status.
4. An administrator reviews the complaint and provides a response.
5. The administrator updates the complaint status.
6. The student views the updated status and response history.

Supported complaint statuses:

- Pending
- In Progress
- Resolved
- Rejected

Administrators can select any supported status.

## Attachment Management

- Supported formats: PDF, PNG and JPEG.
- Maximum file size: 5 MiB.
- Uploaded files are renamed and stored in `uploads/complaints/`.
- The generated filename is stored in the database.
- Attachments are accessible only to the owning active student or an active administrator.
- Direct HTTP access to uploaded files is restricted.

## Security

- Password hashing and verification.
- Session-based authentication.
- Role-based access control.
- Complaint ownership validation.
- CSRF protection.
- PDO prepared statements.
- Server-side input validation.
- HTML output escaping.
- File upload validation.
- Single-use password recovery tokens with one-hour expiration.

## Testing

Run the automated regression tests from the project directory:

    python tests/regression.py --php C:/xampp/php/php.exe

Testing requires Python 3.9+, a running MySQL server and database creation and deletion permissions.

The regression suite uses a temporary database to avoid modifying existing application records.

### Previously Reported Test Results

Date: December 4, 2026

| Verification | Result |
|---|---|
| Automated regression checks | 38/38 passed |
| PHP syntax validation | Passed |
| Apache access restrictions | Passed |
| Git whitespace validation | Passed |

Regression tests should be rerun after source-code modifications.

Live SMTP delivery, browser compatibility, user acceptance, performance and backup restoration require separate verification.

## Backup and Maintenance

Regularly back up the application database and `uploads/complaints/` directory.

Keep configuration credentials private, maintain dependencies and verify backup restoration in a separate environment.

## Project Team

| Member | Role |
|---|---|
| Saurav Upadhyaya | Product Owner & Frontend Developer |
| Sophiya Shree Rijal | Scrum Master & Project Manager |
| Samir Rai | Software Architect & Backend/Database Engineer |
| Subash Karki | QA & Test/Release Engineer |

## Project Scope

The system supports authenticated students and administrators. Anonymous complaint submissions and separate department accounts are outside the current project scope.

## Third-Party Dependencies

PHPMailer 7.2.0 — LGPL-2.1-only.

Third-party license notices are available in the installed Composer dependencies.