<?php
/*
 * Database connection (PDO).
 * Include this file on any page that needs the database:
 *     require_once 'includes/db.php';
 * After that, use the $pdo variable with prepared statements, e.g.
 *     $stmt = $pdo->prepare('SELECT * FROM news WHERE id = ?');
 *     $stmt->execute([$id]);
 */
require_once __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       // throw errors instead of failing silently
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // rows come back as ['column' => value]
        ]
    );
} catch (PDOException $e) {
    // Do not show the real error to visitors (it can reveal server details).
    die('Database connection failed.');
}
