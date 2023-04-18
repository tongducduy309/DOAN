<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stationery</title>
    <link rel="icon" type="image/x-icon" href="./assets/img/favicon.ico">
    <link href="./assets/vendor/bootstrap/style_bs.css" rel="stylesheet">
    <link href="./assets/css/style_contact.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/vendor/fontawesome/all.min.css">
   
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
        <a href="<?php echo $links['contact']?>">Liên hệ</a>
      </div>
      <span>LIÊN HỆ</span>
    </div>

  </div>

  <section style="position:relative">
  <div class="contact-container">
    <div class="map-col">
      <p> <i class="fa-solid fa-location-dot"></i>273 Đường An Dương Vương, Phường 3, Quận 5, Thành phố Hồ Chí Minh</p>
      <p><i class="fa-sharp fa-solid fa-phone-volume"></i><strong>Tổng đài: </strong>19006750</p>
      <p><i class="fa-regular fa-envelope"></i><strong>Email: </strong>support@stationery.vn</p>
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.6696584619685!2d106.67968337589834!3d10.75992235949624!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f1b7c3ed289%3A0xa06651894598e488!2zVHLGsOG7nW5nIMSQ4bqhaSBo4buNYyBTw6BpIEfDsm4!5e0!3m2!1svi!2s!4v1681791334972!5m2!1svi!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    <div class="form-col">
     
      <form >
        <h3>Liên hệ với chúng tôi</h3>
        <div class="form-group">
          
          <input type="text" id="name" name="name" placeholder="Nhập họ và tên" required>
        </div>
        <div class="form-group">
          
          <input type="email" id="email" name="email" placeholder="Nhập địa chỉ Email" required>
        </div>
        <div class="form-group">
          
          <input type="tel" id="phone" name="phone" placeholder="Nhập số điện thoại" required>
        </div>
        <div class="form-group">
          
          <textarea id="message" name="message" placeholder="Nội dung liên hệ" rows="4"></textarea>
        </div>
        <button type="submit">Gửi liên hệ</button>
      </form>
    </div>
  </div> 
 
  </section>
 <?php 
    include($path.'./assets/component/footer.php');
    ?>
  
  
    
    
    <script src="./assets/vendor/bootstrap/js_bs.js"></script>
    <script src="./assets/vendor/vueJS/vue.js"></script>
    
    <script src="./assets/component/component.js"></script>
    

    <script></script>
    


  <script>
  
  </script>
</body>
</html>