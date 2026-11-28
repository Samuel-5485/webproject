<?php
/*
 * Departments list (FR3): every department as a card,
 * each linking to department.php?slug=...
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

// No user input in this query, so query() is safe.
// The sub-query counts how many staff each department has.
$departments = $pdo->query(
    'SELECT d.name, d.slug, d.description, d.image,
            (SELECT COUNT(*) FROM staff s WHERE s.department_id = d.id) AS staff_count
     FROM departments d
     ORDER BY d.name'
)->fetchAll();

$pageTitle = 'Departments';
include 'includes/header.php';
?>

<!-- ===== Page banner ===== -->
<section class="page-banner">
    <div class="container">
        <h1>Departments</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Departments</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if ($departments): ?>
            <div class="row g-4">
                <?php foreach ($departments as $dept): ?>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="card dept-card card-hover h-100">
                            <?php if ($dept['image']): ?>
                                <img src="uploads/<?= e($dept['image']) ?>" class="card-img-top" alt="<?= e($dept['name']) ?>" loading="lazy">
                            <?php endif; ?>
                            <div class="card-body p-4">
                                <?php if (!$dept['image']): ?>
                                    <!-- First letter of the name as a simple icon when there is no image -->
                                    <span class="dept-initial" aria-hidden="true"><?= e(mb_substr($dept['name'], 0, 1)) ?></span>
                                <?php endif; ?>
                                <h2 class="card-title"><?= e($dept['name']) ?></h2>
                                <p class="card-text text-muted small"><?= e(excerpt($dept['description'], 140)) ?></p>
                                <p class="small mb-2"><?= (int)$dept['staff_count'] ?> staff member<?= $dept['staff_count'] == 1 ? '' : 's' ?></p>
                                <a href="department.php?slug=<?= urlencode($dept['slug']) ?>" class="stretched-link fw-medium">View department</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-center text-muted">No departments have been added yet.</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
