<?php
/*
 * Admin: list of staff members (FR13), sorted by name, 20 per page.
 * Optional filter: staff/index.php?department=3  (or department=none)
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/_form.php';

$departments = staff_departments($pdo);

// Department filter: '' = all, 'none' = staff without a department, or an id.
$filter = is_string($_GET['department'] ?? null) ? $_GET['department'] : '';
$where = '';
$params = [];
if ($filter === 'none') {
    $where = 'WHERE s.department_id IS NULL';
} elseif ($filter !== '' && isset($departments[(int)$filter])) {
    $filter = (string)(int)$filter;
    $where = 'WHERE s.department_id = ?';
    $params[] = (int)$filter;
} else {
    $filter = '';
}

$perPage = 20;
$stmt = $pdo->prepare("SELECT COUNT(*) FROM staff s $where");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
$page = min(max(1, (int)($_GET['page'] ?? 1)), $totalPages);
$offset = ($page - 1) * $perPage;

// $perPage and $offset are integers we calculated, so they are safe in the SQL.
$stmt = $pdo->prepare(
    "SELECT s.id, s.full_name, s.title, s.email, s.photo, d.name AS department_name
     FROM staff s LEFT JOIN departments d ON d.id = s.department_id
     $where
     ORDER BY s.full_name LIMIT $perPage OFFSET $offset"
);
$stmt->execute($params);
$staff = $stmt->fetchAll();

$pageParams = $filter !== '' ? ['department' => $filter] : [];

$pageTitle = 'Manage Staff';
include __DIR__ . '/../includes/admin-header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">Staff <span class="text-muted fs-6">(<?= $total ?>)</span></h1>
    <a href="create.php" class="btn btn-primary">+ Add Staff Member</a>
</div>

<!-- Department filter (GET form, so the filtered list can be bookmarked) -->
<form method="get" class="row g-2 align-items-center mb-3">
    <div class="col-auto">
        <label for="department" class="col-form-label">Department:</label>
    </div>
    <div class="col-auto">
        <select id="department" name="department" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">All departments</option>
            <?php foreach ($departments as $id => $name): ?>
                <option value="<?= (int)$id ?>" <?= (string)$id === $filter ? 'selected' : '' ?>><?= e($name) ?></option>
            <?php endforeach; ?>
            <option value="none" <?= $filter === 'none' ? 'selected' : '' ?>>— No department —</option>
        </select>
    </div>
    <noscript><div class="col-auto"><button type="submit" class="btn btn-sm btn-outline-primary">Filter</button></div></noscript>
</form>

<div class="card">
    <?php if ($staff): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="d-none d-sm-table-cell">Photo</th>
                        <th scope="col">Name</th>
                        <th scope="col" class="d-none d-md-table-cell">Department</th>
                        <th scope="col" class="d-none d-lg-table-cell">E-mail</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($staff as $person): ?>
                        <tr>
                            <td class="d-none d-sm-table-cell">
                                <?php if ($person['photo']): ?>
                                    <img src="<?= BASE_URL ?>uploads/<?= e($person['photo']) ?>" alt="" class="admin-thumb">
                                <?php else: ?>
                                    <span class="admin-thumb admin-thumb-empty" aria-hidden="true"></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-medium"><?= e($person['full_name']) ?></div>
                                <?php if ($person['title']): ?>
                                    <div class="small text-muted"><?= e($person['title']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="d-none d-md-table-cell small">
                                <?= $person['department_name'] !== null ? e($person['department_name']) : '<span class="text-muted">—</span>' ?>
                            </td>
                            <td class="d-none d-lg-table-cell small text-break">
                                <?= $person['email'] ? e($person['email']) : '<span class="text-muted">—</span>' ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="edit.php?id=<?= (int)$person['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <!-- Delete is a POST form (with CSRF token), never a plain link -->
                                <form method="post" action="delete.php" class="d-inline"
                                      data-confirm="Delete this staff member? This cannot be undone.">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$person['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php elseif ($filter !== ''): ?>
        <div class="card-body text-center text-muted py-5">
            No staff in this department. <a href="index.php">Show all staff</a>.
        </div>
    <?php else: ?>
        <div class="card-body text-center text-muted py-5">
            No staff yet. <a href="create.php">Add the first staff member</a>.
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/pagination.php'; ?>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
