<?php
/*
 * Admin: add a news article (FR11).
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/_form.php';

$errors = [];
$form = ['title' => '', 'body' => '', 'published_at' => date('Y-m-d\TH:i'), 'remove_image' => false];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post_too_large()) {
        $errors['form'] = 'The form was too large to send. Please choose a smaller image (max 2 MB).';
    } elseif (!csrf_check()) {
        $errors['form'] = 'Your session has expired. Please try again.';
    } else {
        $publishedAt = news_read_input($form, $errors);

        // Upload the image only when the text fields are fine,
        // so a failed form never leaves an unused file behind.
        $image = null;
        if (!$errors) {
            $image = upload_image($_FILES['image'] ?? [], 'uploads/', $uploadError);
            if ($uploadError) {
                $errors['image'] = $uploadError;
            }
        }

        if (!$errors) {
            $stmt = $pdo->prepare(
                'INSERT INTO news (admin_id, title, body, image, published_at) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([$currentAdmin['id'], $form['title'], $form['body'], $image, $publishedAt]);

            set_flash('success', 'News article "' . $form['title'] . '" was added.');
            redirect('index.php');
        }
    }
}

$pageTitle = 'Add News';
include __DIR__ . '/../includes/admin-header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">News</a></li>
        <li class="breadcrumb-item active" aria-current="page">Add</li>
    </ol>
</nav>
<h1 class="h3 mb-4">Add News</h1>

<?php news_render_form($form, $errors, null, 'Save Article'); ?>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
