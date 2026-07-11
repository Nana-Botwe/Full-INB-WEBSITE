<?php
/**
 * INB SCHOOL SYSTEM — MySQL database connection (PDO).
 * Database: new_website_data (auto-created on first use).
 */
require_once __DIR__ . '/config.php';

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'new_website_data');
define('DB_USER', 'root');
define('DB_PASS', ''); // default XAMPP root password is empty

/** Shared PDO connection. Creates the database if it does not yet exist. */
function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $opts = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $dsnBase = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4';

    try {
        $pdo = new PDO($dsnBase . ';dbname=' . DB_NAME, DB_USER, DB_PASS, $opts);
    } catch (PDOException $e) {
        if ((int)$e->getCode() === 1049) {
            // Unknown database → create it, then reconnect.
            $tmp = new PDO($dsnBase, DB_USER, DB_PASS, $opts);
            $tmp->exec("CREATE DATABASE IF NOT EXISTS `" . DB_NAME . "` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo = new PDO($dsnBase . ';dbname=' . DB_NAME, DB_USER, DB_PASS, $opts);
        } else {
            db_fail($e);
        }
    }
    return $pdo;
}

function db_fail(Throwable $e): void
{
    http_response_code(500);
    die('<div style="font-family:sans-serif;max-width:620px;margin:80px auto;padding:26px;border:1px solid #eee;border-radius:12px">'
        . '<h2 style="color:#e8402a">Cannot connect to MySQL</h2>'
        . '<p>The website stores its data in the <code>' . DB_NAME . '</code> database. Please start <strong>MySQL</strong> in the XAMPP Control Panel and reload.</p>'
        . '<p style="color:#888;font-size:13px">' . htmlspecialchars($e->getMessage()) . '</p>'
        . '</div>');
}
