<?php
/*
 * Admin: add a department (FR14).
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/_form.php';

$errors = [];
$form = ['name' => '', 'slug' => '', 'head_name' => '', 'description' => '', 'remove_image' => false];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post_too_large()) {
        $errors['form'] = 'The form was too large to send. Please choose a smaller image (max 2 MB).';
    } elseif (!csrf_check()) {
        $errors['form'] = 'Your session has expired. Please try again.';
    } else {
        dept_read_input($pdo, $form, $errors);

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
                'INSERT INTO departments (name, slug, description, head_name, image) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $form['name'],
                $form['slug'],
                $form['description'] !== '' ? $form['description'] : null,
                $form['head_name'] !== '' ? $form['head_name'] : null,
                $image,
            ]);

            set_flash('success', 'Department "' . $form['name'] . '" was added.');
            redirect('index.php');
        }
    }
}

$pageTitle = 'Add Department';
include __DIR__ . '/../includes/admin-header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Departments</a></li>
        <li class="breadcrumb-item active" aria-current="page">Add</li>
    </ol>
</nav>
<h1 class="h3 mb-4">Add Department</h1>

<?php dept_render_form($form, $errors, null, 'Save Department'); ?>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
