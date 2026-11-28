<?php
/*
 * Department detail (FR3): department.php?slug=computer-science
 * Shows the description, head of department and the department's staff.
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

$slug = trim($_GET['slug'] ?? '');

// The slug comes from the URL, so we MUST use a prepared statement.
$department = null;
if ($slug !== '') {
    $stmt = $pdo->prepare('SELECT * FROM departments WHERE slug = ?');
    $stmt->execute([$slug]);
    $department = $stmt->fetch();
}

// Unknown or missing slug: show a friendly "not found" page with a 404 status.
if (!$department) {
    http_response_code(404);
    $pageTitle = 'Department Not Found';
    include 'includes/header.php';
    ?>
    <section class="section">
        <div class="container text-center">
            <h1 class="h2">Department not found</h1>
            <p class="text-muted">The department you are looking for does not exist or has been removed.</p>
            <a href="departments.php" class="btn btn-primary">Back to Departments</a>
        </div>
    </section>
    <?php
    include 'includes/footer.php';
    exit;
}

// Staff of this department
$stmt = $pdo->prepare(
    'SELECT full_name, title, email, photo FROM staff WHERE department_id = ? ORDER BY full_name'
);
$stmt->execute([$department['id']]);
$staff = $stmt->fetchAll();

$pageTitle = $department['name'];
include 'includes/header.php';
?>

<!-- ===== Page banner ===== -->
<section class="page-banner">
    <div class="container">
        <h1><?= e($department['name']) ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="departments.php">Departments</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($department['name']) ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- ===== About the department ===== -->
<section class="section section-alt">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <h2 class="section-title">About the Department</h2>
                <!-- nl2br keeps the line breaks the admin typed; e() runs first so it stays safe -->
                <div class="mt-3"><?= nl2br(e($department['description'])) ?></div>
            </div>
            <div class="col-lg-4">
                <?php if ($department['image']): ?>
                    <img src="uploads/<?= e($department['image']) ?>" class="img-fluid rounded-3 mb-3" alt="<?= e($department['name']) ?>">
                <?php endif; ?>
                <div class="card">
                    <div class="card-body p-4">
                        <h3 class="h6 text-muted text-uppercase mb-1">Head of Department</h3>
                        <p class="fw-semibold mb-0"><?= $department['head_name'] ? e($department['head_name']) : 'Not specified' ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== Staff of this department ===== -->
<section class="section">
    <div class="container">
        <h2 class="section-title">Staff</h2>
        <?php if ($staff): ?>
            <div class="row g-4 mt-1">
                <?php foreach ($staff as $person): ?>
                    <?php include 'includes/staff-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-muted mt-3">No staff members have been added to this department yet.</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
