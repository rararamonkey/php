
<?php
function searchCityTime($keyword)
{
  require('config/cities.php');

  foreach ($cities as $city) {
    if ($city['country'] === $keyword) {
      $date_time = new DateTime('', new DateTimeZone($city['time_zone']));
      $time = $date_time->format('H:i');
      $city['time'] = $time;

      return $city;
    }
  }
}
    

$tokyo = searchCityTime('日本');

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
  
</body>
</html>