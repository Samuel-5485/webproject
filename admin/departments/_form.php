<?php
/*
 * Shared by departments/create.php and departments/edit.php:
 *   - make_slug():        "Computer Science" -> "computer-science"
 *   - dept_read_input():  reads and validates the submitted form
 *   - dept_render_form(): prints the form
 * The "_" in the file name means "not a page": it is only included.
 */
if (!defined('DB_NAME')) {
    exit;   // opened directly in the browser: do nothing
}

const DEPT_NAME_MAX = 150;   // name and slug are VARCHAR(150)
const DEPT_HEAD_MAX = 100;   // head_name is VARCHAR(100)

/**
 * Turn a name into a URL-friendly slug: lowercase letters, digits and
 * single hyphens only. "Electrical & Computer Eng." -> "electrical-computer-eng"
 */
function make_slug($text) {
    $slug = strtolower(trim($text));
    $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);
    return trim($slug, '-');
}

/**
 * Read the POSTed fields into $form and add any problems to $errors.
 * $ignoreId: on the edit page, the department's own id (its own slug is not a duplicate).
 */
function dept_read_input(PDO $pdo, array &$form, array &$errors, $ignoreId = 0) {
    foreach (['name', 'slug', 'head_name', 'description'] as $field) {
        $value = $_POST[$field] ?? '';
        $form[$field] = is_string($value) ? trim($value) : '';
    }
    $form['remove_image'] = !empty($_POST['remove_image']);

    if ($form['name'] === '') {
        $errors['name'] = 'Please enter the department name.';
    } elseif (mb_strlen($form['name']) > DEPT_NAME_MAX) {
        $errors['name'] = 'The name must be at most ' . DEPT_NAME_MAX . ' characters.';
    }

    // Empty slug: make one from the name.
    if ($form['slug'] === '') {
        $form['slug'] = make_slug($form['name']);
    } else {
        $form['slug'] = strtolower($form['slug']);
    }

    if (!isset($errors['name'])) {
        if ($form['slug'] === '' || !preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $form['slug'])) {
            $errors['slug'] = 'Use only lowercase letters, numbers and hyphens (e.g. computer-science).';
        } elseif (strlen($form['slug']) > DEPT_NAME_MAX) {
            $errors['slug'] = 'The URL name must be at most ' . DEPT_NAME_MAX . ' characters.';
        } else {
            // The slug must be unique (it is used in the page address).
            $stmt = $pdo->prepare('SELECT COUNT(*) FROM departments WHERE slug = ? AND id <> ?');
            $stmt->execute([$form['slug'], (int)$ignoreId]);
            if ($stmt->fetchColumn() > 0) {
                $errors['slug'] = 'Another department already uses this URL name. Please choose a different one.';
            }
        }
    }

    if (mb_strlen($form['head_name']) > DEPT_HEAD_MAX) {
        $errors['head_name'] = 'The name must be at most ' . DEPT_HEAD_MAX . ' characters.';
    }

    if (strlen($form['description']) > 65000) {          // TEXT column limit (bytes)
        $errors['description'] = 'The description is too long.';
    }
}

/**
 * Print the form.
 *   $form         current values
 *   $errors       validation errors (field => message)
 *   $currentImage file name of the existing image (edit page), or null
 *   $submitLabel  text on the save button
 */
function dept_render_form(array $form, array $errors, $currentImage, $submitLabel) {
    $cls = function ($field) use ($errors) {
        return 'form-control' . (isset($errors[$field]) ? ' is-invalid' : '');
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
                        <label for="name" class="form-label">Department name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="<?= $cls('name') ?>"
                               value="<?= e($form['name']) ?>" maxlength="<?= DEPT_NAME_MAX ?>" required>
                        <div class="invalid-feedback"><?= e($errors['name'] ?? 'Please enter the department name.') ?></div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="slug" class="form-label">URL name</label>
                        <input type="text" id="slug" name="slug" class="<?= $cls('slug') ?>"
                               value="<?= e($form['slug']) ?>" maxlength="<?= DEPT_NAME_MAX ?>"
                               pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="e.g. computer-science">
                        <div class="form-text">Used in the address: department.php?slug=<strong>url-name</strong>. Leave empty to create it from the name.</div>
                        <div class="invalid-feedback"><?= e($errors['slug'] ?? 'Use only lowercase letters, numbers and hyphens.') ?></div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="head_name" class="form-label">Head of department</label>
                        <input type="text" id="head_name" name="head_name" class="<?= $cls('head_name') ?>"
                               value="<?= e($form['head_name']) ?>" maxlength="<?= DEPT_HEAD_MAX ?>">
                        <div class="invalid-feedback"><?= e($errors['head_name'] ?? '') ?></div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="image" class="form-label"><?= $currentImage ? 'Replace image' : 'Image' ?> (optional)</label>
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                               class="<?= $cls('image') ?>">
                        <div class="form-text">JPG, PNG or WEBP, max 2 MB.</div>
                        <div class="invalid-feedback"><?= e($errors['image'] ?? '') ?></div>
                    </div>
                </div>

                <?php if ($currentImage): ?>
                    <div class="mb-3 d-flex align-items-center gap-3">
                        <img src="<?= BASE_URL ?>uploads/<?= e($currentImage) ?>" alt="Current image" class="admin-thumb-lg">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remove_image" name="remove_image" value="1"
                                   <?= !empty($form['remove_image']) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="remove_image">Remove current image</label>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="8" class="<?= $cls('description') ?>"><?= e($form['description']) ?></textarea>
                    <div class="form-text">Plain text. Line breaks are kept on the website.</div>
                    <div class="invalid-feedback"><?= e($errors['description'] ?? '') ?></div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><?= e($submitLabel) ?></button>
                    <a href="index.php" class="btn btn-outline-primary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    <?php
}
