<!DOCTYPE html>
<html lang="en">
<head>
    
</head>
<body>
    <script>
        function addLink(path){
        if(!path) path="";
          var head = document.getElementsByTagName('head')[0];
          
          var div = document.createElement('div');
          div.innerHTML=`
          <link href="`+path+`./assets/component/style_footer.css" rel="stylesheet">
          `
          head.innerHTML+=div.innerHTML;
      }
    </script>
    <?php
    echo '<script type="text/javascript">addLink("'.$path.'");</script>';
    ?>
    <div id="footer">
        <div class="footer_container">
            <div style="width: 90%;">
                <div style="width: 100%;border-bottom: 1px solid #c4c4c4;margin-bottom: 20px;">
                <div class="row">
                    <div class="col-md-4">
                    <img alt="" style="width: 100%;margin-bottom: 50px;" class="logo">
                    <div style="display: flex; justify-content: left;margin-bottom: 20px;">
                        <i class="fa-solid fa-location-dot" style="color:#9c8350;"></i>
                        <span><strong>Trụ sở:</strong> Tầng 6 - Tòa nhà Ladeco - 266 Đội Cấn Phường Liễu Giai - Quận Ba Đình - TP Hà Nội</span>
                    </div>
                    <div style="display: flex; justify-content: left;margin-bottom: 20px;">
                        <i class="fa-regular fa-headset" style="color:#9c8350;"></i>
                        <span><strong>Tổng đài: </strong>19006750</span>
                    </div>
                    <div style="display: flex; justify-content: left;margin-bottom: 20px;">
                        <i class="fa-solid fa-envelope" style="color:#9c8350;"></i>
                        <span><strong>Email: </strong>support@stationery.vn</span>
                    </div>
                    </div>
                    <div class="col-md-8" style="padding-left: 80px;">
                    <div class="row">
                        <div class="col-md-4 footer-column">
                        <span class="title">TÌM HIỂU THÊM</span>
                        <a href="<?php echo $links['home']?>">Trang chủ</a>
                        <a href="<?php echo $links['aboutUs']?>">Giới thiệu</a>
                        <a href="<?php echo $links['allProducts']?>">Sản phẩm</a>
                        <a href="<?php echo $links['news']?>">Tin tức</a>
                        </div>
                        <div class="col-md-4 footer-column">
                        <span class="title">HỖ TRỢ KHÁCH HÀNG</span>
                        <a href="<?php echo $links['contact']?>">Liên hệ</a>
                        </div>
                        <div class="col-md-4 footer-column">
                        <span class="title">THEO DÕI CHÚNG TÔI</span>
                        <div style="display: flex;justify-content: space-around;" class="socials">
                            <a href=""><i class="fa-brands fa-facebook" style="font-size: 30px;color: #9c8350;"></i></a>
                            <a href=""><i class="fa-brands fa-twitter" style="font-size: 30px;color: #9c8350;"></i></a>
                            <a href=""><i class="fa-brands fa-instagram" style="font-size: 30px;color: #9c8350;"></i></a>
                            <a href=""><i class="fa-brands fa-youtube" style="font-size: 30px;color: #9c8350;"></i></a>
                        </div>
                        <span class="title">PHƯƠNG THỨC THANH TOÁN</span>
                        <div style="background-color: #fff;display: flex;justify-content: space-around;border-radius: 100px;padding: 0 10px;">
                            <img alt="" class="bank_1">
                            <img alt="" class="bank_2">
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
                </div>
                <div style="width: 100%;display: flex;justify-content: center;align-items: center;">
                <span style="text-align: center;font-size: 14px;">&copy Bản quyền thuộc về <span style="color: #9c8350;">KDK</span> Team</span>
                </div>

            </div>
        
        </div>
    </div>
        
</body>
</html>