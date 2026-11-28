<?php
/*
 * Admin: edit a staff member (FR13). staff/edit.php?id=5
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/_form.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM staff WHERE id = ?');
$stmt->execute([$id]);
$person = $stmt->fetch();

if (!$person) {
    set_flash('warning', 'That staff member does not exist (they may have been deleted).');
    redirect('index.php');
}

$departments = staff_departments($pdo);

$errors = [];
$form = [
    'full_name'     => $person['full_name'],
    'title'         => $person['title'] ?? '',
    'email'         => $person['email'] ?? '',
    'department_id' => $person['department_id'] !== null ? (string)$person['department_id'] : '',
    'remove_photo'  => false,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post_too_large()) {
        $errors['form'] = 'The form was too large to send. Please choose a smaller photo (max 2 MB).';
    } elseif (!csrf_check()) {
        $errors['form'] = 'Your session has expired. Please try again.';
    } else {
        $departmentId = staff_read_input($form, $errors, $departments);

        $newPhoto = null;
        if (!$errors) {
            $newPhoto = upload_image($_FILES['photo'] ?? [], 'uploads/', $uploadError);
            if ($uploadError) {
                $errors['photo'] = $uploadError;
            }
        }

        if (!$errors) {
            // Decide which photo to keep: new upload > removed > unchanged.
            $photo = $person['photo'];
            if ($newPhoto) {
                $photo = $newPhoto;
            } elseif ($form['remove_photo']) {
                $photo = null;
            }

            $stmt = $pdo->prepare(
                'UPDATE staff SET department_id = ?, full_name = ?, title = ?, email = ?, photo = ? WHERE id = ?'
            );
            $stmt->execute([
                $departmentId,
                $form['full_name'],
                $form['title'] !== '' ? $form['title'] : null,
                $form['email'] !== '' ? $form['email'] : null,
                $photo,
                $person['id'],
            ]);

            // Delete the old file only after the database was updated.
            if ($person['photo'] && $person['photo'] !== $photo) {
                delete_upload($person['photo']);
            }

            set_flash('success', 'Staff member "' . $form['full_name'] . '" was updated.');
            redirect('index.php');
        }
    }
}

$pageTitle = 'Edit Staff Member';
include __DIR__ . '/../includes/admin-header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Staff</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
</nav>
<h1 class="h3 mb-4">Edit Staff Member</h1>

<?php staff_render_form($form, $errors, $departments, $person['photo'], 'Save Changes'); ?>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
