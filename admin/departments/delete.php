<?php
/*
 * Admin: delete a department (FR14).
 * Only accepts POST from the Delete button on departments/index.php (with CSRF token).
 * Staff in this department are NOT deleted: the database sets their
 * department_id to NULL (ON DELETE SET NULL in schema.sql).
 */
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_check()) {
    set_flash('danger', 'The department was not deleted. Please use the Delete button and try again.');
    redirect('index.php');
}

$id = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare('SELECT name, image FROM departments WHERE id = ?');
$stmt->execute([$id]);
$dept = $stmt->fetch();

if (!$dept) {
    set_flash('warning', 'That department was already deleted.');
    redirect('index.php');
}

$stmt = $pdo->prepare('DELETE FROM departments WHERE id = ?');
$stmt->execute([$id]);
delete_upload($dept['image']);   // remove the image file too

set_flash('success', 'Department "' . $dept['name'] . '" was deleted.');
redirect('index.php');
