<?php
$choice = $_POST['option'];

$result_text = '';

if ($choice === 'soroban') {
    $result_text ='そろばんを選んだあなたは、商才に長けたしっかり者に！';
  }
elseif ($choice === 'money') {
    $result_text = 'お金を選んだあなたは、お金持ちに！';
}
elseif ($choice === 'pencil') {
    $result_text = 'えんぴつを選んだあなたは、小説家や芸術家になれるかも！';
}
?>
<!DOCTYPE html>
<html lang="jp">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>えらびとり占い</title>
  <link rel="stylesheet" href="css/index.css">
</head>
<body>

  <header class="header">
    <div class="header__inner">
        えらびとり占い
    </div>
  </header>

<main>
    <div class="result">
      <h2>あなたの結果は…</h2>
      <p><?php echo htmlspecialchars($result_text, ENT_QUOTES, 'UTF-8'); ?></p>
      <a href="index.php">もう一度占う</a>
    </div>
  </main>
</body>
</html>