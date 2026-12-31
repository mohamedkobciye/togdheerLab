<?php
// C:\xampp\htdocs\togdheerLab\includes\auth.php
// Admin session helpers. Students never need an account.
require_once __DIR__ . '/base.php';

function auth_session() {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name('dugsilab');
    session_set_cookie_params([
        'path'     => BASE . '/',
        'httponly' => true,
        'samesite' => 'Strict',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    ]);
    session_start();
}

// Returns the logged-in username, or null.
function current_admin() {
    return $_SESSION['admin_name'] ?? null;
}

function csrf_token() {
    auth_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_ok() {
    auth_session();
    return isset($_POST['csrf'], $_SESSION['csrf']) && is_string($_POST['csrf'])
        && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

// Put at the top of every admin page, before any output.
function require_admin() {
    if (current_admin()) return;
    $here = strtok($_SERVER['REQUEST_URI'], '?');
    header('Location: ' . BASE . '/login.php?next=' . urlencode($here));
    exit();
}

// The scripts in /database change or empty tables, so on a public site they need a login.
function require_setup_access() {
    if (PHP_SAPI === 'cli' || in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1'], true) && in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true)) return;
    if (isset($_COOKIE['dugsilab'])) auth_session();
    require_admin();
}

// Visitors without a session cookie don't get a session started for them.
if (isset($_COOKIE['dugsilab'])) auth_session();
