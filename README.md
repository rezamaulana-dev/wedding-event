# Wedding Event Management System

A Laravel 13 wedding invitation and guest management application built with Blade, Tailwind CSS, vanilla JavaScript, QR codes, and MySQL.

## Features

- Elegant public wedding invitation with a named guest opening overlay, countdown, event details, maps, gallery, RSVP, gift details, and a personalized QR code.
- Admin dashboard for guests, invitations, QR codes, email delivery, officers, event settings, reports, CSV export, and activity logs.
- Officer dashboard with camera QR scanning, manual token entry, one-time transactional check-in, and check-in history.
- Role-based access for `admin` and `officer` users, with server-side authorization middleware.
- Server-side validation, CSRF protection, unique 64-character invitation tokens, upload validation, and rate-limited login/RSVP endpoints.

## Requirements

- PHP 8.4 with `pdo_mysql`, `gd`, `fileinfo`, and `openssl`
- Composer 2
- Node.js and npm
- MySQL or MariaDB (XAMPP/Laragon is supported)
- A browser on `localhost` or HTTPS when using the camera scanner

## Setup

1. Install dependencies:

   ```bash
   composer install
   npm install
   ```

2. Create the environment file and application key:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

3. Create a MySQL database named `wedding_event`, then configure the `.env` values:

   ```dotenv
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=wedding_event
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   XAMPP defaults to `root` with a blank password. If your installation uses different credentials, update these values.

4. Create the schema, storage link, and demo data:

   ```bash
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```

5. Build the frontend and start the application:

   ```bash
   npm run build
   php artisan serve
   ```

   Open `http://localhost:8000`. For local development, `npm run dev` can be used instead of `npm run build`.

## Demo Accounts

All demo accounts use the password `password`.

| Role    | Email                   |
| ------- | ----------------------- |
| Admin   | `admin@wedding.test`    |
| Officer | `petugas@wedding.test`  |
| Officer | `petugas2@wedding.test` |

The seeder creates one event, 36 guests with mixed RSVP/check-in states, invitation QR codes, email logs, gallery photos, and activity records.

## Email / SMTP Configuration

Local development uses `MAIL_MAILER=log`, so messages are written to the Laravel log instead of being delivered. Every send attempt is still recorded in `email_logs`.

To send real email, configure SMTP in `.env`:

```dotenv
MAIL_MAILER=smtp
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_SCHEME=null
MAIL_USERNAME=your-smtp-username
MAIL_PASSWORD=your-smtp-password
MAIL_FROM_ADDRESS="invitation@your-domain.test"
MAIL_FROM_NAME="${APP_NAME}"
```

For Gmail, use `smtp.gmail.com`, port `587`, and an app password. Never commit real SMTP credentials to the repository.

## QR Codes and Scanning

- Each guest receives a unique 64-character invitation token. QR payloads contain the personal invitation URL, not a database ID.
- QR images are stored in `storage/app/public/qrcodes`; run `php artisan storage:link` so they are publicly accessible.
- Camera scanning requires `localhost` or HTTPS. Manual token entry is available as a fallback.
- Check-in is transactional and can only succeed once per invitation.

## Reports

Admin reports support search, attendance status, date range, officer filters, and a UTF-8 CSV export containing guest, RSVP, check-in, and officer information.

## Verification

Run the automated test suite and formatter:

```bash
php artisan test --compact
vendor/bin/pint --format agent
```

The tests cover authentication and role guards, guest CRUD, invitation email logging, RSVP limits, transactional check-in idempotency, reports, and all dashboard page renders.
