<?php
/*
 * Admin logout (FR9). Only accepts the POST form from the admin menu
 * (with a CSRF token), so a link on another site cannot log you out.
 */
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

start_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check()) {
    // Opened directly in the browser: just go back.
    redirect(empty($_SESSION['admin_id']) ? 'login.php' : 'dashboard.php');
}

// 1. Empty the session data
$_SESSION = [];

// 2. Delete the session cookie in the browser
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', [
        'expires'  => time() - 42000,
        'path'     => $p['path'],
        'domain'   => $p['domain'],
        'secure'   => $p['secure'],
        'httponly' => $p['httponly'],
        'samesite' => $p['samesite'] ?? 'Lax',
    ]);
}

// 3. Destroy the session on the server
session_destroy();

redirect('login.php?logged_out=1');
