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
  <?php 
    
  
  $parent=0;
  $path="";
  for ($i=0;$i<$parent;$i++)
  $path.='../';
  include($path.'./assets/component/header.php');
  //include('./assets/connectDB.php');
  $products=json_decode(getProduct());
  ?>
    
  <div>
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
        <a href="./allProducts.php?cid=001">
          <img src="./assets/img/cate_1.webp" alt="">
          <p>Vpp học sinh</p>
        </a>
        <a href="./allProducts.php?cid=002">
          <img src="./assets/img/cate_3.webp" alt="">
          <p>Vpp văn phòng</p>
        </a>
        <a href="./allProducts.php?cid=003">
          <img src="./assets/img/cate_5.webp" alt="">
          <p>Dụng cụ vẽ</p>
        </a>
        <a href="./allProducts.php?cid=004">
          <img src="./assets/img/cate_2.webp" alt="">
          <p>Dụng cụ văn phòng</p>
        </a>
      </div>
    </div>

    <div class="flashSale" style="position: relative;">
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
            if ($products)
            foreach ($products as $product)
            if ($product->type==1)
              echo '<div class="flashSale-item_products">
              <div class="img" style="position: relative;">
                <div class="tick_favorite">
                  <i class="fa-light fa-heart"></i>
                </div>
                <img src="'.$product->img.'" alt="">
              </div>
              <a class="flashSale-name_product">
              '.$product->name.'
              </a>
              <div class="flashSale-price">
                <span class="flashSale-price_discounted_product">'.$product->price-$product->price*($product->percentSale/100).'</span>
                <span class="flashSale-price_product">'.(($product->percentSale>0)?$product->price:'').'</span>
              </div>
              <div class="flashSale-button_click-product" onclick="goPage(`./detailProduct.php?pid='.str_replace('#','%23',$product->id).'`)">
                <i class="fa-regular fa-basket-shopping"></i>
                <span>Xem chi tiết</span>
              </div>
            </div>'
            ?>
          </div>
        </div>
      </div>
    </div>

    <div class="productHighlight w-100" style="position: relative;height:100vh ;margin-top: 70px;padding-top:100px;background:url(./assets/img/backgroundProductHighlight.webp) no-repeat center;">
      <div class="title" style="width: 100%;text-align: center;margin-bottom:50px;">
        <h1 style="color:#494949">SẢN PHẨM NỔI BẬT</h1>
      </div>
      <div style="display: flex;justify-content: center;background-color:transparent">
        
        <div class="highlight-container" style="background-color:transparent">
          <div class="highlight-products" id="highlightProducts">
            <?php
            if ($products)
            foreach ($products as $product)
            if ($product->type==2)
              echo '
              <div class="highlight-item_products">
                <div class="img" style="position: relative;">
                  <div class="tick_favorite">
                    <i class="fa-light fa-heart"></i>
                  </div>
                  <img src="'.$product->img.'" alt="">
                </div>
                <a class="highlight-name_product">
                '.$product->name.'
                </a>
                <div class="highlight-price">
                  <span class="highlight-price_discounted_product">'.$product->price-$product->price*($product->percentSale/100).'</span>
                  <span class="highlight-price_product">'.(($product->percentSale>0)?$product->price:'').'</span>
                </div>
                <div class="button_click-product" onclick="goPage(`./detailProduct.php?pid='.str_replace('#','%23',$product->id).'`)">
                  <i class="fa-regular fa-basket-shopping"></i>
                  <span>Xem chi tiết</span>
                </div>
            </div>'
            ?>
          </div>
        </div>
      </div>
    </div>

    <div class="productforYou" style="position: relative;padding-top: 100px;">
      <div class="title" style="width: 100%;text-align: center;margin-bottom:50px;">
        <h1 style="color:#494949">VĂN PHÒNG PHẨM CHO BẠN</h1>
        <!-- <div class="tabs">
          <div class="container_tabs">
            <div class="tab active">
              <span>Sách</span>
            </div>
            <div class="tab">
              <span>Vở</span>
            </div>
          </div>
        </div> -->
      </div>
      <div style="display: flex;justify-content: center;background-color:transparent">
        
        <div class="forYou-container" style="background-color:transparent" id="forYouProducts">
          <div class="forYou-products show">
            <?php
            if ($products)
            foreach ($products as $product)
            if ($product->type==2)
              echo '
              <div class="forYou-item_products">
                <div class="img" style="position: relative;">
                  <div class="tick_favorite">
                    <i class="fa-light fa-heart"></i>
                  </div>
                  <img src="'.$product->img.'" alt="">
                </div>
                <a class="forYou-name_product">
                '.$product->name.'
                </a>
                <div class="forYou-price">
                  <span class="forYou-price_discounted_product">'.$product->price-$product->price*($product->percentSale/100).'</span>
                  <span class="forYou-price_product">'.(($product->percentSale>0)?$product->price:'').'</span>
                </div>
                <div class="button_click-product" onclick="goPage(`./detailProduct.php?pid='.str_replace('#','%23',$product->id).'`)">
                  <i class="fa-regular fa-gear"></i>
                  <span>Tùy chọn</span>
                </div>
            </div>'
            ?>
          </div>
          <!-- <div class="forYou-products" >
            <?php
            // foreach ($products as $product)
            // if ($product->type==3)
            //   echo '
            //   <div class="forYou-item_products">
            //     <div class="img" style="position: relative;">
            //       <div class="tick_favorite">
            //         <i class="fa-light fa-heart"></i>
            //       </div>
            //       <img src="'.$product->img.'" alt="">
            //     </div>
            //     <a class="forYou-name_product">
            //       Vở viết kẻ ngang nhiều hình siêu ngộ nghĩnh
            //     </a>
            //     <div class="forYou-price">
            //       <span class="forYou-price_discounted_product">'.$product->price-$product->price*0.4.'</span>
            //       <span class="forYou-price_product">'.$product->price.'</span>
            //     </div>
            //     <div class="button_click-product">
            //       <i class="fa-regular fa-gear"></i>
            //       <span>Tùy chọn</span>
            //     </div>
            // </div>'
            ?>
          </div> -->
        </div>
      </div>
    </div>
    <div class="service" style="position: relative;background:url(./assets/img/bg_service.webp) no-repeat center;">
      <div style="width:100%;height:80%;position: relative;">
        <div class="contanier" style="width: 80%;">
          <div class="row justify-content-center" style="height:100%;">
            <div class="col-5" style="text-align: center;color: #494949;">
              <h1 style="font-size:1.9rem;text-align: left;">DỊCH VỤ CỦA CHÚNG TÔI</h1>
              <div class="block">
                <div class="block_1">
                  <img src="./assets/img/icon_service_1.svg" alt="">
                </div>
                <div class="block_2">
                  <h6 style="text-align: left;">GIAO HÀNG FREE NỘI THÀNH</h6>
                  <h6 style="font-style: italic;font-size: 0.8rem;color: #8e8c8c;text-align: left;">GIAO HÀNG FREE NỘI THÀNH</h6>
                </div>
              </div>
              <div class="block">
                <div class="block_1">
                  <img src="./assets/img/icon_service_2.svg" alt="">
                </div>
                <div class="block_2">
                  <h6 style="text-align: left;">TRẢ HÀNG TRONG VÒNG 24H</h6>
                  <h6 style="font-style: italic;font-size: 0.8rem;color: #8e8c8c;text-align: left;">Hỗ trợ trả hàng cho khách khi sản phẩm có lỗi</h6>
                </div>
              </div>
              <div class="block">
                <div class="block_1">
                  <img src="./assets/img/icon_service_3.svg" alt="">
                </div>
                <div class="block_2">
                  <h6 style="text-align: left;">KIỂM TRA HÀNG KHI NHẬN HÀNG</h6>
                  <h6 style="font-style: italic;font-size: 0.8rem;color: #8e8c8c;text-align: left;">Khách hàng kiểm tra hàng trước khi nhận</h6>
                </div>
              </div>
              <div class="block">
                <div class="block_1">
                  <img src="./assets/img/icon_service_4.svg" alt="">
                </div>
                <div class="block_2">
                  <h6 style="text-align: left;">THANH TOÁN COD</h6>
                  <h6 style="font-style: italic;font-size: 0.8rem;color: #8e8c8c;text-align: left;">Hỗ trợ khách hàng thanh toán cod</h6>
                </div>
              </div>
            </div>
            <div class="col-4">
              <img src="./assets/img/img_people.webp" alt="" style="object-fit: contain;">
            </div>
          </div>
        </div>
      </div>
      <div class="formSubmitEmail">
          <h1 style="text-align: center;color:#fff;font-size: 2rem;">Đăng ký email để nhận được ưu đãi mới nhất của chúng tôi</h1>
          <h6 style="text-align: center;color:#fff;font-style: italic;font-weight: 400;">Rất hân hạnh được phục vụ bạn. Chúc bạn có trải nghiệm tuyệt vời về dịch vụ của Stationery</h6>
          <div style="position: relative;width: 100%;display: flex;justify-content: center;">
            <div class="submitEmail">
              <div class="input">
                <input type="text" placeholder="Nhập email của bạn tại đây...">
              </div>
              <button>ĐĂNG KÝ NGAY</button>
            </div>
          </div>
        </div>
      
    </div>
    
    <div></div>
    <?php 
    include($path.'./assets/component/footer.php');

    ?>
    <script src="./assets/vendor/jquery/jquery.js"></script>
    <script src="./assets/js/js_index.js"></script>
    
</body>
</html>