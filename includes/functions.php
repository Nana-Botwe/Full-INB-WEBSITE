<?php
/**
 * INB SCHOOL SYSTEM — Shared helpers (auth, flash, CSRF).
 */
require_once __DIR__ . '/cms.php';

/** Current logged-in admin array or null */
function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

/** Require an authenticated admin, else redirect to login */
function require_login(): void {
    if (!current_user()) { redirect(BASE_URL . '/login.php'); }
}

function redirect(string $url): void { header('Location: ' . $url); exit; }

/** Flash messages */
function flash(string $msg, string $type = 'success'): void {
    $_SESSION['flash'][] = ['msg' => $msg, 'type' => $type];
}
function get_flashes(): array {
    $f = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $f;
}

/** CSRF helpers */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }
    return $_SESSION['csrf'];
}
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
            die('Invalid CSRF token. <a href="javascript:history.back()">Back</a>');
        }
    }
}

/** Split a textarea (one item per line) into a clean array */
function lines_to_array(string $text): array {
    return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text)), fn($l) => $l !== ''));
}
