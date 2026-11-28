<?php
/*
 * Admin dashboard (FR10): counts, latest messages and quick links.
 */
require_once __DIR__ . '/includes/auth.php';

// Counts (no user input, so query() is safe)
$counts = [
    'news'        => $pdo->query('SELECT COUNT(*) FROM news')->fetchColumn(),
    'events'      => $pdo->query('SELECT COUNT(*) FROM events WHERE event_date >= NOW()')->fetchColumn(),
    'staff'       => $pdo->query('SELECT COUNT(*) FROM staff')->fetchColumn(),
    'departments' => $pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn(),
    'messages'    => $pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn(),
    'unread'      => $pdo->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn(),
];

// Stat cards: label, number, link, link text
$cards = [
    ['News Articles',   $counts['news'],        'news/index.php',        'Manage news'],
    ['Upcoming Events', $counts['events'],      'events/index.php',      'Manage events'],
    ['Staff Members',   $counts['staff'],       'staff/index.php',       'Manage staff'],
    ['Departments',     $counts['departments'], 'departments/index.php', 'Manage departments'],
    ['Messages',        $counts['messages'],    'messages.php',          $counts['unread'] . ' unread'],
];

// 5 newest messages
$latestMessages = $pdo->query(
    'SELECT name, subject, is_read, created_at FROM messages ORDER BY created_at DESC LIMIT 5'
)->fetchAll();

$pageTitle = 'Dashboard';
include __DIR__ . '/includes/admin-header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 mb-0">Dashboard</h1>
        <p class="text-muted mb-0">Welcome back, <?= e($currentAdmin['full_name']) ?>.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="news/create.php" class="btn btn-primary">+ Add News</a>
        <a href="events/create.php" class="btn btn-outline-primary">+ Add Event</a>
    </div>
</div>

<!-- Stat cards -->
<div class="row g-3 mb-4">
    <?php foreach ($cards as [$label, $number, $link, $linkText]): ?>
        <div class="col-6 col-md-4 col-xl">
            <div class="card admin-stat h-100">
                <div class="card-body">
                    <div class="admin-stat-number"><?= (int)$number ?></div>
                    <div class="text-muted small mb-2"><?= e($label) ?></div>
                    <a href="<?= e($link) ?>" class="small fw-medium stretched-link"><?= e($linkText) ?></a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Latest messages -->
<div class="card">
    <div class="card-body p-0">
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <h2 class="h5 mb-0">Latest Messages</h2>
            <a href="messages.php" class="small">View all</a>
        </div>
        <?php if ($latestMessages): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">From</th>
                            <th scope="col">Subject</th>
                            <th scope="col">Received</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($latestMessages as $msg): ?>
                            <tr<?= $msg['is_read'] ? '' : ' class="fw-semibold"' ?>>
                                <td><?= e($msg['name']) ?></td>
                                <td><?= $msg['subject'] !== null && $msg['subject'] !== '' ? e($msg['subject']) : '<span class="text-muted">(no subject)</span>' ?></td>
                                <td class="text-nowrap small"><?= e(date('M d, Y g:i A', strtotime($msg['created_at']))) ?></td>
                                <td>
                                    <?php if ($msg['is_read']): ?>
                                        <span class="badge text-bg-secondary">Read</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-warning">New</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted p-3 mb-0">No messages yet.</p>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
