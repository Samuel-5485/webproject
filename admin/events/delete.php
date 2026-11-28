<?php
/*
 * Admin: delete an event (FR12). POST only, with CSRF token.
 */
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check()) {
    set_flash('danger', 'The event was not deleted. Please use the Delete button and try again.');
    redirect('index.php');
}

$id = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT title, event_date FROM events WHERE id = ?');
$stmt->execute([$id]);
$event = $stmt->fetch();

if (!$event) {
    set_flash('warning', 'That event was already deleted.');
    redirect('index.php');
}

$stmt = $pdo->prepare('DELETE FROM events WHERE id = ?');
$stmt->execute([$id]);

set_flash('success', 'Event "' . $event['title'] . '" was deleted.');
// Return to the tab the event was on.
redirect(strtotime($event['event_date']) < time() ? 'index.php?show=past' : 'index.php');
