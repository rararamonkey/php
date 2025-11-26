<!DOCTYPE html>
<html lang="jp">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>えらびとり占い</title>
  <link rel="stylesheet" href="css/sanitize.css">
  <link rel="stylesheet" href="css/common.css">
  <link rel="stylesheet" href="css/index.css">
</head>
<body>
  <header class="header">
    <div class="header__inner">
        えらびとり占い
    </div>
  </header>
<main>
  <div class="about">
    <h1>えらびとり占いについて</h1>
    <p>
      一歳のお誕生日に行う、伝統の行事です！</br>
      どのアイテムを手にするかで将来を占います☆彡
   </p>
  </div>
  <div class="choice__card">
    <p>好きなアイテムを選んでください</p>
  </div>
  <form action="result.php" method="post">

  <div class="flex__item">
    <label class="opt__card">
      <input type="radio" name="option" value="soroban" class="hidden-radio">
        <div class="card__img">
           <img src="img/soroban.jpg" alt="そろばん">
          </div>
           <div class="text-box">
           <h3>そろばん</h3>
       </div>
    </label>

    <label class="opt__card">
      <input type="radio" name="option" value="money" class="hidden-radio">
      <div class="card__img">
        <img src="img/okane.jpg" alt="お金">
      </div>
      <div class="text-box">
        <h3>お金</h3>
      </div>
    </label>
    <label class="opt__card">
      <input type="radio" name="option" value="pencil" class="hidden-radio">
      <div class="card__img">
        <img src="img/enpitu.jpg" alt="えんぴつ">
      </div>
      <div class="text-box">
        <h3>えんぴつ</h3>
      </div>
    </label>

  </div>

  <div class="opt-form__button">
    <button class="opt-form__button-submit" type="submit">
      回答
    </button>
  </div>
</form>
</main>
</body>
</html>