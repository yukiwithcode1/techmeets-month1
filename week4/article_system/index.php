<?php
require_once 'db.php';

$conn = getDBConnection();
$result = $conn->query('SELECT id, title, author, created_at FROM posts ORDER BY created_at DESC');
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>記事一覧</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>記事一覧</h1>
    <p><a href="create.php">新しい記事を書く</a></p>
    <table>
        <tr>
            <th>ID</th>
            <th>タイトル</th>
            <th>書いた人</th>
            <th>投稿日</th>
            <th>操作</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><a href="show.php?id=<?= htmlspecialchars($row['id']) ?>"><?= htmlspecialchars($row['title']) ?></a></td>
            <td><?= htmlspecialchars($row['author']) ?></td>
            <td><?= htmlspecialchars($row['created_at']) ?></td>
            <td>
                <a href="edit.php?id=<?= htmlspecialchars($row['id']) ?>">編集</a>
                <a href="delete.php?id=<?= htmlspecialchars($row['id']) ?>" onclick="return confirm('本当に削除しますか？')">削除</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
