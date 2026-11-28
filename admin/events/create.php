<?php
/*
 * Admin: add an event (FR12).
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/_form.php';

$errors = [];
$form = ['title' => '', 'event_date' => '', 'location' => '', 'description' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $errors['form'] = 'Your session has expired. Please try again.';
    } else {
        $eventDate = event_read_input($form, $errors);

        if (!$errors) {
            $stmt = $pdo->prepare(
                'INSERT INTO events (admin_id, title, description, location, event_date) VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $currentAdmin['id'],
                $form['title'],
                $form['description'] !== '' ? $form['description'] : null,
                $form['location'] !== '' ? $form['location'] : null,
                $eventDate,
            ]);

            set_flash('success', 'Event "' . $form['title'] . '" was added.');
            // Go to the tab where the new event is listed.
            redirect(strtotime($eventDate) < time() ? 'index.php?show=past' : 'index.php');
        }
    }
}

$pageTitle = 'Add Event';
include __DIR__ . '/../includes/admin-header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Events</a></li>
        <li class="breadcrumb-item active" aria-current="page">Add</li>
    </ol>
</nav>
<h1 class="h3 mb-4">Add Event</h1>

<?php event_render_form($form, $errors, 'Save Event'); ?>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
