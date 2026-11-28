<?php
/*
 * Contact page (FR7): contact details + a message form.
 * Messages are saved in the "messages" table and read in admin/messages.php.
 *
 * Flow (Post/Redirect/Get): after a successful send we redirect back to
 * this page, so pressing Refresh does not send the message twice.
 */
require_once 'includes/db.php';
require_once 'includes/functions.php';
start_session();   // needed for the CSRF token and the "sent" message

// Maximum lengths (same as the database columns; message is our own limit)
const MAX_NAME = 100;
const MAX_EMAIL = 100;
const MAX_SUBJECT = 150;
const MAX_MESSAGE = 5000;

$errors = [];
$form = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read and trim every field. Anything that is not plain text
    // (e.g. name[]=... sent by a bot) is treated as empty.
    foreach ($form as $field => $_) {
        $value = $_POST[$field] ?? '';
        $form[$field] = is_string($value) ? trim($value) : '';
    }

    // ---- Server-side validation (never trust the browser) ----
    if (!csrf_check()) {
        $errors['form'] = 'Your session has expired. Please send the form again.';
    }
    if ($form['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (mb_strlen($form['name']) > MAX_NAME) {
        $errors['name'] = 'Name must be at most ' . MAX_NAME . ' characters.';
    }
    if ($form['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($form['email']) > MAX_EMAIL) {
        $errors['email'] = 'Please enter a valid email address.';
    }
    if (mb_strlen($form['subject']) > MAX_SUBJECT) {
        $errors['subject'] = 'Subject must be at most ' . MAX_SUBJECT . ' characters.';
    }
    if ($form['message'] === '') {
        $errors['message'] = 'Please write a message.';
    } elseif (mb_strlen($form['message']) > MAX_MESSAGE) {
        $errors['message'] = 'Message must be at most ' . MAX_MESSAGE . ' characters.';
    }

    if (!$errors) {
        // Save exactly what was typed; it is escaped with e() when DISPLAYED.
        $stmt = $pdo->prepare('INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            $form['name'],
            $form['email'],
            $form['subject'] !== '' ? $form['subject'] : null,
            $form['message'],
        ]);

        $_SESSION['contact_sent'] = true;
        redirect('contact.php');
    }
}

// Show the success message once, then forget it.
$sent = !empty($_SESSION['contact_sent']);
unset($_SESSION['contact_sent']);

// Bootstrap classes for a field: red border when it has an error.
function field_class($name, $errors) {
    return 'form-control' . (isset($errors[$name]) ? ' is-invalid' : '');
}

$pageTitle = 'Contact';
include 'includes/header.php';
?>

<!-- ===== Page banner ===== -->
<section class="page-banner">
    <div class="container">
        <h1>Contact Us</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contact</li>
            </ol>
        </nav>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <!-- Contact details -->
            <div class="col-lg-5">
                <h2 class="section-title">Get in Touch</h2>
                <p class="mt-3 text-muted">
                    Have a question about the school, our departments or admissions?
                    Send us a message or contact us directly.
                </p>
                <ul class="list-unstyled contact-details">
                    <li><strong>Address</strong><br><?= e(SITE_ADDRESS) ?></li>
                    <li><strong>Phone</strong><br><?= e(SITE_PHONE) ?></li>
                    <li><strong>Email</strong><br><?= e(SITE_EMAIL) ?></li>
                </ul>
                <!-- TODO: optionally add a Google Maps embed of the real campus location here. -->
            </div>

            <!-- Message form -->
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-body p-4">
                        <h2 class="h4 mb-3">Send a Message</h2>

                        <?php if ($sent): ?>
                            <div class="alert alert-success" role="alert">
                                Thank you! Your message has been sent. We will get back to you soon.
                            </div>
                        <?php endif; ?>

                        <?php if (isset($errors['form'])): ?>
                            <div class="alert alert-danger" role="alert"><?= e($errors['form']) ?></div>
                        <?php elseif ($errors): ?>
                            <div class="alert alert-danger" role="alert">Please correct the errors below.</div>
                        <?php endif; ?>

                        <form method="post" action="contact.php" class="needs-validation" novalidate>
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name" class="<?= field_class('name', $errors) ?>"
                                       value="<?= e($form['name']) ?>" maxlength="<?= MAX_NAME ?>" required>
                                <div class="invalid-feedback"><?= e($errors['name'] ?? 'Please enter your name.') ?></div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email" class="<?= field_class('email', $errors) ?>"
                                       value="<?= e($form['email']) ?>" maxlength="<?= MAX_EMAIL ?>" required>
                                <div class="invalid-feedback"><?= e($errors['email'] ?? 'Please enter a valid email address.') ?></div>
                            </div>

                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" id="subject" name="subject" class="<?= field_class('subject', $errors) ?>"
                                       value="<?= e($form['subject']) ?>" maxlength="<?= MAX_SUBJECT ?>">
                                <div class="invalid-feedback"><?= e($errors['subject'] ?? '') ?></div>
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                <textarea id="message" name="message" rows="6" class="<?= field_class('message', $errors) ?>"
                                          maxlength="<?= MAX_MESSAGE ?>" required><?= e($form['message']) ?></textarea>
                                <div class="invalid-feedback"><?= e($errors['message'] ?? 'Please write a message.') ?></div>
                            </div>

                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
