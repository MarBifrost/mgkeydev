<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();

if (empty($_FILES['image'])) {
    http_response_code(400);
    echo json_encode(['error' => 'ფაილი არ  აიტვირთა']);
    exit;
}

$file = $_FILES['image'];
$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];

if (!isset($allowed[$file['type']]) || $file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['error' => 'არასწორი ფაილის ტიპი']);
    exit;
}

if ($file['size'] > 5 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode(['error' => 'ფაილი ძალიან დიდია (მაქს. 5MB)']);
    exit;
}

$ext = $allowed[$file['type']];
$name = uniqid('img_') . '.' . $ext;
$destDir = __DIR__ . '/../uploads/blog/';
if (!is_dir($destDir)) {
    mkdir($destDir, 0755, true);
}

if (!move_uploaded_file($file['tmp_name'], $destDir . $name)) {
    http_response_code(500);
    echo json_encode(['error' => 'შენახვა ჩავარდა']);
    exit;
}

header('Content-Type: application/json');
echo json_encode(['url' => '/uploads/blog/' . $name]);