<?php
// アンケートの選択肢
$options = ["犬", "猫", "鳥"];

// 結果を入れる変数（初期値は全部0）
$results = [0, 0, 0];

// フォームが送信されたとき
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $choice = (int)$_POST["choice"]; // 選ばれた番号
    $results[$choice]++;             // 該当の票を +1
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>簡単アンケート</title>
</head>
<body>
    <h1>好きな動物は？</h1>

    <form method="post">
        <?php foreach ($options as $i => $opt): ?>
            <label>
                <input type="radio" name="choice" value="<?php echo $i; ?>" required>
                <?php echo htmlspecialchars($opt,ENT_QUOTES,'UTF-8'); ?>
            </label><br>
        <?php endforeach; ?>
        <button type="submit">送信</button>
    </form>

    <h2>結果</h2>
    <ul>
        <?php foreach ($options as $i => $opt): ?>
            <li>
                <?php echo htmlspecialchars($opt,ENT_QUOTES,'UTF-8'); ?>：
                <?php echo $results[$i]; ?>票
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
