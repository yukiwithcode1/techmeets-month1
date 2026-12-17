<?php
require_once 'db.php';

$conn = getDBConnection();

// ① 注文票(URL)から番号を受け取る
$id = (int)($_GET['id'] ?? 0);

// ② 倉庫(DB)から、その番号の記事を1件取り出す
$stmt = $conn->prepare('SELECT id, title, content, author, created_at FROM posts WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

// ③ 記事が無ければ、一覧に戻す
if (!$post) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($post['title']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1><?= htmlspecialchars($post['title']) ?></h1>
    <p>書いた人：<?= htmlspecialchars($post['author']) ?></p>
    <p>投稿日：<?= htmlspecialchars($post['created_at']) ?></p>
    <div><?= nl2br(htmlspecialchars($post['content'])) ?></div>
    <p>
        <a href="edit.php?id=<?= htmlspecialchars($post['id']) ?>">編集</a> |
        <a href="index.php">一覧にもどる</a>
    </p>
</body>
</html>
