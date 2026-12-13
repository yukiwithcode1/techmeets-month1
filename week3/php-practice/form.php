<?php
$name = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars($_POST["user_name"]);
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>フォームの練習</title>
</head>
<body>

<h1>お名前フォーム</h1>

<form action="form.php" method="post">
    <input type="text" name="user_name">
    <button type="submit">送信</button>
</form>

<?php if ($name !== "") { ?>
    <p>こんにちは、<?php echo $name; ?>さん</p>
<?php } ?>

</body>
</html>