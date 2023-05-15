<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stationery</title>
    <link rel="icon" type="image/x-icon" href="./assets/img/favicon.ico">
    <link href="./assets/vendor/bootstrap/style_bs.css" rel="stylesheet">
    <link href="./assets/css/style_login&logup.css" rel="stylesheet">
   
</head>

<body style="position:relative;">
  <?php 
  $parent=0;
  $path="";
  for ($i=0;$i<$parent;$i++)
  $path.='../';
  include($path.'./assets/component/header.php')
  ?>
  <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
  <symbol id="check-circle-fill" viewBox="0 0 16 16">
    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
  </symbol>
  <symbol id="info-fill" viewBox="0 0 16 16">
    <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm.93-9.412-1 4.705c-.07.34.029.533.304.533.194 0 .487-.07.686-.246l-.088.416c-.287.346-.92.598-1.465.598-.703 0-1.002-.422-.808-1.319l.738-3.468c.064-.293.006-.399-.287-.47l-.451-.081.082-.381 2.29-.287zM8 5.5a1 1 0 1 1 0-2 1 1 0 0 1 0 2z"/>
  </symbol>
  <symbol id="exclamation-triangle-fill" viewBox="0 0 16 16">
    <path d="M8.982 1.566a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566zM8 5c.535 0 .954.462.9.995l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995A.905.905 0 0 1 8 5zm.002 6a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
  </symbol>
</svg>
  <div class="banner_title" style="background:url(./assets/img/bg-breadcrumb.webp) no-repeat">
    <div class="contain" style="text-align: center;">
      <div class="path">
        <a href="<?php echo $links['home']?>">Trang chủ</a>
        <a href="<?php echo $links['verify']?>">Tài khoản</a>
      </div>
      <span>TÀI KHOẢN</span>
    </div>

  </div>

  <div class="toastnew"></div>

  <div style="position:relative;margin: 20px 0;display: flex;justify-content: center;">
    <div action="false" class="login show form" >
      <div class="head">
        <div class="loginLabel active" style="border-right: 1px solid rgba(173, 173, 173, 0.192);">
          <span>ĐĂNG NHẬP</span>
        </div>
        <div class="loginLabel" onclick="registerForm()">
          <span>ĐĂNG KÝ</span>
        </div>
      </div>
      <div class="content">
        <div class="group">
          <span style="color:red"><strong style="color: #000;" #emailInput>EMAIL</strong>*
          </span>
          <input type="text" placeholder="Nhập địa chỉ email">
        </div>
        <div class="group">
          <span style="color:red"><strong style="color: #000;" #passwordInput>MẬT KHẨU</strong>*
          </span>
          <input type="password" placeholder="Nhập mật khẩu">
        </div>
        <span style="color:#9c8350;display: block;">Quên mật khẩu?</span>
        <div onclick="login()" class="button">ĐĂNG NHẬP</div>
        
      </div>
      <div class="methodOther">
          <div class="line">
            <span>hoặc đăng nhập qua</span> 
          </div>
          <div style="display: flex;justify-content: center;margin-top: 20px;">
            <img width="129px" height="37px" src="./assets/img/fb-btn.svg" alt="" style="margin-right: 10px;">
            <img width="129px" height="37px" src="./assets/img/gp-btn.svg" alt="">
          </div>
        </div>
</div>
    <form action="" class="register form">
      <div class="head">
        <div class="loginLabel" style="border-right: 1px solid rgba(173, 173, 173, 0.192);" onclick="loginForm()">
          <span>ĐĂNG NHẬP</span>
        </div>
        <div class="loginLabel active">
          <span>ĐĂNG KÝ</span>
        </div>
      </div>
      <div class="content">
      <div class="group">
          <span style="color:red"><strong style="color: #000;">TÊN ĐĂNG NHẬP</strong>*
          </span>
          <input type="text" placeholder="Nhập tên đăng nhập">
        </div>
        <div class="group">
          <span style="color:red"><strong style="color: #000;">HỌ VÀ TÊN</strong>*
          </span>
          <input type="text" placeholder="Nhập mật khẩu">
        </div>
        <div class="group">
          <span style="color:red"><strong style="color: #000;">SỐ ĐIỆN THOẠI</strong>*
          </span>
          <input type="text" placeholder="Nhập số điện thoại">
        </div>
        <div class="group">
          <span style="color:red"><strong style="color: #000;">EMAIL</strong>
          </span>
          <input type="text" placeholder="Nhập địa chỉ email">
        </div>
        <div class="group">
          <span style="color:red"><strong style="color: #000;">MẬT KHẨU</strong>*
          </span>
          <input type="password" placeholder="Nhập mật khẩu">
        </div>
        <div class="group">
          <span style="color:red"><strong style="color: #000;">XÁC NHẬN LẠI MẬT KHẨU</strong>*
          </span>
          <input type="password" placeholder="Nhập lại mật khẩu">
        </div>
        <div onclick="register()" class="button">TẠO TÀI KHOẢN</div>
        
      </div>
      <div class="methodOther">
          <div class="line">
            <span>hoặc đăng nhập qua</span> 
          </div>
          <div style="display: flex;justify-content: center;margin-top: 20px;">
            <img width="129px" height="37px" src="./assets/img/fb-btn.svg" alt="" style="margin-right: 10px;">
            <img width="129px" height="37px" src="./assets/img/gp-btn.svg" alt="">
          </div>
        </div>
    </form>
 
  </div>
 <?php 
    include($path.'./assets/component/footer.php');
    ?>
  
  
    
    
    <script src="./assets/js/js_login&logup.js"></script>
    

    


  <script>
  
  </script>
</body>
</html>