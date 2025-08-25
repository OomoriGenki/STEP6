<?php
// PHPのスーパーグローバル変数は大文字のPOSTを使用
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
    header('Location: contact.php'); // 適切なフォームのファイル名にリダイレクト
    exit;
}

// フォームから送られてきた情報を取得し、変数名を修正
$name = $_POST['name'] ?? '';
$companyName = $_POST['companyName'] ?? '';
$email = $_POST['email'] ?? '';
$age = $_POST['age'] ?? '';
$message = $_POST['message'] ?? '';

$errors = [];

// 各入力に対するバリデーション
if (!empty($name) && !preg_match('/^[ぁ-んァ-ヶ一-龠A-Za-z\s]+$/u', $name)) {
    $errors[] = '名前はひらがな、カタカナ、漢字、英字のみ使用できます。';
}

if (!empty($companyName) && !preg_match('/^[ぁ-んァ-ヶ一-龠A-Za-z\s]*$/u', $companyName)) {
     $errors[] = '会社名はひらがな、カタカナ、漢字、英字のみ使用できます。';
}

if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'メールアドレスの形式が正しくありません。';
}

if (!empty($age) && !filter_var($age, FILTER_VALIDATE_INT, array("options" => array("min_range"=>0, "max_range"=>150)))) {
    $errors[] = '年齢は0から150の間で入力してください。';
}

// エラーがある場合はエラーメッセージと戻るボタンを表示
if (!empty($errors)) {
    echo '<div class="error-messages">';
    echo '<h3>入力エラー</h3>';
    echo '<ul>';
    foreach ($errors as $error) {
        echo '<li>' . htmlspecialchars($error) . '</li>';
    }
    echo '</ul>';
    echo '<div class="button-group"><button type="button" onclick="history.back()">入力フォームに戻る</button></div>';
    echo '</div>';
    exit; // エラー表示後に処理を終了
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせフォーム - 確認画面</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table {
            border-collapse: collapse;
        }
        td, th {
            border: 3px solid black;
            padding: 8px;
        }
        .button-group {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <header>
        <h2>お問い合わせフォーム - 確認画面</h2>
    </header>

    <aside class="sidebar">
        <ul>
            <li><a href="https://thenewgate.co.jp/">トップページ</a></li>
            <li><a href="https://thenewgate.co.jp/about/">人気投稿</a></li>
            <li><a href="https://thenewgate.co.jp/message/">エンジニアおすすめ商品</a></li>
            <li><a href="https://thenewgate.co.jp/service/">エンジニアおすすめ記事</a></li>
            <li><a href="https://thenewgate.co.jp/works/">投稿ページ</a></li>
        </ul>
    </aside>

    <div class="container">
        <table>
            <tr>
                <td>名前</td>
                <td><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <td>会社名</td>
                <td><?php echo htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <td>メールアドレス</td>
                <td><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <td>年齢</td>
                <td><?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>
            <tr>
                <td>お問い合わせ内容</td>
                <td><?php echo nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8')); ?></td>
            </tr>
        </table>

        <div class="button-group">
            <form action="send.php" method="post" style="display:inline;">
                <input type="hidden" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="companyName" value="<?php echo htmlspecialchars($companyName, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="age" value="<?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="message" value="<?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="submit" value="送信">
            </form>
            <button type="button" onclick="history.back()">戻る</button>
        </div>
    </div>
</body>
</html>