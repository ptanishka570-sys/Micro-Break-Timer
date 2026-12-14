# MicroBreak — Focus better. Feel better.

A responsive PHP + MySQL productivity web app with a focus timer, break modes, personal accounts, wellness check-ins, saved settings, and productivity insights.

## Features
- Email/password registration and login
- Password hashing with PHP `password_hash`
- Focus, short-break and long-break timer
- Per-user timer preferences saved in MySQL
- Completed and partial session history
- Daily focus totals and 7-day chart
- Water, stretch and eye-rest check-ins
- Responsive dark interface for desktop and mobile
- PDO prepared statements and CSRF token checks

## Requirements
- PHP 8.1+ (8.2+ recommended)
- MySQL 5.7+ or MariaDB 10.4+
- PHP extensions: `pdo` and `pdo_mysql`
- Apache or PHP built-in development server

## Run locally
1. Install/start MySQL (for example, with XAMPP).
2. Import `schema.sql` into MySQL using phpMyAdmin or the MySQL command line.
3. Edit `config.php` with your database name, username and password.
4. Open a terminal in this project folder.
5. Start the PHP server:

   ```bash
   php -S localhost:8000
   ```

6. Open http://localhost:8000

If you use XAMPP Apache, copy this folder into `htdocs` and open `http://localhost/micro-break-timer/`.

## Deploy to shared PHP hosting
1. Create a hosting account and a MySQL database in the hosting control panel.
2. Create a database user and grant it access to the database.
3. Import `schema.sql` using the host's phpMyAdmin. If your host creates the database for you, remove the `CREATE DATABASE` and `USE` lines at the top before importing.
4. Edit `config.php` with the host-provided database host, database name, username and password.
5. Upload the project files and folders to the website document root (commonly `public_html`). Upload the contents of this folder, not an extra nested project folder, if the domain should open directly.
6. Visit your domain and register an account.
7. Enable HTTPS/SSL in the hosting control panel.

## Important security notes
- Do not commit real database credentials to a public GitHub repository.
- For a public deployment, move database credentials to environment variables or a config file outside the public document root when your host permits it.
- Keep PHP and the hosting control panel updated.
- Use HTTPS. This app marks session cookies secure when HTTPS is active.
- Back up your database regularly.
- The timer runs in the browser while the page is open. This first version does not run background timers after the browser is closed.
- Browser notifications require permission from the user and may not work on every browser/device.

## Project structure
```text
micro-break-timer/
├── api/
│   └── index.php
├── assets/
│   ├── app.js
│   └── style.css
├── config.php
├── db.php
├── helpers.php
├── index.php
├── schema.sql
└── README.md
```
