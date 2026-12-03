# Student Notice Board Management System

A Laravel + MySQL web application for publishing and managing digital notices.
Built by Shakil Islam (ID: 093221510011), Department of CSE, ZNRF University of Management Sciences (ZUMS).

## Features
- **Public portal:** latest notices, category filter, keyword search, pagination, full notice page with attachment, responsive (mobile friendly).
- **Admin panel:** secure login (bcrypt + session), dashboard with statistics, add / edit / delete notices, draft or published status, optional PDF/JPG/PNG attachment, category management.
- **Tech:** PHP 8.4, Laravel 13 (MVC), Eloquent ORM, MySQL, Blade, Bootstrap 5, JavaScript (delete confirmation).

## Admin login
- URL: `/admin/login`
- Email: `admin@noticeboard.com`
- Password: `Admin@12345`

## Run locally (XAMPP / any MySQL)
Requirements: PHP 8.4+ (with pdo_mysql, mbstring, openssl, fileinfo, ctype, xml), MySQL / MariaDB.

1. Start **MySQL** (XAMPP Control Panel).
2. Open phpMyAdmin, create a database named `notice_board` (collation `utf8mb4_unicode_ci`), then **Import** `notice_board.sql`.
3. Check `.env` (already set for XAMPP): `DB_DATABASE=notice_board`, `DB_USERNAME=root`, `DB_PASSWORD=` (empty).
4. In the project folder run:
   ```
   php artisan serve
   ```
5. Open http://127.0.0.1:8000

Alternative to step 2 (no SQL import): create the empty database, then run `php artisan migrate --seed`.

## Deploy on hosting
1. Create a MySQL database in the hosting panel and import `notice_board.sql`.
2. Upload the whole project folder (including `vendor/`) and edit `.env`:
   `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://your-site`, and the `DB_*` values from the hosting panel.
3. The root `.htaccess` forwards all requests to `public/`. (If your host allows it, set the document root to `public/` instead.)
4. Make sure `storage/` and `bootstrap/cache/` and `public/uploads/` are writable.

## Database
Tables: `users`, `categories`, `notices` (plus Laravel's `sessions`, `cache`, `jobs`, `migrations`).
- One user has many notices; one category has many notices.
