# Naz Medical Center — GitHub & Hosting Deployment Guide

## 1. Upload to GitHub

Create a new GitHub repository, for example:

`naz-medical-center`

Upload the project files/folders to the repository.

Do NOT upload:
- `database.sqlite`
- patient report PDFs/images
- `.env` files containing secrets
- backups containing patient data

The included `.gitignore` prevents these files from being committed accidentally.

## 2. Important: GitHub Pages will NOT run this system

This application uses PHP and SQLite. GitHub is used for source-code/version control.

You need a PHP-capable host such as:
- shared PHP hosting with cPanel
- a VPS
- another PHP 8+ hosting provider

## 3. Recommended server requirements

- PHP 8.1+
- PDO SQLite extension
- Fileinfo extension
- HTTPS/SSL
- Writable `uploads/` directory
- Writable application directory for SQLite, or change the database/storage implementation for your hosting setup

## 4. Upload to hosting

Upload the project files to your domain's web root, for example:

`public_html/`

Then make sure `uploads/` is writable by the PHP process.

The SQLite database is automatically created on the first request.

## 5. First login

Username:

`admin`

Temporary password:

`ChangeMe123!`

Immediately go to:

`/change_password.php`

and set a strong unique password.

## 6. Public report page

The public report search page is:

`/public_report.php`

You can link it from your main Naz Medical Center website as:

`Check Report`

## 7. Production security checklist

Before entering real patient information:

- Enable HTTPS.
- Change the default admin password.
- Use a strong hosting account password.
- Restrict server/database file permissions.
- Keep `database.sqlite` outside public web access where possible.
- Keep uploaded medical files outside the public web root where possible.
- Add automated encrypted backups.
- Add rate limiting / login throttling.
- Add admin roles and audit logs for multi-user staff.
- Add a secure patient verification step before exposing report files.
- Never put patient data in GitHub.
- Keep PHP and server software updated.

## 8. Recommended next upgrade

For a larger clinic, migrate from SQLite to MySQL/MariaDB and move uploaded report files to private object/server storage. Add:
- Admin/staff roles
- Doctor accounts
- Audit logs
- Appointment management
- Invoice/receipt
- SMS/WhatsApp notifications
- Patient OTP verification
- Secure PDF download
- Backup/restore
