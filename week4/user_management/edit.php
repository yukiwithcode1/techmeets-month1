<?php
require_once 'db.php';

$conn = getDBConnection();
$error = '';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $conn->prepare("SELECT id, username, email, age FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    $conn->close();
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $age = $_POST['age'] ?? '';

    if ($username === '' || $email === '') {
        $error = 'ユーザー名とメールは必須です。';
    } else {
        try {
            $stmt = $conn->prepare("UPDATE users SET username = ?, email = ?, age = ? WHERE id = ?");
            $age_value = ($age === '') ? null : (int)$age;
            $stmt->bind_param("ssii", $username, $email, $age_value, $id);
            $stmt->execute();
            $stmt->close();
            $conn->close();
            header('Location: index.php');
            exit;
        } catch (mysqli_sql_exception $e) {
            $error = 'そのユーザー名かメールは、すでに使われています。';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>ユーザー編集</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>ユーザー編集</h1>

    <?php if ($error !== ''): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="POST" action="edit.php">
        <input type="hidden" name="id" value="<?php echo (int)$user['id']; ?>">
        <p>ユーザー名：<input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>"></p>
        <p>メール：<input type="text" name="email" value="<?php echo htmlspecialchars($user['email']); ?>"></p>
        <p>年齢：<input type="text" name="age" value="<?php echo htmlspecialchars((string)$user['age']); ?>"></p>
        <p><button type="submit">更新</button></p>
    </form>

    <p><a href="index.php">一覧に戻る</a></p>
</body>
</html>
<?php $conn->close(); ?>
