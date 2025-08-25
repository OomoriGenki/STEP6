<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせフォーム - 送信完了画面</title>
</head>
<body>
    <h1>お問い合わせフォーム - 送信完了画面</h1>

    <?php
    // フォーム以外からアクセスされた場合、contact.phpにリダイレクトする
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST)) {
        header('Location: contact.php');
        exit;
    }

    // POSTメソッドで送信されたデータを受け取ること。
    $name = $_POST['name'] ?? '';
    $companyName = $_POST['companyName'] ?? '';
    $email = $_POST['email'] ?? '';
    $age = $_POST['age'] ?? '';
    $message = $_POST['message'] ?? '';

    // === ここからサーバー側での再バリデーション処理 ===
    $errors = [];
    if (empty($name)) {
        $errors[] = '名前は必須です。'; 
    }
    if (empty($companyName)) {
        $errors[] = '会社名は必須です。'; 
    }
    if (empty($email)) {
        $errors[] = 'メールアドレスは必須です。'; 
    }
    if (empty($age)) {
        $errors[] = '年齢は必須です。'; 
    }
    if (empty($message)) {
        $errors[] = 'お問い合わせ内容は必須です。'; 
    }

    // メールアドレスの形式チェック
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'メールアドレスの形式が正しくありません。';
    }

    // エラーがある場合はエラーメッセージを表示して終了
    if (!empty($errors)) {
        echo '<h1>送信エラー</h1>';
        echo '<ul>';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
        }
        echo '</ul>';
        echo '<button type="button" onclick="history.back()">戻る</button>';
        exit;
    }
    // === バリデーション処理ここまで ===

    //メール送信設定
    $admin_email = 'gengengenki4649@gmail.com '; //管理者のメールアドレス
    $from_email = '$email'; //フォームで入力されたメールアドレス
    $to = $admin_email; //送信先(管理者のメールアドレス)

    //メールの件名
    $subject = "お問い合わせフォームから: " . $name;

    //メールの本文
    $mail_body = "{$name}様\n\n";
    $mail_body .= "この度はお問い合わせいただき、誠にありがとうございます。\n";
    $mail_body .= "以下の内容でお問い合わせを承りました。\n\n";
    $mail_body .= "------------------------------\n";
    $mail_body .= "お名前: {$name}\n";
    $mail_body .= "会社名: {$companyName}\n";
    $mail_body .= "メールアドレス: {$email}\n";
    $mail_body .= "年齢: {$age}\n";
    $mail_body .= "お問い合わせ内容:\n{$message}\n";
    $mail_body .= "------------------------------\n";

    //メールヘッダーの設定
    $headers = "MIME-Version: 1.0\n";
    $headers .= "From: お問い合わせフォーム <" . $from_email . ">\n";
    $headers .= "Reply-To: " . $from_email . "\n";
    $headers .= "Content-Type: text/plain;charset=UTF-8\n";

    //日本語の文字コード設定
    mb_language('Japanese');
    mb_internal_encoding('UTF-8');

    //メール送信の実行
    if (mb_send_mail($to, $subject, $mail_body, $headers)) {
        echo '<p>お問い合わせが送信されました。ありがとうございます！</p>';
    } else {
        echo '<p>メールの送信に失敗しました。もう一度お試しください。</p>';
    }
    ?>

    <a href="contact.php">お問い合わせフォームに戻る</a>
</body>
</html>