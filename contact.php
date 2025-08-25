<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>お問い合わせフォーム</title>
    <style>
        table{ border-collapse: collapse; }
        td, th { border: 3px solid black; }
        .error { color: red; }
    </style>
</head>
<body>
    <header>
        <h2>お問い合わせフォーム</h2>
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
        <form action="confirm.php" method="post" onsubmit="return validateForm()">
            <table>
                <tr>
                    <td>名前</td>
                    <td>
                        <input type="text" id="name" name="name" size="40">
                        <span id="nameError" class="error"></span>
                    </td>
                </tr>
                <tr>
                    <td>会社名</td>
                    <td>
                        <input type="text" id="companyName" name="companyName" size="40">
                        <span id="companyNameError" class="error"></span>
                    </td>
                </tr>
                <tr>
                    <td>メールアドレス</td>
                    <td>
                        <input type="email" id="email" name="email" size="40">
                        <span id="emailError" class="error"></span>
                    </td>
                </tr>
                <tr>
                    <td>年齢</td>
                    <td>
                        <input type="number" id="age" name="age" size="40">
                        <span id="ageError" class="error"></span>
                    </td>
                </tr>
                <tr>
                    <td>お問い合わせ内容</td>
                    <td>
                        <textarea id="message" name="message"></textarea>
                        <span id="messageError" class="error"></span>
                    </td>
                </tr>
            </table>
            <input type="submit" value="送信">
        </form>
    </div>

    <footer id="mainFooter">
        <button id="changeColorButton" onclick="changeColor()">押してみてね！</button>
    </footer>

    <script src="style.js"></script>
</body>
</html>