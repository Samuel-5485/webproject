<?php
/*
 * Admin guard. Put this at the very top of EVERY admin page
 * (except login.php):
 *
 *     require_once __DIR__ . '/includes/auth.php';      (pages in admin/)
 *     require_once __DIR__ . '/../includes/auth.php';   (pages in admin/news/ etc.)
 *
 * After this file runs you can use:
 *     $pdo           database connection
 *     $currentAdmin  ['id' => ..., 'username' => ..., 'full_name' => ...]
 */
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/functions.php';

// Log the admin out after this many seconds without any activity.
const ADMIN_IDLE_TIMEOUT = 30 * 60;   // 30 minutes

start_session();

// Admin pages must never be cached by the browser. Otherwise, after logout,
// pressing Back could still show a page with private data (test case TC15).
header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');

// 1. Not logged in -> go to the login page.
if (empty($_SESSION['admin_id'])) {
    redirect(BASE_URL . 'admin/login.php');
}

// 2. Idle for too long -> end the session and ask to log in again.
if (isset($_SESSION['last_activity']) && time() - $_SESSION['last_activity'] > ADMIN_IDLE_TIMEOUT) {
    $_SESSION = [];
    session_regenerate_id(true);
    redirect(BASE_URL . 'admin/login.php?expired=1');
}
$_SESSION['last_activity'] = time();

// 3. Make sure the account still exists (it may have been deleted in phpMyAdmin).
$stmt = $pdo->prepare('SELECT id, username, full_name FROM admins WHERE id = ?');
$stmt->execute([$_SESSION['admin_id']]);
$currentAdmin = $stmt->fetch();

if (!$currentAdmin) {
    $_SESSION = [];
    session_regenerate_id(true);
    redirect(BASE_URL . 'admin/login.php');
}
