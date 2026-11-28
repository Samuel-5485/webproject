<?php
/*
 * One news article (FR5): news-detail.php?id=1
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';

// (int) turns anything that is not a number into 0, which matches no article.
$id = (int)($_GET['id'] ?? 0);

// Scheduled articles (future publish date) are treated as not found.
$stmt = $pdo->prepare('SELECT * FROM news WHERE id = ? AND published_at <= NOW()');
$stmt->execute([$id]);
$article = $stmt->fetch();

// Unknown id: friendly "not found" page with a 404 status.
if (!$article) {
    http_response_code(404);
    $pageTitle = 'News Not Found';
    include 'includes/header.php';
    ?>
    <section class="section">
        <div class="container text-center">
            <h1 class="h2">Article not found</h1>
            <p class="text-muted">The news article you are looking for does not exist or has been removed.</p>
            <a href="news.php" class="btn btn-primary">Back to News</a>
        </div>
    </section>
    <?php
    include 'includes/footer.php';
    exit;
}

// A few other recent articles for the sidebar
$stmt = $pdo->prepare(
    'SELECT id, title, published_at FROM news WHERE id <> ? AND published_at <= NOW() ORDER BY published_at DESC LIMIT 4'
);
$stmt->execute([$article['id']]);
$recent = $stmt->fetchAll();

$pageTitle = $article['title'];
include 'includes/header.php';
?>

<!-- ===== Page banner ===== -->
<section class="page-banner">
    <div class="container">
        <h1><?= e($article['title']) ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="news.php">News</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e(excerpt($article['title'], 40)) ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <article class="col-lg-8">
                <p class="text-muted small mb-3">
                    Published <?= e(date('F d, Y', strtotime($article['published_at']))) ?>
                </p>
                <?php if ($article['image']): ?>
                    <img src="uploads/<?= e($article['image']) ?>" class="img-fluid rounded-3 mb-4" alt="<?= e($article['title']) ?>">
                <?php endif; ?>
                <!-- e() first (safety), then nl2br() to keep the admin's line breaks -->
                <div class="article-body"><?= nl2br(e($article['body'])) ?></div>
                <a href="news.php" class="btn btn-outline-primary mt-4">&larr; Back to News</a>
            </article>

            <aside class="col-lg-4">
                <div class="card">
                    <div class="card-body p-4">
                        <h2 class="h5">Recent News</h2>
                        <?php if ($recent): ?>
                            <ul class="list-unstyled mb-0">
                                <?php foreach ($recent as $item): ?>
                                    <li class="py-2 border-bottom">
                                        <a href="news-detail.php?id=<?= (int)$item['id'] ?>" class="fw-medium text-decoration-none"><?= e($item['title']) ?></a>
                                        <div class="text-muted small"><?= e(date('M d, Y', strtotime($item['published_at']))) ?></div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-muted small mb-0">No other news yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
