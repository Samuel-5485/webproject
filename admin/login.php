<?php
/*
 * Admin login (FR9). See docs/PROJECT.md 3.4 (Login use case).
 */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

start_session();
header('Cache-Control: no-store');

// Already logged in? Go straight to the dashboard.
if (!empty($_SESSION['admin_id'])) {
    redirect('dashboard.php');
}

$error = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
    $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

    if (!csrf_check()) {
        $error = 'Your session has expired. Please try again.';
    } elseif ($username === '' || $password === '') {
        $error = 'Please enter your username and password.';
    } else {
        // Prepared statement: input like ' OR 1=1 -- is treated as plain text (TC11).
        $stmt = $pdo->prepare('SELECT id, full_name, password_hash FROM admins WHERE username = ?');
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            // If PHP now uses a stronger hashing method, update the stored hash.
            if (password_needs_rehash($admin['password_hash'], PASSWORD_DEFAULT)) {
                $stmt = $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?');
                $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $admin['id']]);
            }

            // New session id after login, so an old (possibly stolen) id is useless.
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['full_name'];
            $_SESSION['last_activity'] = time();
            redirect('dashboard.php');
        }

        // Same message for wrong username and wrong password, so attackers
        // cannot find out which usernames exist. The short pause slows down
        // password-guessing scripts.
        sleep(1);
        $error = 'Invalid username or password.';
    }
}

$pageTitle = 'Login';
include __DIR__ . '/includes/admin-header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5 col-xl-4">
        <div class="card mt-4 mt-md-5">
            <div class="card-body p-4 p-md-5">
                <h1 class="h3 text-center mb-1">Admin Login</h1>
                <p class="text-center text-muted small mb-4"><?= e(SITE_NAME) ?></p>

                <?php if (isset($_GET['logged_out'])): ?>
                    <div class="alert alert-success" role="alert">You have been logged out.</div>
                <?php elseif (isset($_GET['expired'])): ?>
                    <div class="alert alert-warning" role="alert">Your session expired. Please log in again.</div>
                <?php endif; ?>

                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="post" action="login.php" class="needs-validation" novalidate>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" id="username" name="username" class="form-control"
                               value="<?= e($username) ?>" maxlength="50" autocomplete="username" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                               autocomplete="current-password" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Log In</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/admin-footer.php'; ?>
