# Student Result Management System

A production-oriented PHP + MySQL Student Result Management System for colleges and schools. It includes admin, teacher, and student portals, OTP-ready login, role-based access, secure database queries, attendance, result analytics, exports, PDF-ready result cards, notifications, grade/CGPA calculation, audit logs, and multi-college support.

## Tech Stack

- HTML, CSS, JavaScript
- PHP 8.1+
- MySQL 8+
- PDO prepared statements
- PHPMailer for email
- Twilio or Fast2SMS for SMS OTP
- Chart.js for charts

## Folder Structure

```text
student-result-management-system/
  api/
  assets/
    css/
    js/
  config/
  database/
  includes/
  modules/
    admin/
    auth/
    student/
    teacher/
  storage/
    uploads/
    exports/
  vendor/
  index.php
  README.md
```

## Setup

1. Create a MySQL database named `srms`.
2. Import `database/schema.sql`.
3. Copy `config/env.example.php` to `config/env.php`.
4. Update database, mail, and SMS credentials in `config/env.php`.
5. Install PHPMailer if you use Composer:

```bash
composer require phpmailer/phpmailer
```

6. Run locally:

```bash
php -S localhost:8000
```

7. Open `http://localhost:8000`.

## Demo Accounts

After importing the schema, create users from the admin interface or insert records manually using password hashes generated with:

```php
password_hash('your-password', PASSWORD_DEFAULT)
```

## Security Features

- Password hashing with `password_hash`
- Prepared SQL statements with PDO
- Session hardening
- Role-based authorization
- CSRF protection
- OTP hashing and expiry
- Server-side validation
- Audit logging
- Foreign keys and indexed search columns

## Provider Notes

SMS delivery is implemented through provider adapters in `includes/Notifier.php`. Configure either Twilio or Fast2SMS in `config/env.php`. Email uses PHPMailer when available and falls back to PHP mail for development.

## Deployment Checklist

- Use HTTPS.
- Set secure session cookies.
- Disable display errors in production.
- Move `storage/` outside the public web root when possible.
- Configure cron for database backups and notification retries.
- Add rate limiting at the web server or reverse proxy.
- Use a real SMTP service.
- Rotate API keys regularly.
- Back up the database daily.

