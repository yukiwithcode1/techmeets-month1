<?php
// 【問題2の修正】h() 関数を作りました。
// 入力された文字の中の < > などを「ただの文字」に変えて、
// <b>こんにちは</b> のようなHTMLの命令が動かないようにします。
function h($str) {
    return htmlspecialchars($str, ENT_QUOTES, "UTF-8");
}

// 【問題3の修正】チェックの処理を、ページのいちばん上に移しました。
// 先にチェックしておくと、フォームの「中」にエラーを出したり、
// 入力した文字をフォームに残したりできるようになります。
$name    = "";
$comment = "";
$errors  = [];      // エラーをためておく「箱（配列）」
$posted  = false;   // 投稿が成功したかどうかの目印

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST["name"];
    $comment = $_POST["comment"];

    // 【問題1の修正】「=」は「入れる」、「===」は「同じか比べる」。
    // 元は $name = "" で、名前を空っぽで上書きしていました。
    // 比べたいので「===」に直しました。
    if ($name === "") {
        $errors["name"] = "名前を入力してください。";
    }

    // 【問題3の修正】コメントが空のときも、問題1と同じように
    // 投稿はせず、赤字のメッセージを出します。
    if ($comment === "") {
        $errors["comment"] = "コメントがありません。";
    }

    // エラーが1つもないときだけ「投稿成功」にします
    if (count($errors) === 0) {
        $posted = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<title>コメント投稿</title>
<style>
  /* 【問題1の修正】エラーメッセージを赤字にするための見た目 */
  .error {
    color: red;
  }
</style>
</head>
<body>

<h1>コメント投稿フォーム</h1>

<form method="POST">
  <label>名前:</label>
  <!-- 【問題3の修正】value に入力した名前を入れて、エラーのあとも消えないようにしました -->
  <input type="text" name="name" value="<?php echo h($name); ?>"><br>
  <!-- 【問題1の修正】名前のエラーを、名前の入力欄のすぐ下に赤字で出します -->
  <?php if (isset($errors["name"])): ?>
    <p class="error"><?php echo $errors["name"]; ?></p>
  <?php endif; ?>

  <label>コメント:</label>
  <!-- 【問題3の修正】エラーのあとも、書いたコメントが消えないようにしました -->
  <textarea name="comment"><?php echo h($comment); ?></textarea><br>
  <!-- 【問題3の修正】コメントのエラーを、コメント欄のすぐ下に赤字で出します -->
  <?php if (isset($errors["comment"])): ?>
    <p class="error"><?php echo $errors["comment"]; ?></p>
  <?php endif; ?>

  <button type="submit">投稿する</button>
</form>

<?php
// 【問題3の修正】エラーがないときだけ、コメントを表示します（＝投稿される）
if ($posted) {
    // 【問題2の修正】画面に出す前に h() を通して、安全な文字に変えます
    echo "<p>" . h($name) . "さんのコメント:</p>";
    echo "<p>" . h($comment) . "</p>";
}
?>

</body>
</html>
