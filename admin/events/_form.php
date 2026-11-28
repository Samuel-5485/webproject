<?php
/*
 * Shared by events/create.php and events/edit.php:
 *   - event_read_input(): reads and validates the submitted form
 *   - event_render_form(): prints the form
 */
if (!defined('DB_NAME')) {
    exit;   // opened directly in the browser: do nothing
}

const EVENT_TITLE_MAX = 200;
const EVENT_LOCATION_MAX = 150;

/**
 * Read the POSTed fields into $form and add any problems to $errors.
 * Returns the event date in MySQL format (or null when invalid).
 */
function event_read_input(array &$form, array &$errors) {
    foreach (['title', 'event_date', 'location', 'description'] as $field) {
        $value = $_POST[$field] ?? '';
        $form[$field] = is_string($value) ? trim($value) : '';
    }

    if ($form['title'] === '') {
        $errors['title'] = 'Please enter a title.';
    } elseif (mb_strlen($form['title']) > EVENT_TITLE_MAX) {
        $errors['title'] = 'The title must be at most ' . EVENT_TITLE_MAX . ' characters.';
    }

    $eventDate = parse_datetime_local($form['event_date']);
    if ($eventDate === null) {
        $errors['event_date'] = 'Please choose a valid date and time.';
    }

    if (mb_strlen($form['location']) > EVENT_LOCATION_MAX) {
        $errors['location'] = 'The location must be at most ' . EVENT_LOCATION_MAX . ' characters.';
    }

    if (strlen($form['description']) > 65000) {          // TEXT column limit (bytes)
        $errors['description'] = 'The description is too long.';
    }
    return $eventDate;
}

function event_render_form(array $form, array $errors, $submitLabel) {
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
            <form method="post" class="needs-validation" novalidate>
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title" class="<?= $cls('title') ?>"
                           value="<?= e($form['title']) ?>" maxlength="<?= EVENT_TITLE_MAX ?>" required>
                    <div class="invalid-feedback"><?= e($errors['title'] ?? 'Please enter a title.') ?></div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-5">
                        <label for="event_date" class="form-label">Date and time <span class="text-danger">*</span></label>
                        <input type="datetime-local" id="event_date" name="event_date" class="<?= $cls('event_date') ?>"
                               value="<?= e($form['event_date']) ?>" required>
                        <div class="invalid-feedback"><?= e($errors['event_date'] ?? 'Please choose a date and time.') ?></div>
                    </div>
                    <div class="col-12 col-md-7">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" id="location" name="location" class="<?= $cls('location') ?>"
                               value="<?= e($form['location']) ?>" maxlength="<?= EVENT_LOCATION_MAX ?>"
                               placeholder="e.g. Main Hall">
                        <div class="invalid-feedback"><?= e($errors['location'] ?? '') ?></div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" rows="6" class="<?= $cls('description') ?>"><?= e($form['description']) ?></textarea>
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
