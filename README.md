# Naz Medical Center — Medical Report Management System

Professional PHP-based medical report management system for Naz Medical Center.

## Main features

- Admin login/logout
- Secure password hashing
- Admin dashboard
- Patient management
- Patient search
- Report creation/editing
- Report ID
- Test name, date, doctor and notes
- PDF/JPG/PNG report upload
- Ready / Processing / Cancelled status
- Report search
- Public online report lookup
- CSRF-protected forms
- Prepared SQL statements
- Responsive admin UI
- SQLite database with automatic initialization

## Default admin

Username: `admin`

Temporary password: `ChangeMe123!`

**Change this password immediately after the first login.**

## Local development

Requirements:
- PHP 8.1+
- PDO SQLite
- Fileinfo

Run:

```bash
php -S localhost:8000
```

Admin:

`http://localhost:8000/login.php`

Public report search:

`http://localhost:8000/public_report.php`

## GitHub

This repository is designed to be GitHub-safe. The `.gitignore` excludes:
- SQLite databases
- uploaded medical reports
- `.env` files
- local/editor files

**Never commit real patient information to GitHub.**

## Production

GitHub Pages cannot run this PHP application. Use GitHub for source control and deploy the application to PHP hosting/VPS.

See `DEPLOYMENT.md` for the deployment and security checklist.

## Medical data warning

The starter project is suitable for development/demo deployment. Before storing real patient data, use HTTPS, secure private file storage, strong authentication, backups, access controls, audit logs, rate limiting, and an appropriate privacy/data-retention policy.
