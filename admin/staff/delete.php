<?php
/*
 * Admin: delete a staff member (FR13).
 * Only accepts POST from the Delete button on staff/index.php (with CSRF token),
 * so a link or image on another site cannot delete anything.
 */
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check()) {
    set_flash('danger', 'The staff member was not deleted. Please use the Delete button and try again.');
    redirect('index.php');
}

$id = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT full_name, photo FROM staff WHERE id = ?');
$stmt->execute([$id]);
$person = $stmt->fetch();

if (!$person) {
    set_flash('warning', 'That staff member was already deleted.');
    redirect('index.php');
}

$stmt = $pdo->prepare('DELETE FROM staff WHERE id = ?');
$stmt->execute([$id]);
delete_upload($person['photo']);   // remove the photo file too

set_flash('success', 'Staff member "' . $person['full_name'] . '" was deleted.');
redirect('index.php');
