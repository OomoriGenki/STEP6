function validateForm() {
    let isValid = true;

    // 各入力フィールドとエラー表示要素を定義
    const formFields = [
        { id: 'name', name: '名前' },
        { id: 'companyName', name: '会社名' },
        { id: 'email', name: 'メールアドレス' },
        { id: 'age', name: '年齢' },
        { id: 'message', name: 'お問い合わせ内容' }
    ];

    // エラーメッセージをクリア
    formFields.forEach(field => {
        document.getElementById(`${field.id}Error`).textContent = '';
    });

    // 入力値の取得
    const name = document.getElementById('name').value.trim();
    const companyName = document.getElementById('companyName').value.trim();
    const email = document.getElementById('email').value.trim();
    const age = document.getElementById('age').value;
    const message = document.getElementById('message').value.trim();

    // 必須項目チェック
    if (name === '') {
        document.getElementById('nameError').textContent = '名前は必須項目です。';
        isValid = false;
    }
    if (companyName === '') {
        document.getElementById('companyNameError').textContent = '会社名は必須項目です。';
        isValid = false;
    }
    if (email === '') {
        document.getElementById('emailError').textContent = 'メールアドレスは必須項目です。';
        isValid = false;
    }
    if (age === '') {
        document.getElementById('ageError').textContent = '年齢は必須項目です。';
        isValid = false;
    }
    if (message === '') {
        document.getElementById('messageError').textContent = 'お問い合わせ内容は必須項目です。';
        isValid = false;
    }

    // 年齢の数値チェック
    if (age !== '' && isNaN(age)) {
        document.getElementById('ageError').textContent = '年齢は数値で入力してください。';
        isValid = false;
    }

    //全ての入力項目が正しければtrueを返し、フォームを送信
    //そうでなければfalseを返し、送信をキャンセル
    return isValid;
}

// ボタンがクリックされるたびにfooterの背景色を順番に変更する機能

//以下の4色を配列に保存
const colors = ['blue', 'red', 'yellow', 'gray'];
let currentColorIndex = 0;

// ボタンがクリックされるたびに背景色を変更する関数
function changeColor() {
    //背景色を変更する要素（footer）を取得
    const footer = document.getElementById('mainFooter');

    //現在の配列のインデックスにある色を背景に設定
    footer.style.backgroundColor = colors[currentColorIndex];

    //インデックスを更新し、配列の最後に達した場合は最初に戻る
    currentColorIndex = (currentColorIndex + 1) % colors.length;
}