<?php
/**
 * Global application configuration.
 * Edit the DB_* constants to match your local / server environment.
 */

// ---- Database ----
define('DB_HOST', 'localhost');
define('DB_NAME', 'library_management');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ---- Application ----
define('APP_NAME', 'Library Management System');
define('APP_URL', 'http://localhost/library-management-system'); // no trailing slash
define('CURRENCY_SYMBOL', 'R');          // South African Rand
define('LOAN_PERIOD_DAYS', 14);          // default borrowing period
define('FINE_PER_DAY', 2.00);            // fine charged per day overdue

// ---- Sessions / security ----
ini_set('session.cookie_httponly', 1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Africa/Johannesburg');

// ---- Error reporting ----
// Set to 0 / off before deploying to a public production server.
error_reporting(E_ALL);
ini_set('display_errors', 1);
