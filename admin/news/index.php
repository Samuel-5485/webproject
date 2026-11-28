<?php
/*
 * Admin: list of news articles (FR11), newest first, 20 per page.
 */
require_once __DIR__ . '/../includes/auth.php';

$perPage = 20;
$total = (int)$pdo->query('SELECT COUNT(*) FROM news')->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
$page = min(max(1, (int)($_GET['page'] ?? 1)), $totalPages);
$offset = ($page - 1) * $perPage;

// $perPage and $offset are integers we calculated, so they are safe in the SQL.
$news = $pdo->query(
    "SELECT id, title, image, published_at FROM news
     ORDER BY published_at DESC LIMIT $perPage OFFSET $offset"
)->fetchAll();

$pageTitle = 'Manage News';
include __DIR__ . '/../includes/admin-header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h3 mb-0">News <span class="text-muted fs-6">(<?= $total ?>)</span></h1>
    <a href="create.php" class="btn btn-primary">+ Add News</a>
</div>

<div class="card">
    <?php if ($news): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="d-none d-sm-table-cell">Image</th>
                        <th scope="col">Title</th>
                        <th scope="col">Published</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($news as $item): ?>
                        <?php $isScheduled = strtotime($item['published_at']) > time(); ?>
                        <tr>
                            <td class="d-none d-sm-table-cell">
                                <?php if ($item['image']): ?>
                                    <img src="<?= BASE_URL ?>uploads/<?= e($item['image']) ?>" alt="" class="admin-thumb">
                                <?php else: ?>
                                    <span class="admin-thumb admin-thumb-empty" aria-hidden="true"></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($isScheduled): ?>
                                    <!-- Not on the website yet, so link to the edit page instead -->
                                    <a href="edit.php?id=<?= (int)$item['id'] ?>" class="fw-medium text-decoration-none"><?= e($item['title']) ?></a>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>news-detail.php?id=<?= (int)$item['id'] ?>" target="_blank" rel="noopener"
                                       class="fw-medium text-decoration-none" title="Open on the website"><?= e($item['title']) ?></a>
                                <?php endif; ?>
                            </td>
                            <td class="text-nowrap small">
                                <?= e(date('M d, Y g:i A', strtotime($item['published_at']))) ?>
                                <?php if ($isScheduled): ?>
                                    <span class="badge text-bg-info" title="Hidden on the website until this date">Scheduled</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="edit.php?id=<?= (int)$item['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <!-- Delete is a POST form (with CSRF token), never a plain link -->
                                <form method="post" action="delete.php" class="d-inline"
                                      data-confirm="Delete this news article? This cannot be undone.">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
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
            No news yet. <a href="create.php">Add the first article</a>.
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/pagination.php'; ?>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
