<?php
// おみくじの結果リスト
$omikuji = ["大吉", "中吉", "小吉", "末吉", "凶"];

// ランダムに結果を選ぶ
$result = $omikuji[array_rand($omikuji)];
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>おみくじアプリ</title>
</head>
<body>
    <h1>おみくじアプリ</h1>
    <p>今日の運勢は…
    <?php echo $result; ?> です！
</p>

<form method="post">
        <button type="submit">もう一度引く</button>
    </form>
</body>
</html>
