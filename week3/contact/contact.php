<?php
// =============================================
// お問い合わせフォーム（contact.php）
// ・データベースやメール送信はしません
// ・入力 → チェック → 確認画面 の流れだけを作ります
// =============================================

// ---------------------------------------------
// 1. 画面に文字を出すための「安全化」関数
// ---------------------------------------------
// htmlspecialchars は、< > " ' & などの記号を
// 「ただの文字」に変換してくれる関数です。
// これをしないと、悪意のある人が <script> などを入力したときに
// ブラウザがそれをプログラムとして動かしてしまいます（XSS という攻撃）。
// 毎回長く書くのは大変なので、短い名前 h() の関数にまとめます。
function h($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// ---------------------------------------------
// 2. 使う変数を最初に用意しておく
// ---------------------------------------------
// 入力された値を入れる箱（最初は空っぽ）
$name    = '';
$email   = '';
$subject = '';
$message = '';

// エラーメッセージを入れる箱（配列）
// 例：$errors['name'] = '名前を入力してください。';
$errors = [];

// 送信が成功したかどうか（最初は「まだ」なので false）
$isSuccess = false;

// ---------------------------------------------
// 3. フォームが POST で送信されたときだけ処理する
// ---------------------------------------------
// 最初にページを開いたときは GET なので、ここは実行されません。
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // --- 3-1. 送られてきた値を受け取る ---
    // ?? '' は「値がなかったら空文字にする」という意味です。
    // trim() は前後の空白を取り除く関数です（スペースだけの入力を防ぐため）。
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // --- 3-2. 名前のチェック（必須） ---
    if ($name === '') {
        $errors['name'] = '名前を入力してください。';
    }

    // --- 3-3. メールアドレスのチェック（必須 ＋ 形式） ---
    if ($email === '') {
        $errors['email'] = 'メールアドレスを入力してください。';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // filter_var と FILTER_VALIDATE_EMAIL を使うと、
        // 「〇〇@〇〇.〇〇」のような正しい形かどうかを調べられます。
        $errors['email'] = 'メールアドレスの形式が正しくありません。';
    }

    // --- 3-4. 件名のチェック（必須） ---
    if ($subject === '') {
        $errors['subject'] = '件名を入力してください。';
    }

    // --- 3-5. メッセージのチェック（必須） ---
    if ($message === '') {
        $errors['message'] = 'メッセージを入力してください。';
    }

    // --- 3-6. エラーが1つもなければ「成功」 ---
    // count() は配列の中身の数を数える関数です。0 ならエラーなし。
    if (count($errors) === 0) {
        $isSuccess = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせ</title>
    <style>
        /* ページ全体の見た目 */
        body {
            font-family: sans-serif;
            max-width: 600px;
            margin: 40px auto;
            padding: 0 16px;
            color: #333;
        }
        /* 1つの入力項目のまとまり */
        .form-item {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 6px;
        }
        input, textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            font-size: 16px;
        }
        textarea {
            height: 150px;
        }
        /* エラーメッセージは赤色で表示 */
        .error {
            color: #d00;
            font-size: 14px;
            margin-top: 4px;
        }
        button {
            padding: 10px 24px;
            font-size: 16px;
            cursor: pointer;
        }
        /* 確認画面の表 */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
            vertical-align: top;
        }
        th {
            width: 30%;
            background: #f5f5f5;
        }
    </style>
</head>
<body>

<?php if ($isSuccess): ?>
    <!-- =========================================
         送信成功：確認画面
         ========================================= -->
    <h1>送信内容の確認</h1>
    <p>以下の内容で受け付けました。</p>

    <table>
        <tr>
            <th>名前</th>
            <!-- 画面に出すときは必ず h()（htmlspecialchars）を通す -->
            <td><?php echo h($name); ?></td>
        </tr>
        <tr>
            <th>メールアドレス</th>
            <td><?php echo h($email); ?></td>
        </tr>
        <tr>
            <th>件名</th>
            <td><?php echo h($subject); ?></td>
        </tr>
        <tr>
            <th>メッセージ</th>
            <!-- nl2br() は改行を <br> に変えて、改行どおりに表示する関数。
                 先に h() で安全化してから nl2br() をかけるのがポイント -->
            <td><?php echo nl2br(h($message)); ?></td>
        </tr>
    </table>

    <!-- 入力画面に戻るリンク（同じファイルを開き直すだけ） -->
    <a href="contact.php">入力画面に戻る</a>

<?php else: ?>
    <!-- =========================================
         入力画面（最初に開いたとき ＋ エラーがあったとき）
         ========================================= -->
    <h1>お問い合わせ</h1>

    <!-- method="post"：POST で送信する
         action="contact.php"：送信先はこのファイル自身
         novalidate：ブラウザの自動チェックを止めて、PHP のチェックを確認しやすくする -->
    <form method="post" action="contact.php" novalidate>

        <!-- 名前 -->
        <div class="form-item">
            <label for="name">名前</label>
            <!-- value に前回の入力を入れておくと、エラー時に入力が消えない -->
            <input type="text" id="name" name="name" value="<?php echo h($name); ?>">
            <?php if (isset($errors['name'])): ?>
                <p class="error"><?php echo h($errors['name']); ?></p>
            <?php endif; ?>
        </div>

        <!-- メールアドレス -->
        <div class="form-item">
            <label for="email">メールアドレス</label>
            <input type="email" id="email" name="email" value="<?php echo h($email); ?>">
            <?php if (isset($errors['email'])): ?>
                <p class="error"><?php echo h($errors['email']); ?></p>
            <?php endif; ?>
        </div>

        <!-- 件名 -->
        <div class="form-item">
            <label for="subject">件名</label>
            <input type="text" id="subject" name="subject" value="<?php echo h($subject); ?>">
            <?php if (isset($errors['subject'])): ?>
                <p class="error"><?php echo h($errors['subject']); ?></p>
            <?php endif; ?>
        </div>

        <!-- メッセージ -->
        <div class="form-item">
            <label for="message">メッセージ</label>
            <!-- textarea は value ではなく、タグの間に値を書く -->
            <textarea id="message" name="message"><?php echo h($message); ?></textarea>
            <?php if (isset($errors['message'])): ?>
                <p class="error"><?php echo h($errors['message']); ?></p>
            <?php endif; ?>
        </div>

        <button type="submit">送信する</button>
    </form>

<?php endif; ?>

</body>
</html>
