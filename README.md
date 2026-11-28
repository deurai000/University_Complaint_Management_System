
# University Complaint Management System (UCMS)

## Project Overview

UCMS is a web-based university complaint management
system that allows students to submit complaints
and administrators to manage and resolve them.

## Technologies

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- XAMPP
- Visual Studio Code

## Installation

1. Install XAMPP.
2. Start Apache and MySQL.
3. Copy the UCMS folder into:

   C:\xampp\htdocs\

4. Open phpMyAdmin.
5. Import database/ucms_database.sql.
6. Check database settings in config/db.php.
7. Run the temporary administrator setup:

   http://localhost/UCMS/database/seed_admin.php

8. Delete seed_admin.php after successful setup.
9. Open:

   http://localhost/UCMS/

## Administrator Login

Email: admin@ucms.local

Password: Admin@123

Change the default password before further use.

## Student Registration

Students can register through the registration page.

## Main Features

### Student
- Student registration
- Login and logout
- Complaint submission
- Complaint history
- Complaint status tracking
- Profile management

### Administrator
- Administrator login
- Dashboard statistics
- Complaint management
- Student identity viewing
- Complaint status updates
- Administrator responses
- Student account management
- Administrator activity logs

## Database Tables

1. users
2. complaints
3. complaint_status_history
4. admin_logs

## Security

- Password hashing
- Prepared SQL statements
- Session authentication
- Role-based access control
- CSRF protection
- Input validation
- HTML output escaping

## Important Policy

Anonymous complaint submission is not allowed.

Every complaint must be submitted by an authenticated
student and associated with their registered identity.

Only authorized administrators can view the identity
associated with a complaint.

## Project Purpose

Developed as a Software Engineering course project.
