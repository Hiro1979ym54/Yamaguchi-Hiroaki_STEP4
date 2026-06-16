<?php

$name = trim($_POST['name'] ?? '');
$age = trim($_POST['age'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$address = trim($_POST['address'] ?? '');
$question = trim($_POST['question'] ?? '');
$gender = trim($_POST['gender'] ?? '');

$errors = [];

/* 名前チェック
   ひらがな・カタカナ・漢字・英字のみ */
if (
    empty($name) ||
    !preg_match('/^[ぁ-んァ-ヶー一-龠a-zA-Z\s]+$/u', $name)
) {
    $errors[] = '名前はひらがな、カタカナ、漢字、英字のみ入力できます。';
}

/* 年齢チェック
   0～150 */
if (
    !is_numeric($age) ||
    $age < 0 ||
    $age > 150
) {
    $errors[] = '年齢は0～150の範囲で入力してください。';
}

/* 電話番号チェック
   半角数字とハイフンのみ */
if (
    empty($phone) ||
    !preg_match('/^[0-9\-]+$/', $phone)
) {
    $errors[] = '電話番号は半角数字とハイフンのみ入力できます。';
}

/* メールアドレスチェック */
if (
    empty($email) ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    $errors[] = 'メールアドレスの形式が正しくありません。';
}

/* 住所チェック
   ひらがな・カタカナ・漢字・英字・半角数字・ハイフン */
if (
    empty($address) ||
    !preg_match('/^[ぁ-んァ-ヶー一-龠a-zA-Z0-9\-\s]+$/u', $address)
) {
    $errors[] = '住所はひらがな、カタカナ、漢字、英字、半角数字、ハイフンのみ入力できます。';
}

/* エラーがある場合 */
if (!empty($errors)) {

    echo '<!DOCTYPE html>';
    echo '<html lang="ja">';
    echo '<head>';
    echo '<meta charset="UTF-8">';
    echo '<title>エラー</title>';
    echo '</head>';
    echo '<body>';

    echo '<h1>入力エラー</h1>';

    foreach ($errors as $error) {
        echo '<p>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</p>';
    }

    echo '<p><a href="form.php">戻る</a></p>';

    echo '</body>';
    echo '</html>';

    exit;
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>入力内容確認</title>
</head>
<body>

    <h1>入力内容確認</h1>

    <p>名前: <?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></p>

    <p>年齢: <?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?></p>

    <p>電話番号: <?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?></p>

    <p>メールアドレス: <?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></p>

    <p>住所: <?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?></p>

    <p>質問: <?php echo htmlspecialchars($question, ENT_QUOTES, 'UTF-8'); ?></p>

    <p>性別: <?php echo htmlspecialchars($gender, ENT_QUOTES, 'UTF-8'); ?></p>

</body>
</html>