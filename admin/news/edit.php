<?php
/*
 * Admin: edit a news article (FR11). news/edit.php?id=5
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/_form.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM news WHERE id = ?');
$stmt->execute([$id]);
$article = $stmt->fetch();

if (!$article) {
    set_flash('warning', 'That news article does not exist (it may have been deleted).');
    redirect('index.php');
}

$errors = [];
$form = [
    'title'        => $article['title'],
    'body'         => $article['body'],
    'published_at' => to_datetime_local($article['published_at']),
    'remove_image' => false,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post_too_large()) {
        $errors['form'] = 'The form was too large to send. Please choose a smaller image (max 2 MB).';
    } elseif (!csrf_check()) {
        $errors['form'] = 'Your session has expired. Please try again.';
    } else {
        $publishedAt = news_read_input($form, $errors);

        $newImage = null;
        if (!$errors) {
            $newImage = upload_image($_FILES['image'] ?? [], 'uploads/', $uploadError);
            if ($uploadError) {
                $errors['image'] = $uploadError;
            }
        }

        if (!$errors) {
            // Decide which image to keep: new upload > removed > unchanged.
            $image = $article['image'];
            if ($newImage) {
                $image = $newImage;
            } elseif ($form['remove_image']) {
                $image = null;
            }

            $stmt = $pdo->prepare('UPDATE news SET title = ?, body = ?, image = ?, published_at = ? WHERE id = ?');
            $stmt->execute([$form['title'], $form['body'], $image, $publishedAt, $article['id']]);

            // Delete the old file only after the database was updated.
            if ($article['image'] && $article['image'] !== $image) {
                delete_upload($article['image']);
            }

            set_flash('success', 'News article "' . $form['title'] . '" was updated.');
            redirect('index.php');
        }
    }
}

$pageTitle = 'Edit News';
include __DIR__ . '/../includes/admin-header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">News</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
</nav>
<h1 class="h3 mb-4">Edit News</h1>

<?php news_render_form($form, $errors, $article['image'], 'Save Changes'); ?>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
