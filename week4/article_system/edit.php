<?php
require_once 'db.php';

$conn = getDBConnection();
$error = '';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $conn->prepare('SELECT id, title, content, author FROM posts WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();

if (!$post) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $author = trim($_POST['author'] ?? '');

    if ($title === '' || $content === '' || $author === '') {
        $error = 'タイトル・本文・書いた人は、すべて入力してください。';
    } else {
        $stmt = $conn->prepare('UPDATE posts SET title = ?, content = ?, author = ? WHERE id = ?');
        $stmt->bind_param('sssi', $title, $content, $author, $id);
        $stmt->execute();
        header('Location: index.php');
        exit;
    }
    $post['title'] = $title;
    $post['content'] = $content;
    $post['author'] = $author;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>記事を編集</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>記事を編集</h1>
    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form action="edit.php" method="post">
        <input type="hidden" name="id" value="<?= htmlspecialchars($post['id']) ?>">
        <p>タイトル:<br><input type="text" name="title" maxlength="200" value="<?= htmlspecialchars($post['title']) ?>"></p>
        <p>本文:<br><textarea name="content" rows="8" cols="50"><?= htmlspecialchars($post['content']) ?></textarea></p>
        <p>書いた人:<br><input type="text" name="author" maxlength="50" value="<?= htmlspecialchars($post['author']) ?>"></p>
        <p><button type="submit">更新する</button></p>
    </form>
    <p><a href="index.php">一覧にもどる</a></p>
</body>
</html>
