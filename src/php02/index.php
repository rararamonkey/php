<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>世界時計</title>
  <link rel="stylesheet" href="css/sanitize.css">
  <link rel="stylesheet" href="css/common.css">
  <link rel="stylesheet" href="css/index.css">
</head>
<body>
  <header class="header">
    <div class="header__inner">
      <a class="header__logo" href="/php02/index.php">
        世界時計
      </a>
    </div>
  </header>
  <main>
  <div class="search-form__content">
       <div class="search-form__heading">
        <h2 class="search-form__content-title">世界時計</h2>
       </div>
  </div>
  <form class="search-form" action="result.php" method="get">
    <div class="search-form__item">
      <select class="search-form__item-select" name="city">
        <option value="オーストラリア">オーストラリア</option>
        <option value="中国">中国</option>
        <option value="ロシア">ロシア</option>
        <option value="イギリス">イギリス</option>
        <option value="南アフリカ">南アフリカ</option>
        <option value="アメリカ">アメリカ</option>
      </select>
    </div>
    <div class="search-form__button">
      <button class="search-form__button-submit" type="submit">検索</button>
    </div>
  </form>
</main>
</body>
</html>
