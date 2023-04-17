<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stationery</title>
    <link rel="icon" type="image/x-icon" href="../../assets/img/favicon.ico">
    <link href="./style_favorites.css" rel="stylesheet">

</head>
<body>
  <?php 
  $parent=2;
  $path="";
    for ($i=0;$i<$parent;$i++)
    $path.='../';
  include($path.'./assets/component/header.php')
  ?>
    


  <?php
    include($path.'./assets/component/footer.php')
  ?>
</body>
</html>