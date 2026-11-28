<?php
/*
 * Events (FR6): upcoming events (soonest first) and past events (latest first).
 * An event is "upcoming" if its date is now or later.
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

// No user input in these queries, so query() is safe.
$upcoming = $pdo->query(
    'SELECT title, description, location, event_date FROM events
     WHERE event_date >= NOW() ORDER BY event_date ASC'
)->fetchAll();

// Only the 10 most recent past events, so the page does not grow forever.
$past = $pdo->query(
    'SELECT title, description, location, event_date FROM events
     WHERE event_date < NOW() ORDER BY event_date DESC LIMIT 10'
)->fetchAll();

/*
 * Print one event. A small function, because both lists use the same layout.
 */
function render_event($event, $isPast = false) {
    $time = strtotime($event['event_date']);
    ?>
    <div class="event-item<?= $isPast ? ' event-past' : '' ?> mb-3">
        <div class="event-date">
            <span class="day"><?= date('d', $time) ?></span>
            <span class="month"><?= date('M', $time) ?></span>
            <span class="year"><?= date('Y', $time) ?></span>
        </div>
        <div>
            <h3><?= e($event['title']) ?></h3>
            <div class="event-meta mb-1">
                <?= e(date('l, M d, Y \a\t g:i A', $time)) ?>
                <?php if ($event['location']): ?>
                    &middot; <?= e($event['location']) ?>
                <?php endif; ?>
            </div>
            <?php if ($event['description']): ?>
                <p class="small mb-0"><?= nl2br(e($event['description'])) ?></p>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

$pageTitle = 'Events';
include 'includes/header.php';
?>

<!-- ===== Page banner ===== -->
<section class="page-banner">
    <div class="container">
        <h1>Events</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Events</li>
            </ol>
        </nav>
    </div>
</section>

<!-- ===== Upcoming ===== -->
<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">
                <h2 class="section-title">Upcoming Events</h2>
                <div class="mt-4">
                    <?php if ($upcoming): ?>
                        <?php foreach ($upcoming as $event) { render_event($event); } ?>
                    <?php else: ?>
                        <p class="text-muted">No upcoming events at the moment. Please check back later.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== Past ===== -->
<section class="section section-alt">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">
                <h2 class="section-title">Past Events</h2>
                <div class="mt-4">
                    <?php if ($past): ?>
                        <?php foreach ($past as $event) { render_event($event, true); } ?>
                    <?php else: ?>
                        <p class="text-muted">No past events yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
