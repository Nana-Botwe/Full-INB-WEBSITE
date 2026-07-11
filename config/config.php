<?php
/**
 * INB SCHOOL SYSTEM — Global configuration
 */

// Show errors during development (turn off in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// App identity
define('APP_NAME', 'INB SCHOOL SYSTEM');
define('APP_TAGLINE', 'The Premier School Management Software');
define('APP_COMPANY', 'Inbitfirm');

// Brand colors
define('BRAND_BLUE', '#1f6fe0');
define('BRAND_BLUE_DARK', '#134a99');
define('BRAND_RED', '#e8402a');

// Base URL — auto-detect the folder this app is served from
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
$dir    = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
// If we are inside /admin or /student, step up to the app root
$dir = preg_replace('#/(admin|student|auth)$#', '', $dir);
$dir = rtrim($dir, '/');
define('BASE_URL', $scheme . '://' . $host . $dir);

// Currency (Ghana cedi by default)
define('CURRENCY', 'GH₵');

date_default_timezone_set('Africa/Accra');

/** Escape output for safe HTML (available site-wide) */
if (!function_exists('e')) {
    function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}
