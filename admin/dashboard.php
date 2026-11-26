<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireLogin();

$posts = getDB()->query('SELECT id, title, slug, published, created_at FROM blog_posts ORDER BY created_at DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Blog Admin</title>
    <style>
        body { background:#070b12; color:#e2e8f0; font-family:sans-serif; max-width:900px; margin:0 auto; padding:2rem 1rem; }
        h2 { display:flex; justify-content:space-between; align-items:center; }
        a.btn { background:#06b6d4; color:#0f172a; padding:.5rem 1rem; border-radius:.5rem; text-decoration:none; font-weight:bold; font-size:.875rem; }
        table { width:100%; border-collapse:collapse; margin-top:1.5rem; }
        th, td { text-align:left; padding:.75rem; border-bottom:1px solid #1e293b; font-size:.875rem; }
        .status { padding:.2rem .6rem; border-radius:999px; font-size:.75rem; }
        .status.published { background:#064e3b; color:#6ee7b7; }
        .status.draft { background:#451a03; color:#fdba74; }
        .actions a { color:#06b6d4; margin-right:1rem; text-decoration:none; font-size:.8rem; }
        .actions a.delete { color:#f87171; }
        .top { display:flex; justify-content:space-between; align-items:center; }
    </style>
</head>
<body>
    <div class="top">
        <h2>სტატიები</h2>
        <div>
            <a class="btn" href="edit.php">+ ახალი სტატია</a>
            <a href="logout.php" style="color:#64748b; margin-left:1rem; font-size:.8rem;">გასვლა</a>
        </div>
    </div>

    <table>
        <tr><th>სათაური</th><th>სტატუსი</th><th>თარიღი</th><th></th></tr>
        <?php foreach ($posts as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['title']) ?></td>
            <td><span class="status <?= $p['published'] ? 'published' : 'draft' ?>"><?= $p['published'] ? 'გამოქვეყნებული' : 'დრაფტი' ?></span></td>
            <td><?= htmlspecialchars($p['created_at']) ?></td>
            <td class="actions">
                <a href="edit.php?id=<?= $p['id'] ?>">რედაქტირება</a>
                <a href="delete.php?id=<?= $p['id'] ?>" class="delete" onclick="return confirm('დარწმუნებული ხართ?')">წაშლა</a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$posts): ?>
        <tr><td colspan="4">სტატიები ჯერ არ არის.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
