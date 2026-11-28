<?php
/*
 * Admin: delete a news article (FR11).
 * Only accepts POST from the Delete button on news/index.php (with CSRF token),
 * so a link or image on another site cannot delete anything.
 */
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check()) {
    set_flash('danger', 'The article was not deleted. Please use the Delete button and try again.');
    redirect('index.php');
}

$id = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT title, image FROM news WHERE id = ?');
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article) {
    set_flash('warning', 'That news article was already deleted.');
    redirect('index.php');
}

$stmt = $pdo->prepare('DELETE FROM news WHERE id = ?');
$stmt->execute([$id]);
delete_upload($article['image']);   // remove the image file too

set_flash('success', 'News article "' . $article['title'] . '" was deleted.');
redirect('index.php');
