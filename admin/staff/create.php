<?php
/*
 * Admin: add a staff member (FR13).
 * staff/create.php?department=3 pre-selects a department.
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/_form.php';

$departments = staff_departments($pdo);

$errors = [];
$preselect = (int)($_GET['department'] ?? 0);
$form = [
    'full_name'     => '',
    'title'         => '',
    'email'         => '',
    'department_id' => isset($departments[$preselect]) ? (string)$preselect : '',
    'remove_photo'  => false,
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post_too_large()) {
        $errors['form'] = 'The form was too large to send. Please choose a smaller photo (max 2 MB).';
    } elseif (!csrf_check()) {
        $errors['form'] = 'Your session has expired. Please try again.';
    } else {
        $departmentId = staff_read_input($form, $errors, $departments);

        // Upload the photo only when the text fields are fine,
        // so a failed form never leaves an unused file behind.
        $photo = null;
        if (!$errors) {
            $photo = upload_image($_FILES['photo'] ?? [], 'uploads/', $uploadError);
            if ($uploadError) {
                $errors['photo'] = $uploadError;
            }
        }

        if (!$errors) {
            $stmt = $pdo->prepare(
                'INSERT INTO staff (department_id, full_name, title, email, photo) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $departmentId,
                $form['full_name'],
                $form['title'] !== '' ? $form['title'] : null,
                $form['email'] !== '' ? $form['email'] : null,
                $photo,
            ]);

            set_flash('success', 'Staff member "' . $form['full_name'] . '" was added.');
            redirect('index.php');
        }
    }
}

$pageTitle = 'Add Staff Member';
include __DIR__ . '/../includes/admin-header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Staff</a></li>
        <li class="breadcrumb-item active" aria-current="page">Add</li>
    </ol>
</nav>
<h1 class="h3 mb-4">Add Staff Member</h1>

<?php staff_render_form($form, $errors, $departments, null, 'Save Staff Member'); ?>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
