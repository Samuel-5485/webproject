<?php
/*
 * Site configuration.
 * Change these values to match your own XAMPP (or hosting) setup.
 * Do NOT commit real hosting passwords to GitHub.
 */

// Database settings (XAMPP default: user "root" with an empty password)
define('DB_HOST', 'localhost');
define('DB_NAME', 'hhsiee_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site settings
define('SITE_NAME', 'Hachalu Hundessa School of Informatics and Electrical Engineering');
define('BASE_URL', 'http://localhost/hhsiee-website/'); // must end with a slash

// Contact details shown in the top bar, footer and contact strip.
// TODO: replace with real school info (get these from the school office).
define('SITE_PHONE', 'TODO: phone number');
define('SITE_EMAIL', 'TODO: email address');
define('SITE_ADDRESS', 'TODO: postal / campus address');

// Show PHP errors while developing. Set to 0 before going live (PROJECT.md 7.3).
ini_set('display_errors', 1);
error_reporting(E_ALL);
