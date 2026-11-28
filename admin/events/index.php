<?php
/*
 * Admin: list of events (FR12).
 *   events/index.php            upcoming events, soonest first
 *   events/index.php?show=past  past events, latest first
 */
require_once __DIR__ . '/../includes/auth.php';

$show = ($_GET['show'] ?? '') === 'past' ? 'past' : 'upcoming';

// Both versions of the SQL are fixed text chosen by us (not user input).
if ($show === 'past') {
    $where = 'event_date < NOW()';
    $order = 'event_date DESC';
} else {
    $where = 'event_date >= NOW()';
    $order = 'event_date ASC';
}

$upcomingCount = (int)$pdo->query('SELECT COUNT(*) FROM events WHERE event_date >= NOW()')->fetchColumn();
$pastCount     = (int)$pdo->query('SELECT COUNT(*) FROM events WHERE event_date < NOW()')->fetchColumn();
$total = $show === 'past' ? $pastCount : $upcomingCount;

$perPage = 20;
$totalPages = max(1, (int)ceil($total / $perPage));
$page = min(max(1, (int)($_GET['page'] ?? 1)), $totalPages);
$offset = ($page - 1) * $perPage;

$events = $pdo->query(
    "SELECT id, title, location, event_date FROM events
     WHERE $where ORDER BY $order LIMIT $perPage OFFSET $offset"
)->fetchAll();

$pageParams = ['show' => $show];   // keep the tab when changing page

$pageTitle = 'Manage Events';
include __DIR__ . '/../includes/admin-header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Events</h1>
    <a href="create.php" class="btn btn-primary">+ Add Event</a>
</div>

<ul class="nav nav-tabs mb-0">
    <li class="nav-item">
        <a class="nav-link<?= $show === 'upcoming' ? ' active' : '' ?>" href="index.php"
           <?= $show === 'upcoming' ? 'aria-current="page"' : '' ?>>Upcoming (<?= $upcomingCount ?>)</a>
    </li>
    <li class="nav-item">
        <a class="nav-link<?= $show === 'past' ? ' active' : '' ?>" href="index.php?show=past"
           <?= $show === 'past' ? 'aria-current="page"' : '' ?>>Past (<?= $pastCount ?>)</a>
    </li>
</ul>

<div class="card rounded-top-0">
    <?php if ($events): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Date</th>
                        <th scope="col">Title</th>
                        <th scope="col" class="d-none d-md-table-cell">Location</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $event): ?>
                        <tr>
                            <td class="text-nowrap small"><?= e(date('M d, Y g:i A', strtotime($event['event_date']))) ?></td>
                            <td class="fw-medium"><?= e($event['title']) ?></td>
                            <td class="d-none d-md-table-cell small"><?= $event['location'] ? e($event['location']) : '<span class="text-muted">&ndash;</span>' ?></td>
                            <td class="text-end text-nowrap">
                                <a href="edit.php?id=<?= (int)$event['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="post" action="delete.php" class="d-inline"
                                      data-confirm="Delete this event? This cannot be undone.">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$event['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="card-body text-center text-muted py-5">
            <?= $show === 'past' ? 'No past events.' : 'No upcoming events. <a href="create.php">Add one</a>.' ?>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/pagination.php'; ?>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
