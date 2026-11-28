<?php
/*
 * Shared header for all ADMIN pages.
 *
 * Usage (after auth.php):
 *     $pageTitle = 'Manage News';
 *     include __DIR__ . '/includes/admin-header.php';      (or '/../includes/...')
 *
 * When $currentAdmin is not set (the login page), only a simple top bar
 * is shown, without the admin menu.
 */
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/functions.php';

$isLoggedIn = isset($currentAdmin);

// Which menu item to highlight:
//   admin/news/edit.php  -> folder name "news"
//   admin/dashboard.php  -> file name   "dashboard"
$scriptDir = basename(dirname($_SERVER['SCRIPT_NAME']));
$section = ($scriptDir === 'admin') ? basename($_SERVER['SCRIPT_NAME'], '.php') : $scriptDir;

// Admin menu: section => [link, label]
$adminNav = [
    'dashboard'   => ['dashboard.php', 'Dashboard'],
    'news'        => ['news/index.php', 'News'],
    'events'      => ['events/index.php', 'Events'],
    'staff'       => ['staff/index.php', 'Staff'],
    'departments' => ['departments/index.php', 'Departments'],
    'messages'    => ['messages.php', 'Messages'],
];

// Number of unread messages, shown as a badge in the menu.
$unreadCount = 0;
if ($isLoggedIn) {
    $unreadCount = (int)$pdo->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();
}

$adminUrl = BASE_URL . 'admin/';
$fullTitle = (isset($pageTitle) ? $pageTitle . ' | ' : '') . 'Admin | ' . SITE_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($fullTitle) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
          crossorigin="anonymous">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body class="admin-body">

<nav class="navbar navbar-expand-lg navbar-dark admin-navbar">
    <div class="container-fluid px-3 px-lg-4">
        <a class="navbar-brand d-flex align-items-center gap-2"
           href="<?= $isLoggedIn ? $adminUrl . 'dashboard.php' : BASE_URL ?>">
            <span class="brand-logo" aria-hidden="true">HH</span>
            <span class="fw-semibold">Admin Panel</span>
        </a>

        <?php if ($isLoggedIn): ?>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav"
                    aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav me-auto">
                    <?php foreach ($adminNav as $key => [$link, $label]): ?>
                        <?php $isActive = ($key === $section); ?>
                        <li class="nav-item">
                            <a class="nav-link<?= $isActive ? ' active' : '' ?>" <?= $isActive ? 'aria-current="page"' : '' ?>
                               href="<?= $adminUrl . $link ?>">
                                <?= e($label) ?>
                                <?php if ($key === 'messages' && $unreadCount > 0): ?>
                                    <span class="badge rounded-pill text-bg-warning"><?= $unreadCount ?><span class="visually-hidden"> unread</span></span>
                                <?php endif; ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle<?= $section === 'change-password' ? ' active' : '' ?>"
                           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= e($currentAdmin['full_name']) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="<?= BASE_URL ?>" target="_blank" rel="noopener">View Website</a></li>
                            <li><a class="dropdown-item" href="<?= $adminUrl ?>change-password.php">Change Password</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <!-- Logout is a POST form with a CSRF token, so other sites cannot log you out -->
                                <form method="post" action="<?= $adminUrl ?>logout.php" class="m-0">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item text-danger">Log Out</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        <?php else: ?>
            <a href="<?= BASE_URL ?>" class="btn btn-sm btn-outline-light">&larr; Back to website</a>
        <?php endif; ?>
    </div>
</nav>

<main class="admin-main">
    <div class="container-fluid px-3 px-lg-4 py-4">
        <?php foreach (get_flashes() as $flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endforeach; ?>
