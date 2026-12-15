<?php
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $age = $_POST['age'] ?? '';

    if ($username === '' || $email === '') {
        $error = 'ユーザー名とメールは必須です。';
    } else {
        $conn = getDBConnection();
        try {
            $stmt = $conn->prepare("INSERT INTO users (username, email, age) VALUES (?, ?, ?)");
            $age_value = ($age === '') ? null : (int)$age;
            $stmt->bind_param("ssi", $username, $email, $age_value);
            $stmt->execute();
            $stmt->close();
            $conn->close();
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $error = 'そのユーザー名かメールは、すでに使われています。';
            $conn->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>新規ユーザー登録</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>新規ユーザー登録</h1>

    <?php if ($error !== ''): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="create.php">
        <p>ユーザー名：<input type="text" name="username"></p>
        <p>メール：<input type="text" name="email"></p>
        <p>年齢：<input type="text" name="age"></p>
        <p><button type="submit">登録</button></p>
    </form>

    <p><a href="index.php">一覧に戻る</a></p>
</body>
</html>
