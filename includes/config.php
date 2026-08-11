<?php
/**
 * Database configuration.
 * Update these constants to match your MySQL environment.
 * The site degrades gracefully (no PHP errors, JSON error response)
 * if the connection cannot be established.
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'wallet_yangu');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * Denkim API (denkimAPILogic) credentials.
 * DENKIM_API_KEY must be set to the real platform API key before login
 * will work — a missing/wrong key makes AdministratorLogin return check:
 * false even with correct account credentials.
 */
define('DENKIM_API_BASE_URL', 'http://denkim.co.ke:6969/');
define('DENKIM_API_KEY', 'REPLACE_WITH_YOUR_DENKIM_API_KEY');

/**
 * Returns a PDO connection, or null if it could not connect.
 * Callers must handle the null case rather than letting PDO
 * throw an uncaught exception onto the page.
 */
function wy_get_db(): ?PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    try {
        // Connect without a selected database first so a fresh local install
        // can create the application database before opening it.
        $serverPdo = new PDO('mysql:host=' . DB_HOST . ';charset=' . DB_CHARSET, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        $databaseName = str_replace('`', '``', DB_NAME);
        $serverPdo->exec('CREATE DATABASE IF NOT EXISTS `' . $databaseName . '` CHARACTER SET ' . DB_CHARSET . ' COLLATE utf8mb4_unicode_ci');

        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        error_log('Wallet Yangu DB connection failed: ' . $e->getMessage());
        return null;
    }
}

/**
 * Creates the contact_messages table if it does not already exist.
 * Safe to call on every request — CREATE TABLE IF NOT EXISTS is idempotent.
 */
function wy_ensure_contact_table(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS contact_messages (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(160) NOT NULL,
            phone VARCHAR(30) NULL,
            subject VARCHAR(160) NOT NULL,
            message TEXT NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
}

/** Creates the local user account table used by registration and login. */
function wy_ensure_users_table(PDO $pdo): void
{
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            email VARCHAR(160) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            last_login_at DATETIME NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
}
