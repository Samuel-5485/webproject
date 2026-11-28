<?php
/*
 * About page (FR2): background/history, mission, vision, core values.
 *
 * All text here is placeholder. Get the real wording from the school
 * office (see docs/PROJECT.md 1.1) – do not invent facts.
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Real counts from the database for the small "at a glance" box.
$deptCount  = $pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn();
$staffCount = $pdo->query('SELECT COUNT(*) FROM staff')->fetchColumn();

$pageTitle = 'About';
include 'includes/header.php';
?>

<!-- ===== Page banner ===== -->
<section class="page-banner">
    <div class="container">
        <h1>About the School</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">About</li>
            </ol>
        </nav>
    </div>
</section>

<!-- ===== Background / history ===== -->
<section class="section section-alt">
    <div class="container">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h2 class="section-title">Our History</h2>
                <p class="mt-3">
                    TODO: replace with real school info – when and why the school was founded,
                    which university or institution it belongs to, and important milestones.
                </p>
                <p>
                    TODO: replace with real school info – a second paragraph about the school
                    today (students, programs, campus).
                </p>
            </div>
            <div class="col-lg-5">
                <!-- TODO: replace with a real photo of the school (assets/images/) -->
                <div class="img-placeholder rounded-3">School photo (TODO)</div>
            </div>
        </div>
    </div>
</section>

<!-- ===== Mission and vision ===== -->
<section class="section">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-md-6">
                <div class="card info-card h-100">
                    <div class="card-body p-4">
                        <h2 class="h4">Our Mission</h2>
                        <p class="mb-0">TODO: replace with real school info – the official mission statement.</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="card info-card h-100">
                    <div class="card-body p-4">
                        <h2 class="h4">Our Vision</h2>
                        <p class="mb-0">TODO: replace with real school info – the official vision statement.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== Core values + at a glance ===== -->
<section class="section section-alt">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <h2 class="section-title">Core Values</h2>
                <!-- TODO: replace with the school's real core values (keep or remove items as needed). -->
                <ul class="mt-3">
                    <li>TODO: core value 1</li>
                    <li>TODO: core value 2</li>
                    <li>TODO: core value 3</li>
                </ul>
            </div>
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-body p-4">
                        <h2 class="h5">At a Glance</h2>
                        <ul class="list-unstyled mb-0">
                            <li><strong><?= (int)$deptCount ?></strong> departments</li>
                            <li><strong><?= (int)$staffCount ?></strong> staff members listed</li>
                        </ul>
                        <a href="departments.php" class="btn btn-primary mt-3">View Departments</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
