<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stationery</title>
    <link rel="icon" type="image/x-icon" href="./assets/img/favicon.ico">
    <link href="./assets/css/style_allProducts.css" rel="stylesheet">
    
   

</head>
<body>
    <?php 
    $parent=0;
    $path="";
    for ($i=0;$i<$parent;$i++)
    $path.='../';
    include($path.'./assets/component/header.php')
    ?>
    <div class="banner_title" style="background:url(./assets/img/bg-breadcrumb.webp) no-repeat">
    <div class="container" style="text-align: center;">
      <div class="path">
        <a href="<?php echo $links['home']?>">Trang chủ</a>
        <a href="<?php echo $links['contact']?>">Tất cả sản phẩm</a>
      </div>
      <span>TẤT CẢ SẢN PHẨM</span>
    </div>
    

  </div>
  <section style="position:relative;height:100vh;">
      <!-- <div class="container">
        <div class="filter">
          <div class="groupCollapse"> -->
          <!-- active -->
            <!-- <div class="collapseItem">
              <div class="title"><i class="fa-light fa-angle-right"></i><span>THỂ LOẠI</span></div>
              <div class="content">
                <input type="checkbox" value="theloai">
              </div>
            </div>
          </div>
        </div>
        <div class="view">

        </div>
      </div> -->
      
    </section>

    

    
      



  
    <?php 
    include($path.'./assets/component/footer.php');
    ?>
    <script src="./assets/vendor/jquery/jquery.js"></script>
    
</body>
</html>