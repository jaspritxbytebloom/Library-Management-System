<?php
/**
 * Returns a shared PDO instance. All queries in the app use
 * prepared statements via this connection.
 */

require_once __DIR__ . '/config.php';

function getDB(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Never leak credentials or full stack traces to the browser.
            error_log('DB connection failed: ' . $e->getMessage());
            die('Database connection failed. Please check config/config.php and ensure the '
                . 'library_management database has been imported from database/schema.sql.');
        }
    }

    return $pdo;
}
