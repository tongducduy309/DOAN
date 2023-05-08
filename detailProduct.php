<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stationery</title>
    <link rel="icon" type="image/x-icon" href="./assets/img/favicon.ico">
    <link href="./assets/css/style_detailProduct.css" rel="stylesheet">
    
   

</head>
<body>
    <?php 
    $parent=0;
    $path="";
    for ($i=0;$i<$parent;$i++)
    $path.='../';
    include($path.'./assets/component/header.php');
    $productView=null;
    if (isset($_GET['pid']))
    {
      $pid=$_GET['pid'];
    
      foreach ($products as $product){
        if ($product->id==$pid){
          $productView=$product.'';
          break;
        }
      }
      
    }
    
    ?>
    <div class="banner_title" style="background:url(./assets/img/bg-breadcrumb.webp) no-repeat">
    <div class="contain" style="text-align: center;">
      <div class="path">
        <a href="<?php echo $links['home']?>">Trang chủ</a>
        <a href="<?php echo $links['contact']?>">Tất cả sản phẩm</a>
      </div>
      <span>TẤT CẢ SẢN PHẨM</span>
    </div>
    

  </div>
  <div style="position:relative;margin: 20px 0;">
      <div class="container">
       <div class="side_1 col-md-9" id="viewProduct">
           
       </div>
       <div class="side_2 col-md-3">
        <div class="services" style="width:100%;position: relative;">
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
        <img src="./assets/img/img_aside_banner.webp" alt="" width="100%" style="border-radius: 10px;">
       </div>
      </div>
    
    </div>
    
    <div style="position:relative;margin: 20px 0;">
        <div class="container">
            <div>
            <h3 class="title" style="width:100%">THÔNG TIN CHI TIẾT</h3>
            <p>🌿🌿🌿 SỔ VỞ ĐÁNG YÊU - HỌC TẬP THÊM PHIÊUUUUU 💕💕💕</p>
            <p>✔Size: Khổ A5( 20,7cm * 14cm) gồm 120 trang giấy dày dặn </p>
            <p>✔ Chất liệu: giấy chống lóa mắt cao cấp, không gây mỏi mắt khi nhìn lâu</p>
            <p>✔Bìa của quyển sổ/vở là bìa giấy cứng cáp, chắc chắn. Đặc biệt được in hình thù siêu dễ thương kết hợp màu sắc tươi sáng, trẻ trung</p>
            <p>👉👉đảm bảo giúp chúng mình có hứng thú, động lực hơn cũng như giảm Stress khi học tập và làm việc các </p>
            <p>❎❎ Mỗi phân loại sản phẩm có 4 hình, các cậu muốn chọn hình theo sở thích có thể inbox báo shop mẫu nhaaaa😘</p>
            <p>👉👉 Sổ/vở xinh giá lại siêu hạt dẻ... Các cậu nhanh tay rinh em ấy về nhà thui nàoooo😘</p>
            </div>
        </div>
    </div>

    <!-- <section style="position:relative;height:80vh;">
        <div class="container" style="position: relative;overflow: hidden;">
            <div >
            <h3 class="title line-back" style="width:100%">SẢN PHẨM LIÊN QUAN</h3>
            
            </div>
        </div>
    </section> -->

    

    
      

    

  
    <?php 
    include($path.'./assets/component/footer.php');
    
    ?>
    <script src="./assets/vendor/jquery/jquery.js"></script>
    <script src="./assets/js/js_detailProduct.js"></script>
    <?php
    echo '<script type="text/javascript">loadProduct("'.$productView.'");</script>'; 
    ?>
    
    
</body>
</html>