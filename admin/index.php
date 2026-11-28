<?php
/*
 * Entry point for /admin/ — forwards to the dashboard.
 * dashboard.php (via includes/auth.php) sends logged-out visitors to login.php.
 */
require_once __DIR__ . '/../includes/functions.php';

// Build the path from this script's folder so both /admin and /admin/ work
// (a bare 'dashboard.php' would resolve to /dashboard.php when the slash is missing).
$adminDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
redirect($adminDir . '/dashboard.php');
