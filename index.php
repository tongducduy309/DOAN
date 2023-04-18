<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stationery</title>
    <link rel="icon" type="image/x-icon" href="./assets/img/favicon.ico">
    <link href="./assets/css/style_index.css" rel="stylesheet">
    
   

</head>
<body>
  <div class="component" >
    <?php 
    $parent=0;
    $path="";
    for ($i=0;$i<$parent;$i++)
    $path.='../';
    include($path.'./assets/component/header.php')
    ?>
    

    

    
      



  
  </div>
  <section>
      <div id="carouselExampleIndicators" class="carousel slide" style="height: max-content;">
        <div class="carousel-indicators">
          <!-- <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button> -->
          
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="./assets/img/slider_1.webp" class="d-block w-100" alt="..." >
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
      </div>
      <div class="category_slide">
        <div>
          <img src="./assets/img/cate_1.webp" alt="">
          <a>Vpp học sinh</a>
        </div>
        <div>
          <img src="./assets/img/cate_2.webp" alt="">
          <a>Vpp văn phòng</a>
        </div>
        <div>
          <img src="./assets/img/cate_3.webp" alt="">
          <a>Phụ kiện</a>
        </div>
        <div>
          <img src="./assets/img/cate_4.webp" alt="">
          <a>Cặp - Túi xách</a>
        </div>
        <div>
          <img src="./assets/img/cate_5.webp" alt="">
          <a>Dụng cụ văn phòng</a>
        </div>
      </div>
    </section>

    <section class="flashSale" style="position: relative;">
      <div class="title" style="width: 100%;text-align: center;margin-bottom:10px">
        <img src="./assets/img/flashsale_title.webp" alt="">
      </div>
      <div style="display: flex;justify-content: center;">
        
        <div class="flashSale-container">
          <div class="shape" style="display: flex;justify-content: center;width: 100%;">
            <div style="height: 20px;width: 200px;background-color: #dc2028;border-radius: 4px;margin-top: 10px;margin-bottom: 20px;" ></div>
          </div>
          <div class="flashSale-products">
            <?php
            foreach ($products as $product)
              echo '<div class="flashSale-item_products">
              <div class="img" style="position: relative;">
                <div class="tick_favorite">
                  <i class="fa-light fa-heart"></i>
                </div>
                <img src="'.$product->img.'" alt="">
              </div>
              <a class="flashSale-name_product">
                Vở viết kẻ ngang nhiều hình siêu ngộ nghĩnh
              </a>
              <div class="flashSale-price">
                <span class="flashSale-price_discounted_product">'.$product->price-$product->price*0.4.'</span>
                <span class="flashSale-price_product">'.$product->price.'</span>
              </div>
              <div class="flashSale-button_click-product">
                <i class="fa-regular fa-basket-shopping"></i>
                <span>Thêm vào giỏ</span>
              </div>
            </div>'
            ?>
          </div>
        </div>
      </div>
    </section>

    <section class="productHighlight" style="position: relative;margin: 70px 0 0 0;padding:100px 0 0 0;background:url(./assets/img/backgroundProductHighlight.webp) no-repeat">
      <div class="title" style="width: 100%;text-align: center;margin-bottom:50px;">
        <h1 style="color:#494949">SẢN PHẨM NỔI BẬT</h1>
      </div>
      <div style="display: flex;justify-content: center;background-color:transparent">
        
        <div class="highlight-container" style="background-color:transparent" id="highlightProducts">
          <div class="highlight-products">
            <?php
            foreach ($products as $product)
              echo '
              <div class="highlight-item_products">
                <div class="img" style="position: relative;">
                  <div class="tick_favorite">
                    <i class="fa-light fa-heart"></i>
                  </div>
                  <img src="'.$product->img.'" alt="">
                </div>
                <a class="highlight-name_product">
                  Vở viết kẻ ngang nhiều hình siêu ngộ nghĩnh
                </a>
                <div class="highlight-price">
                  <span class="highlight-price_discounted_product">'.$product->price-$product->price*0.4.'</span>
                  <span class="highlight-price_product">'.$product->price.'</span>
                </div>
                <div class="button_click-product">
                  <i class="fa-regular fa-basket-shopping"></i>
                  <span>Thêm vào giỏ</span>
                </div>
            </div>'
            ?>
          </div>
          <!-- <div class="group_button">
            <div class="pagination">
              <div class="dot active"></div>
              <div class="dot"></div>
              <div class="dot" onclick="next()"></div>
            </div>
          </div> -->
        </div>
      </div>
    </section>

    <section class="productHighlight" style="position: relative;">
      <div class="title" style="width: 100%;text-align: center;margin-bottom:50px;">
        <h1 style="color:#494949">VĂN PHÒNG PHẨM CHO BẠN</h1>
      </div>
      <div style="display: flex;justify-content: center;background-color:transparent">
        
        <div class="highlight-container" style="background-color:transparent" id="highlightProducts">
          <div class="highlight-products">
            <?php
            foreach ($products as $product)
              echo '
              <div class="highlight-item_products">
                <div class="img" style="position: relative;">
                  <div class="tick_favorite">
                    <i class="fa-light fa-heart"></i>
                  </div>
                  <img src="'.$product->img.'" alt="">
                </div>
                <a class="highlight-name_product">
                  Vở viết kẻ ngang nhiều hình siêu ngộ nghĩnh
                </a>
                <div class="highlight-price">
                  <span class="highlight-price_discounted_product">'.$product->price-$product->price*0.4.'</span>
                  <span class="highlight-price_product">'.$product->price.'</span>
                </div>
                <div class="button_click-product">
                  <i class="fa-regular fa-basket-shopping"></i>
                  <span>Thêm vào giỏ</span>
                </div>
            </div>'
            ?>
          </div>
          <!-- <div class="group_button">
            <div class="pagination">
              <div class="dot active"></div>
              <div class="dot"></div>
              <div class="dot" onclick="next()"></div>
            </div>
          </div> -->
        </div>
      </div>
    </section>
    <?php 
    include($path.'./assets/component/footer.php');
    ?>
    <script src="./assets/vendor/jquery/jquery.js"></script>
    <script src="./assets/js/js_index.js"></script>
</body>
</html>