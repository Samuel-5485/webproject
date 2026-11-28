<?php
/*
 * Staff list (FR4): all staff, with a filter by department.
 * Filter uses the department slug: staff.php?dept=computer-science
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Departments for the filter dropdown (no user input).
$departments = $pdo->query('SELECT name, slug FROM departments ORDER BY name')->fetchAll();

$selected = trim($_GET['dept'] ?? '');

// Base query; LEFT JOIN so staff without a department are still listed.
$sql = 'SELECT s.full_name, s.title, s.email, s.photo, d.name AS department_name
        FROM staff s
        LEFT JOIN departments d ON d.id = s.department_id';
$params = [];

if ($selected !== '') {
    // Value comes from the URL: add it as a parameter, never into the SQL string.
    $sql .= ' WHERE d.slug = ?';
    $params[] = $selected;
}
$sql .= ' ORDER BY s.full_name';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$staff = $stmt->fetchAll();

$pageTitle = 'Staff';
include 'includes/header.php';
?>

<!-- ===== Page banner ===== -->
<section class="page-banner">
    <div class="container">
        <h1>Our Staff</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Staff</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Filter form: a normal GET form, so it works without JavaScript too -->
        <form method="get" action="staff.php" class="row g-2 align-items-end mb-4">
            <div class="col-12 col-sm-8 col-md-5">
                <label for="dept" class="form-label">Filter by department</label>
                <select name="dept" id="dept" class="form-select">
                    <option value="">All departments</option>
                    <?php foreach ($departments as $dept): ?>
                        <option value="<?= e($dept['slug']) ?>" <?= $dept['slug'] === $selected ? 'selected' : '' ?>>
                            <?= e($dept['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Filter</button>
                <?php if ($selected !== ''): ?>
                    <a href="staff.php" class="btn btn-outline-primary">Clear</a>
                <?php endif; ?>
            </div>
        </form>

        <?php if ($staff): ?>
            <p class="text-muted small"><?= count($staff) ?> staff member<?= count($staff) === 1 ? '' : 's' ?> found.</p>
            <div class="row g-4">
                <?php foreach ($staff as $person): ?>
                    <?php include 'includes/staff-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-center text-muted">No staff members found.</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
