<?php
/*
 * Shared by news/create.php and news/edit.php:
 *   - news_read_input(): reads and validates the submitted form
 *   - news_render_form(): prints the form
 * The "_" in the file name means "not a page": it is only included.
 */
if (!defined('DB_NAME')) {
    exit;   // opened directly in the browser: do nothing
}

const NEWS_TITLE_MAX = 200;

/**
 * Read the POSTed fields into $form and add any problems to $errors.
 * Returns the publish date in MySQL format (or null when invalid).
 */
function news_read_input(array &$form, array &$errors) {
    foreach (['title', 'body', 'published_at'] as $field) {
        $value = $_POST[$field] ?? '';
        $form[$field] = is_string($value) ? trim($value) : '';
    }
    $form['remove_image'] = !empty($_POST['remove_image']);

    if ($form['title'] === '') {
        $errors['title'] = 'Please enter a title.';
    } elseif (mb_strlen($form['title']) > NEWS_TITLE_MAX) {
        $errors['title'] = 'The title must be at most ' . NEWS_TITLE_MAX . ' characters.';
    }

    if ($form['body'] === '') {
        $errors['body'] = 'Please write the article text.';
    } elseif (strlen($form['body']) > 65000) {          // TEXT column limit (bytes)
        $errors['body'] = 'The article text is too long.';
    }

    $publishedAt = parse_datetime_local($form['published_at']);
    if ($publishedAt === null) {
        $errors['published_at'] = 'Please choose a valid date and time.';
    }
    return $publishedAt;
}

/**
 * Print the form.
 *   $form         current values
 *   $errors       validation errors (field => message)
 *   $currentImage file name of the existing image (edit page), or null
 *   $submitLabel  text on the save button
 */
function news_render_form(array $form, array $errors, $currentImage, $submitLabel) {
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

                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" class="<?= $cls('title') ?>"
                           value="<?= e($form['title']) ?>" maxlength="<?= NEWS_TITLE_MAX ?>" required>
                    <div class="invalid-feedback"><?= e($errors['title'] ?? 'Please enter a title.') ?></div>
                </div>

                <div class="mb-3">
                    <label for="body" class="form-label">Article text <span class="text-danger">*</span></label>
                    <textarea id="body" name="body" rows="10" class="<?= $cls('body') ?>" required><?= e($form['body']) ?></textarea>
                    <div class="form-text">Plain text. Line breaks are kept on the website.</div>
                    <div class="invalid-feedback"><?= e($errors['body'] ?? 'Please write the article text.') ?></div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-5">
                        <label for="published_at" class="form-label">Publish date <span class="text-danger">*</span></label>
                        <input type="datetime-local" id="published_at" name="published_at" class="<?= $cls('published_at') ?>"
                               value="<?= e($form['published_at']) ?>" required>
                        <div class="form-text">A future date keeps the article hidden until then.</div>
                        <div class="invalid-feedback"><?= e($errors['published_at'] ?? 'Please choose a date and time.') ?></div>
                    </div>

                    <div class="col-12 col-md-7">
                        <label for="image" class="form-label"><?= $currentImage ? 'Replace image' : 'Image' ?> (optional)</label>
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                               class="form-control<?= isset($errors['image']) ? ' is-invalid' : '' ?>">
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

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary"><?= e($submitLabel) ?></button>
                    <a href="index.php" class="btn btn-outline-primary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    <?php
}
