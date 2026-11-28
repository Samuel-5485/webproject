<?php
/*
 * Change own password (FR16).
 */
require_once __DIR__ . '/includes/auth.php';

const MIN_PASSWORD_LENGTH = 8;

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Passwords are NOT trimmed: spaces are allowed and count.
    $current = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
    $new     = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
    $confirm = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';

    if (!csrf_check()) {
        $errors['form'] = 'Your session has expired. Please try again.';
    } else {
        // Load the stored hash to check the current password.
        $stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id = ?');
        $stmt->execute([$currentAdmin['id']]);
        $hash = $stmt->fetchColumn();

        if ($current === '' || !password_verify($current, $hash)) {
            $errors['current_password'] = 'Your current password is not correct.';
        }
        if (mb_strlen($new) < MIN_PASSWORD_LENGTH) {
            $errors['new_password'] = 'The new password must be at least ' . MIN_PASSWORD_LENGTH . ' characters.';
        } elseif (strlen($new) > 72) {
            // bcrypt only uses the first 72 bytes, so longer passwords give a false sense of security.
            $errors['new_password'] = 'The new password must be at most 72 characters.';
        } elseif ($new === $current) {
            $errors['new_password'] = 'The new password must be different from the current one.';
        }
        if ($confirm !== $new) {
            $errors['confirm_password'] = 'The two new passwords do not match.';
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?');
        $stmt->execute([password_hash($new, PASSWORD_DEFAULT), $currentAdmin['id']]);

        session_regenerate_id(true);
        set_flash('success', 'Your password has been changed.');
        redirect('dashboard.php');
    }
}

function pw_class($name, $errors) {
    return 'form-control' . (isset($errors[$name]) ? ' is-invalid' : '');
}

$pageTitle = 'Change Password';
include __DIR__ . '/includes/admin-header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <h1 class="h3 mb-4">Change Password</h1>

        <?php if (isset($errors['form'])): ?>
            <div class="alert alert-danger" role="alert"><?= e($errors['form']) ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body p-4">
                <form method="post" action="change-password.php" class="needs-validation" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current password</label>
                        <input type="password" id="current_password" name="current_password"
                               class="<?= pw_class('current_password', $errors) ?>" autocomplete="current-password" required>
                        <div class="invalid-feedback"><?= e($errors['current_password'] ?? 'Please enter your current password.') ?></div>
                    </div>

                    <div class="mb-3">
                        <label for="new_password" class="form-label">New password</label>
                        <input type="password" id="new_password" name="new_password"
                               class="<?= pw_class('new_password', $errors) ?>" autocomplete="new-password"
                               minlength="<?= MIN_PASSWORD_LENGTH ?>" maxlength="72" required aria-describedby="pwHelp">
                        <div id="pwHelp" class="form-text">At least <?= MIN_PASSWORD_LENGTH ?> characters.</div>
                        <div class="invalid-feedback"><?= e($errors['new_password'] ?? 'At least ' . MIN_PASSWORD_LENGTH . ' characters.') ?></div>
                    </div>

                    <div class="mb-4">
                        <label for="confirm_password" class="form-label">Confirm new password</label>
                        <input type="password" id="confirm_password" name="confirm_password"
                               class="<?= pw_class('confirm_password', $errors) ?>" autocomplete="new-password" required>
                        <div class="invalid-feedback"><?= e($errors['confirm_password'] ?? 'Please repeat the new password.') ?></div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Change Password</button>
                        <a href="dashboard.php" class="btn btn-outline-primary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
