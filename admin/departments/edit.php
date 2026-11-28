<?php
/*
 * Admin: edit a department (FR14). departments/edit.php?id=2
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/_form.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM departments WHERE id = ?');
$stmt->execute([$id]);
$dept = $stmt->fetch();

if (!$dept) {
    set_flash('warning', 'That department does not exist (it may have been deleted).');
    redirect('index.php');
}

$errors = [];
$form = [
    'name'         => $dept['name'],
    'slug'         => $dept['slug'],
    'head_name'    => $dept['head_name'] ?? '',
    'description'  => $dept['description'] ?? '',
    'remove_image' => false,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post_too_large()) {
        $errors['form'] = 'The form was too large to send. Please choose a smaller image (max 2 MB).';
    } elseif (!csrf_check()) {
        $errors['form'] = 'Your session has expired. Please try again.';
    } else {
        dept_read_input($pdo, $form, $errors, $dept['id']);

        $newImage = null;
        if (!$errors) {
            $newImage = upload_image($_FILES['image'] ?? [], 'uploads/', $uploadError);
            if ($uploadError) {
                $errors['image'] = $uploadError;
            }
        }

        if (!$errors) {
            // Decide which image to keep: new upload > removed > unchanged.
            $image = $dept['image'];
            if ($newImage) {
                $image = $newImage;
            } elseif ($form['remove_image']) {
                $image = null;
            }

            $stmt = $pdo->prepare(
                'UPDATE departments SET name = ?, slug = ?, description = ?, head_name = ?, image = ? WHERE id = ?'
            );
            $stmt->execute([
                $form['name'],
                $form['slug'],
                $form['description'] !== '' ? $form['description'] : null,
                $form['head_name'] !== '' ? $form['head_name'] : null,
                $image,
                $dept['id'],
            ]);

            // Delete the old file only after the database was updated.
            if ($dept['image'] && $dept['image'] !== $image) {
                delete_upload($dept['image']);
            }

            set_flash('success', 'Department "' . $form['name'] . '" was updated.');
            redirect('index.php');
        }
    }
}

$pageTitle = 'Edit Department';
include __DIR__ . '/../includes/admin-header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Departments</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
</nav>
<h1 class="h3 mb-4">Edit Department</h1>

<?php dept_render_form($form, $errors, $dept['image'], 'Save Changes'); ?>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
