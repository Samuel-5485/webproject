<?php
/*
 * Admin: list of departments (FR14), sorted by name.
 * A school has only a handful of departments, so no pagination is needed.
 */
require_once __DIR__ . '/../includes/auth.php';

$departments = $pdo->query(
    'SELECT d.id, d.name, d.slug, d.head_name, d.image, COUNT(s.id) AS staff_count
     FROM departments d LEFT JOIN staff s ON s.department_id = d.id
     GROUP BY d.id, d.name, d.slug, d.head_name, d.image
     ORDER BY d.name'
)->fetchAll();

$pageTitle = 'Manage Departments';
include __DIR__ . '/../includes/admin-header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">Departments <span class="text-muted fs-6">(<?= count($departments) ?>)</span></h1>
    <a href="create.php" class="btn btn-primary">+ Add Department</a>
</div>

<div class="card">
    <?php if ($departments): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="d-none d-sm-table-cell">Image</th>
                        <th scope="col">Name</th>
                        <th scope="col" class="d-none d-md-table-cell">Head</th>
                        <th scope="col">Staff</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($departments as $dept): ?>
                        <?php
                        // Warn on delete when staff still belong to this department.
                        $confirm = 'Delete this department? This cannot be undone.';
                        if ($dept['staff_count'] > 0) {
                            $confirm = 'Delete this department? Its ' . (int)$dept['staff_count']
                                     . ' staff member(s) will be kept, but without a department. This cannot be undone.';
                        }
                        ?>
                        <tr>
                            <td class="d-none d-sm-table-cell">
                                <?php if ($dept['image']): ?>
                                    <img src="<?= BASE_URL ?>uploads/<?= e($dept['image']) ?>" alt="" class="admin-thumb">
                                <?php else: ?>
                                    <span class="admin-thumb admin-thumb-empty" aria-hidden="true"></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= BASE_URL ?>department.php?slug=<?= urlencode($dept['slug']) ?>" target="_blank" rel="noopener"
                                   class="fw-medium text-decoration-none" title="Open on the website"><?= e($dept['name']) ?></a>
                                <div class="small text-muted"><?= e($dept['slug']) ?></div>
                            </td>
                            <td class="d-none d-md-table-cell small">
                                <?= $dept['head_name'] ? e($dept['head_name']) : '<span class="text-muted">—</span>' ?>
                            </td>
                            <td>
                                <a href="../staff/index.php?department=<?= (int)$dept['id'] ?>" class="text-decoration-none"
                                   title="Show staff in this department"><?= (int)$dept['staff_count'] ?></a>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="edit.php?id=<?= (int)$dept['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <!-- Delete is a POST form (with CSRF token), never a plain link -->
                                <form method="post" action="delete.php" class="d-inline" data-confirm="<?= e($confirm) ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$dept['id'] ?>">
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
            No departments yet. <a href="create.php">Add the first department</a>.
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
