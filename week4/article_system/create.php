<?php
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $author = trim($_POST['author'] ?? '');

    if ($title === '' || $content === '' || $author === '') {
        $error = 'タイトル・本文・書いた人は、すべて入力してください。';
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare('INSERT INTO posts (title, content, author) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $title, $content, $author);
        $stmt->execute();
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>記事を書く</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>記事を書く</h1>
    <?php if ($error !== ''): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form action="create.php" method="post">
        <p>タイトル:<br><input type="text" name="title" maxlength="200"></p>
        <p>本文:<br><textarea name="content" rows="8" cols="50"></textarea></p>
        <p>書いた人:<br><input type="text" name="author" maxlength="50"></p>
        <p><button type="submit">投稿する</button></p>
    </form>
    <p><a href="index.php">一覧にもどる</a></p>
</body>
</html>
