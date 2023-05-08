<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN | Stationery</title>
    <link rel="icon" type="image/x-icon" href="./assets/img/favicon-admin.ico">
    <link href="./assets/css/style_loginAdmin.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/vendor/bootstrap/style_bs.css">
    <link rel="stylesheet" href="./assets/vendor/fontawesome/all.min.css">
</head>
<body>
    <script src="./assets/vendor/jquery/jquery.js"></script>
    <div style="position: relative;width: 100%;height: 100vh;">
       <div style="position: absolute; left: 50%;top:40%;transform: translate(-50%,-40%);display: flex;flex-direction: column;align-items: center;">
            <img src="./assets/img/logo.webp" alt="" style="margin-bottom: 50px;width: 400px;">
            <div class="input-group col-mb-3" style="margin-bottom: 10px;">
                <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-user" style="color: #494949;"></i></span>
                <input type="text" class="form-control" placeholder="Tài khoản" aria-label="Username" aria-describedby="basic-addon1" style="outline:0;">
            </div>
            <div class="input-group col-mb-3">
                <span class="input-group-text" id="basic-addon1"><i class="fa-solid fa-lock" style="color: #494949;"></i></span>
                <input type="password" class="form-control" placeholder="Mật khẩu" aria-label="Password" aria-describedby="basic-addon1" style="outline:0">
            </div>
            <div class="btnLogin" onclick="login()">
                ĐĂNG NHẬP
            </div>
       </div>
    </div>
    
    <script src="./assets/js/js_loginAdmin.js"></script>
</body>
</html>