<?php
/*
 * Home page (FR1): hero, welcome, departments, latest news,
 * upcoming events, quick stats, contact strip.
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

// These queries contain no user input, so query() is safe here.
// (Any query that uses $_GET / $_POST must use prepare() + execute().)

// Departments (show up to 6 on the home page)
$departments = $pdo->query(
    'SELECT name, slug, description FROM departments ORDER BY name LIMIT 6'
)->fetchAll();

// Latest 3 news articles (future-dated = scheduled, not shown yet)
$news = $pdo->query(
    'SELECT id, title, body, image, published_at FROM news WHERE published_at <= NOW() ORDER BY published_at DESC LIMIT 3'
)->fetchAll();

// Next 3 upcoming events (event date is now or later)
$events = $pdo->query(
    'SELECT title, location, event_date FROM events WHERE event_date >= NOW() ORDER BY event_date ASC LIMIT 3'
)->fetchAll();

// Quick stats: real counts from the database (no invented numbers)
$stats = [
    'Departments'    => $pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn(),
    'Staff Members'  => $pdo->query('SELECT COUNT(*) FROM staff')->fetchColumn(),
    'News Articles'  => $pdo->query('SELECT COUNT(*) FROM news WHERE published_at <= NOW()')->fetchColumn(),
    'Upcoming Events'=> $pdo->query('SELECT COUNT(*) FROM events WHERE event_date >= NOW()')->fetchColumn(),
];

$pageTitle = 'Home';
include 'includes/header.php';
?>

<!-- ===== Hero banner ===== -->
<section class="hero">
    <div class="container">
        <p class="text-uppercase small fw-semibold hero-highlight mb-2">Welcome to</p>
        <h1 class="mb-3"><?= e(SITE_NAME) ?></h1>
        <p class="lead mx-auto mb-4" style="max-width: 640px;">
            TODO: replace with real school info – a one-line tagline for the school.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="departments.php" class="btn btn-accent btn-lg">Explore Departments</a>
            <a href="contact.php" class="btn btn-outline-light btn-lg">Contact Us</a>
        </div>
    </div>
</section>

<!-- ===== Short welcome / about ===== -->
<section class="section section-alt">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h2 class="section-title">About the School</h2>
                <p class="mt-3">
                    TODO: replace with real school info – a short welcome paragraph about the
                    school (two or three sentences). Get this text from the school office.
                </p>
                <a href="about.php" class="btn btn-primary">Read More</a>
            </div>
            <div class="col-lg-5">
                <!-- TODO: replace with a real photo of the school (assets/images/) -->
                <div class="img-placeholder rounded-3">School photo (TODO)</div>
            </div>
        </div>
    </div>
</section>

<!-- ===== Departments ===== -->
<section class="section">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">Our Departments</h2>
            <p class="section-subtitle">Explore the departments of the school.</p>
        </div>

        <?php if ($departments): ?>
            <div class="row g-4">
                <?php foreach ($departments as $dept): ?>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="card dept-card card-hover h-100">
                            <div class="card-body p-4">
                                <!-- First letter of the department name as a simple icon -->
                                <span class="dept-initial" aria-hidden="true"><?= e(mb_substr($dept['name'], 0, 1)) ?></span>
                                <h3 class="card-title"><?= e($dept['name']) ?></h3>
                                <p class="card-text text-muted small"><?= e(excerpt($dept['description'], 100)) ?></p>
                                <a href="department.php?slug=<?= urlencode($dept['slug']) ?>" class="stretched-link fw-medium">Learn more</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="departments.php" class="btn btn-outline-primary">All Departments</a>
            </div>
        <?php else: ?>
            <p class="text-center text-muted">No departments have been added yet.</p>
        <?php endif; ?>
    </div>
</section>

<!-- ===== Latest news ===== -->
<section class="section section-alt">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">Latest News</h2>
            <p class="section-subtitle">Recent news and announcements.</p>
        </div>

        <?php if ($news): ?>
            <div class="row g-4">
                <?php foreach ($news as $item): ?>
                    <div class="col-12 col-md-4">
                        <div class="card card-hover h-100">
                            <?php if ($item['image']): ?>
                                <img src="uploads/<?= e($item['image']) ?>" class="card-img-top" alt="<?= e($item['title']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="img-placeholder">News</div>
                            <?php endif; ?>
                            <div class="card-body">
                                <small class="text-muted"><?= e(date('M d, Y', strtotime($item['published_at']))) ?></small>
                                <h3 class="card-title mt-1"><?= e($item['title']) ?></h3>
                                <p class="card-text small"><?= e(excerpt($item['body'], 100)) ?></p>
                                <a href="news-detail.php?id=<?= (int)$item['id'] ?>" class="stretched-link fw-medium">Read more</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="news.php" class="btn btn-outline-primary">All News</a>
            </div>
        <?php else: ?>
            <p class="text-center text-muted">No news yet.</p>
        <?php endif; ?>
    </div>
</section>

<!-- ===== Upcoming events ===== -->
<section class="section">
    <div class="container">
        <div class="text-center">
            <h2 class="section-title">Upcoming Events</h2>
            <p class="section-subtitle">What is happening at the school.</p>
        </div>

        <?php if ($events): ?>
            <div class="row g-3 justify-content-center">
                <?php foreach ($events as $event): ?>
                    <?php $time = strtotime($event['event_date']); ?>
                    <div class="col-12 col-lg-8">
                        <div class="event-item">
                            <div class="event-date">
                                <span class="day"><?= date('d', $time) ?></span>
                                <span class="month"><?= date('M', $time) ?></span>
                            </div>
                            <div>
                                <h3><?= e($event['title']) ?></h3>
                                <div class="event-meta">
                                    <?= e(date('l, M d, Y \a\t g:i A', $time)) ?>
                                    <?php if ($event['location']): ?>
                                        &middot; <?= e($event['location']) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="events.php" class="btn btn-outline-primary">All Events</a>
            </div>
        <?php else: ?>
            <p class="text-center text-muted">No upcoming events at the moment.</p>
        <?php endif; ?>
    </div>
</section>

<!-- ===== Quick stats (counted from the database) ===== -->
<section class="section stats">
    <div class="container">
        <div class="row g-4 text-center">
            <?php foreach ($stats as $label => $number): ?>
                <div class="col-6 col-md-3">
                    <div class="stat-number"><?= (int)$number ?></div>
                    <div class="stat-label"><?= e($label) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== Contact strip ===== -->
<section class="contact-strip">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 text-center text-md-start">
        <div>
            <h2 class="mb-1">Have a question?</h2>
            <p class="mb-0">Send us a message and we will get back to you.</p>
        </div>
        <a href="contact.php" class="btn btn-primary btn-lg">Contact Us</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
