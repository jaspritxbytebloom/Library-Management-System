# Library Management System

A self-contained PHP/MySQL admin application for managing a small library:
books, members, borrowing (issue/return), overdue tracking, and fines.
Built as a portfolio project — plain PHP (no framework), PDO with prepared
statements throughout, and a Bootstrap 5 front end.

---

## Features

- **Staff login** — session-based auth, passwords hashed with bcrypt.
- **Books** — add / edit / delete, search by title/author/ISBN, filter by
  category, tracks total vs. available copies, prevents deleting a book
  that is currently on loan.
- **Members** — add / edit / delete, search, active/suspended status,
  prevents deleting a member with an active loan.
- **Issue a book** — pick an available book + an active member, sets a due
  date (configurable loan period), decrements available copies.
- **Return a book** — one click from Transaction History, auto-calculates
  a late fine if returned after the due date, restores available copies.
- **Transaction history** — filter by all / currently issued / overdue /
  returned.
- **Overdue report** — every book currently overdue, with member contact
  details, days late, and the fine that would apply if returned today.
- **Dashboard** — at-a-glance totals (copies, active members, issued,
  overdue) and the most recent transactions.

## Tech stack

| Layer      | Choice                                             |
|------------|-----------------------------------------------------|
| Language   | PHP 8.0+ (no framework, `PDO` + prepared statements) |
| Database   | MySQL 5.7+ / MariaDB 10.2+                          |
| Front end  | Bootstrap 5, Bootstrap Icons (via CDN), custom CSS  |
| Auth       | PHP sessions, `password_hash()` / `password_verify()` |

No Composer dependencies and no build step — copy the files to a PHP
server and it runs.

---

## Project structure

```
library-management-system/
├── database/
│   └── schema.sql          # tables + seed data (run this first)
├── config/
│   ├── config.php          # DB credentials, currency, loan period, fine rate
│   └── database.php        # PDO connection helper
├── includes/
│   ├── functions.php        # auth guard, sanitisation, fine calculation, formatting
│   ├── header.php / footer.php / sidebar.php
├── assets/
│   ├── css/style.css
│   └── js/script.js
├── books/           (list.php, add.php, edit.php, delete.php)
├── members/         (list.php, add.php, edit.php, delete.php)
├── transactions/    (issue.php, history.php, return.php)
├── reports/         (overdue.php)
├── index.php, login.php, logout.php, dashboard.php
└── TESTING.md
```

---

## Setup (local — XAMPP / WAMP / MAMP)

1. Copy the `library-management-system` folder into your server's web
   root (e.g. `htdocs/`).
2. Start Apache and MySQL.
3. Open phpMyAdmin (or the `mysql` CLI) and import
   `database/schema.sql`. This creates the `library_management` database,
   all tables, and seed data (a default admin, a few books/members, and
   one sample loan).
4. Edit `config/config.php`:
   - `DB_USER` / `DB_PASS` to match your MySQL setup (XAMPP default is
     `root` with an empty password — already set).
   - `APP_URL` to match where you placed the folder, e.g.
     `http://localhost/library-management-system`.
5. Visit `APP_URL` in your browser. You'll be redirected to `login.php`.
6. Sign in with the seeded admin account:
   - **Username:** `admin`
   - **Password:** `admin123`
   - Change this password (or create a new admin row with a fresh
     `password_hash()` value) before using this anywhere beyond a demo.

## Setup (shared hosting, e.g. cPanel)

1. Create a MySQL database and user in cPanel, and import
   `database/schema.sql` via phpMyAdmin.
2. Upload all files via File Manager or FTP into `public_html/` (or a
   subfolder).
3. Update `config/config.php` with the hostname, DB name, DB user, DB
   password provided by your host, and set `APP_URL` to your domain.
4. Set `display_errors` to `0` in `config/config.php` before going live.

---

## Default login

| Username | Password  |
|----------|-----------|
| `admin`  | `admin123`|

## Configuration knobs (`config/config.php`)

- `CURRENCY_SYMBOL` — defaults to `R` (South African Rand).
- `LOAN_PERIOD_DAYS` — default borrowing period, defaults to 14 days.
- `FINE_PER_DAY` — late fine per day overdue, defaults to `2.00`.

---

## Security notes

- All database queries use PDO prepared statements — no string-concatenated SQL.
- All output is passed through `htmlspecialchars()` via the `clean()` helper.
- Passwords are stored with `password_hash()` (bcrypt) and checked with
  `password_verify()` — never in plain text.
- Sessions are used for authentication; every protected page calls
  `requireLogin()`.

## License

Made by jaspritXbytebloom. Free to use and adapt for coursework, portfolio, or personal projects.
