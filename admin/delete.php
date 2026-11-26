<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin();

$id = $_GET['id'] ?? null;
if ($id) {
    $stmt = getDB()->prepare('DELETE FROM blog_posts WHERE id = ?');
    $stmt->execute([$id]);
}
header('Location: dashboard.php');
exit;
