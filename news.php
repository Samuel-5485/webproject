<?php
/*
 * News list (FR5) with keyword search (FR8) and pagination.
 *     news.php            all news, newest first
 *     news.php?q=exam     only news whose title or body contains "exam"
 *     news.php?page=2     second page
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

$perPage = 9;
$q = trim($_GET['q'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));

// Build the WHERE part. The search word is ALWAYS sent as a parameter.
// Articles with a future publish date are scheduled and not shown yet.
$where = 'WHERE published_at <= NOW()';
$params = [];
if ($q !== '') {
    // Escape % and _ so they are searched literally, not used as wildcards.
    $like = '%' . addcslashes($q, '%_\\') . '%';
    $where .= ' AND (title LIKE ? OR body LIKE ?)';
    $params = [$like, $like];
}

// How many results in total (needed for the page links)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM news $where");
$stmt->execute($params);
$total = (int)$stmt->fetchColumn();

$totalPages = max(1, (int)ceil($total / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// LIMIT/OFFSET are integers we calculated ourselves (cast with (int) above),
// so it is safe to put them directly in the SQL.
$stmt = $pdo->prepare(
    "SELECT id, title, body, image, published_at FROM news $where
     ORDER BY published_at DESC LIMIT $perPage OFFSET $offset"
);
$stmt->execute($params);
$news = $stmt->fetchAll();

// Link to another page of results, keeping the search word.
function news_page_url($pageNumber, $q) {
    $query = ['page' => $pageNumber];
    if ($q !== '') {
        $query['q'] = $q;
    }
    return 'news.php?' . http_build_query($query);
}

$pageTitle = 'News';
include 'includes/header.php';
?>

<!-- ===== Page banner ===== -->
<section class="page-banner">
    <div class="container">
        <h1>News</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">News</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Search form (GET, so the search can be bookmarked or shared) -->
        <form method="get" action="news.php" class="row g-2 mb-4" role="search">
            <div class="col-12 col-md-6">
                <label for="q" class="visually-hidden">Search news</label>
                <input type="search" name="q" id="q" class="form-control"
                       placeholder="Search news by keyword..." value="<?= e($q) ?>" maxlength="100">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Search</button>
                <?php if ($q !== ''): ?>
                    <a href="news.php" class="btn btn-outline-primary">Clear</a>
                <?php endif; ?>
            </div>
        </form>

        <?php if ($q !== ''): ?>
            <p class="text-muted small">
                <?= $total ?> result<?= $total === 1 ? '' : 's' ?> for "<?= e($q) ?>".
            </p>
        <?php endif; ?>

        <?php if ($news): ?>
            <div class="row g-4">
                <?php foreach ($news as $item): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card card-hover h-100">
                            <?php if ($item['image']): ?>
                                <img src="uploads/<?= e($item['image']) ?>" class="card-img-top" alt="<?= e($item['title']) ?>" loading="lazy">
                            <?php else: ?>
                                <div class="img-placeholder">News</div>
                            <?php endif; ?>
                            <div class="card-body">
                                <small class="text-muted"><?= e(date('M d, Y', strtotime($item['published_at']))) ?></small>
                                <h2 class="card-title mt-1"><?= e($item['title']) ?></h2>
                                <p class="card-text small"><?= e(excerpt($item['body'], 120)) ?></p>
                                <a href="news-detail.php?id=<?= (int)$item['id'] ?>" class="stretched-link fw-medium">Read more</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <nav aria-label="News pages" class="mt-5">
                    <ul class="pagination justify-content-center flex-wrap">
                        <li class="page-item<?= $page <= 1 ? ' disabled' : '' ?>">
                            <a class="page-link" href="<?= e(news_page_url($page - 1, $q)) ?>">Previous</a>
                        </li>
                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item<?= $i === $page ? ' active' : '' ?>">
                                <a class="page-link" href="<?= e(news_page_url($i, $q)) ?>"
                                   <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                        <li class="page-item<?= $page >= $totalPages ? ' disabled' : '' ?>">
                            <a class="page-link" href="<?= e(news_page_url($page + 1, $q)) ?>">Next</a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php elseif ($q !== ''): ?>
            <p class="text-center text-muted">No news matches your search. Try another keyword.</p>
        <?php else: ?>
            <p class="text-center text-muted">No news yet.</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
