<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if (password_verify($password, ADMIN_PASSWORD_HASH)) {
        $_SESSION['is_admin'] = true;
        header('Location: dashboard.php');
        exit;
    }
    $error = 'პაროლი არასწორია';
}
?>
<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin შესვლა</title>
    <style>
        body { background:#070b12; color:#e2e8f0; font-family:sans-serif; display:flex; align-items:center; justify-content:center; min-height:100vh; margin:0; }
        form { background:#0f172a; padding:2rem; border-radius:1rem; border:1px solid #1e293b; width:320px; }
        input { width:100%; padding:.75rem; margin-top:.5rem; margin-bottom:1rem; border-radius:.5rem; border:1px solid #334155; background:#1e293b; color:#fff; box-sizing:border-box; }
        button { width:100%; padding:.75rem; border-radius:.5rem; border:none; background:#06b6d4; color:#0f172a; font-weight:bold; cursor:pointer; }
        .error { color:#f87171; margin-bottom:1rem; font-size:.875rem; }
    </style>
</head>
<body>
    <form method="post">
        <h2>Admin შესვლა</h2>
        <?php if ($error): ?><div class="error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <label>პაროლი</label>
        <input type="password" name="password" required autofocus>
        <button type="submit">შესვლა</button>
    </form>
</body>
</html>
