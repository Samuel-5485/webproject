<?php
/*
 * Shared header for all PUBLIC pages.
 *
 * Usage at the top of a page:
 *     $pageTitle = 'News';            // optional, shown in the browser tab
 *     include 'includes/header.php';
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/functions.php';

// Name of the current file (e.g. "news.php"), used to highlight the active menu item.
$currentPage = basename($_SERVER['PHP_SELF']);

// Navigation menu: file name => label
$navItems = [
    'index.php'       => 'Home',
    'about.php'       => 'About',
    'departments.php' => 'Departments',
    'staff.php'       => 'Staff',
    'news.php'        => 'News',
    'events.php'      => 'Events',
    'contact.php'     => 'Contact',
];

// Detail pages should highlight their parent menu item.
$parentPage = [
    'department.php'  => 'departments.php',
    'news-detail.php' => 'news.php',
];
$activePage = $parentPage[$currentPage] ?? $currentPage;

$fullTitle = isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($fullTitle) ?></title>

    <!-- Google Font: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 (CDN) -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">

    <!-- Our own styles (loaded after Bootstrap so they can override it) -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>

<!-- Top bar: phone | email (hidden on very small screens to save space) -->
<div class="top-bar d-none d-sm-block">
    <div class="container d-flex justify-content-end gap-4">
        <span>Phone: <?= e(SITE_PHONE) ?></span>
        <span>Email: <?= e(SITE_EMAIL) ?></span>
    </div>
</div>

<!-- Main navigation -->
<nav class="navbar navbar-expand-lg site-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>">
            <!-- TODO: replace this text badge with the real school logo (assets/images/logo.png) -->
            <span class="brand-logo" aria-hidden="true">HH</span>
            <span class="brand-text">
                <span class="brand-name">Hachalu Hundessa</span>
                <span class="brand-sub">School of Informatics &amp; Electrical Engineering</span>
            </span>
        </a>

        <!-- Hamburger button: shown on small screens, opens the menu -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <?php foreach ($navItems as $file => $label): ?>
                    <?php $isActive = ($file === $activePage); ?>
                    <li class="nav-item">
                        <a class="nav-link<?= $isActive ? ' active' : '' ?>"
                           <?= $isActive ? 'aria-current="page"' : '' ?>
                           href="<?= BASE_URL . $file ?>"><?= e($label) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</nav>

<main>
