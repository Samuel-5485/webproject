<?php
/*
 * Shared by staff/create.php and staff/edit.php:
 *   - staff_departments(): list of departments for the dropdown
 *   - staff_read_input():  reads and validates the submitted form
 *   - staff_render_form(): prints the form
 * The "_" in the file name means "not a page": it is only included.
 */
if (!defined('DB_NAME')) {
    exit;   // opened directly in the browser: do nothing
}

const STAFF_TEXT_MAX = 100;   // full_name, title and email are VARCHAR(100)

/**
 * All departments as [id => name], for the dropdown and for validation.
 */
function staff_departments(PDO $pdo) {
    return $pdo->query('SELECT id, name FROM departments ORDER BY name')->fetchAll(PDO::FETCH_KEY_PAIR);
}

/**
 * Read the POSTed fields into $form and add any problems to $errors.
 * Returns the department id to save (int, or null for "no department").
 */
function staff_read_input(array &$form, array &$errors, array $departments) {
    foreach (['full_name', 'title', 'email', 'department_id'] as $field) {
        $value = $_POST[$field] ?? '';
        $form[$field] = is_string($value) ? trim($value) : '';
    }
    $form['remove_photo'] = !empty($_POST['remove_photo']);

    if ($form['full_name'] === '') {
        $errors['full_name'] = 'Please enter the full name.';
    } elseif (mb_strlen($form['full_name']) > STAFF_TEXT_MAX) {
        $errors['full_name'] = 'The name must be at most ' . STAFF_TEXT_MAX . ' characters.';
    }

    if (mb_strlen($form['title']) > STAFF_TEXT_MAX) {
        $errors['title'] = 'The title must be at most ' . STAFF_TEXT_MAX . ' characters.';
    }

    // E-mail is optional, but must be valid when given.
    if ($form['email'] !== '') {
        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid e-mail address (e.g. name@example.com).';
        } elseif (mb_strlen($form['email']) > STAFF_TEXT_MAX) {
            $errors['email'] = 'The e-mail must be at most ' . STAFF_TEXT_MAX . ' characters.';
        }
    }

    // Department is optional ("" = none). Otherwise it must really exist.
    $departmentId = null;
    if ($form['department_id'] !== '') {
        $departmentId = (int)$form['department_id'];
        if (!isset($departments[$departmentId])) {
            $errors['department_id'] = 'Please choose a department from the list.';
            $departmentId = null;
        }
    }
    return $departmentId;
}

/**
 * Print the form.
 *   $form         current values
 *   $errors       validation errors (field => message)
 *   $departments  [id => name]
 *   $currentPhoto file name of the existing photo (edit page), or null
 *   $submitLabel  text on the save button
 */
function staff_render_form(array $form, array $errors, array $departments, $currentPhoto, $submitLabel) {
    $cls = function ($field, $base = 'form-control') use ($errors) {
        return $base . (isset($errors[$field]) ? ' is-invalid' : '');
    };
    ?>
    <?php if (isset($errors['form'])): ?>
        <div class="alert alert-danger" role="alert"><?= e($errors['form']) ?></div>
    <?php elseif ($errors): ?>
        <div class="alert alert-danger" role="alert">Please correct the errors below.</div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body p-4">
            <!-- enctype is required for file uploads -->
            <form method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                <?= csrf_field() ?>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <label for="full_name" class="form-label">Full name <span class="text-danger">*</span></label>
                        <input type="text" id="full_name" name="full_name" class="<?= $cls('full_name') ?>"
                               value="<?= e($form['full_name']) ?>" maxlength="<?= STAFF_TEXT_MAX ?>" required>
                        <div class="invalid-feedback"><?= e($errors['full_name'] ?? 'Please enter the full name.') ?></div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="title" class="form-label">Title / position</label>
                        <input type="text" id="title" name="title" class="<?= $cls('title') ?>"
                               value="<?= e($form['title']) ?>" maxlength="<?= STAFF_TEXT_MAX ?>"
                               placeholder="e.g. Lecturer, Head of Department">
                        <div class="invalid-feedback"><?= e($errors['title'] ?? '') ?></div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" id="email" name="email" class="<?= $cls('email') ?>"
                               value="<?= e($form['email']) ?>" maxlength="<?= STAFF_TEXT_MAX ?>">
                        <div class="invalid-feedback"><?= e($errors['email'] ?? 'Please enter a valid e-mail address.') ?></div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="department_id" class="form-label">Department</label>
                        <select id="department_id" name="department_id" class="<?= $cls('department_id', 'form-select') ?>">
                            <option value="">— No department —</option>
                            <?php foreach ($departments as $id => $name): ?>
                                <option value="<?= (int)$id ?>" <?= (string)$id === (string)$form['department_id'] ? 'selected' : '' ?>>
                                    <?= e($name) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="invalid-feedback"><?= e($errors['department_id'] ?? '') ?></div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="photo" class="form-label"><?= $currentPhoto ? 'Replace photo' : 'Photo' ?> (optional)</label>
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp"
                           class="<?= $cls('photo') ?>">
                    <div class="form-text">JPG, PNG or WEBP, max 2 MB. A square photo looks best.</div>
                    <div class="invalid-feedback"><?= e($errors['photo'] ?? '') ?></div>
                </div>

                <?php if ($currentPhoto): ?>
                    <div class="mb-3 d-flex align-items-center gap-3">
                        <img src="<?= BASE_URL ?>uploads/<?= e($currentPhoto) ?>" alt="Current photo" class="admin-thumb-lg">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remove_photo" name="remove_photo" value="1"
                                   <?= !empty($form['remove_photo']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="remove_photo">Remove current photo</label>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><?= e($submitLabel) ?></button>
                    <a href="index.php" class="btn btn-outline-primary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    <?php
}
