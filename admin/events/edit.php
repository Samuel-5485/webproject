<?php
/*
 * Admin: edit an event (FR12). events/edit.php?id=3
 */
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/_form.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM events WHERE id = ?');
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    set_flash('warning', 'That event does not exist (it may have been deleted).');
    redirect('index.php');
}

$errors = [];
$form = [
    'title'       => $event['title'],
    'event_date'  => to_datetime_local($event['event_date']),
    'location'    => $event['location'] ?? '',
    'description' => $event['description'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        $errors['form'] = 'Your session has expired. Please try again.';
    } else {
        $eventDate = event_read_input($form, $errors);

        if (!$errors) {
            $stmt = $pdo->prepare(
                'UPDATE events SET title = ?, description = ?, location = ?, event_date = ? WHERE id = ?'
            );
            $stmt->execute([
                $form['title'],
                $form['description'] !== '' ? $form['description'] : null,
                $form['location'] !== '' ? $form['location'] : null,
                $eventDate,
                $event['id'],
            ]);

            set_flash('success', 'Event "' . $form['title'] . '" was updated.');
            redirect(strtotime($eventDate) < time() ? 'index.php?show=past' : 'index.php');
        }
    }
}

$pageTitle = 'Edit Event';
include __DIR__ . '/../includes/admin-header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Events</a></li>
        <li class="breadcrumb-item active" aria-current="page">Edit</li>
    </ol>
</nav>
<h1 class="h3 mb-4">Edit Event</h1>

<?php event_render_form($form, $errors, 'Save Changes'); ?>

<?php include __DIR__ . '/../includes/admin-footer.php'; ?>
