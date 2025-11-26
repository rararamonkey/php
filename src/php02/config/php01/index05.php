<?php

$tasks = [];

if($_SERVER["REQUEST_METHOD"] === "POST"){

    $task = $_POST['task'] ?? '';
    if($task !== ''){
        $tasks[] = $task;
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>簡単タスク管理</title>
</head>
<body>
<h1>タスク管理（提示版）</h1>

<form method="post">
    <input type="text" name="task" placeholder="タスクを入力">
    <button type="submit">追加</button>
</form>

<h2>タスク一覧</h2>
<ul>
    <?php foreach ($tasks as $t): ?>
        <li>
            <?php echo htmlspecialchars($t,ENT_QUOTES,'UTF-8'); ?>
       </li>
    <?php endforeach; ?>
</ul>
</body>
</html>