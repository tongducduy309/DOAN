<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang cá nhân | Stationery</title>
    <link rel="icon" type="image/x-icon" href="./assets/img/favicon.ico">
    <link href="./assets/css/style_profile.css" rel="stylesheet">
    
   

</head>
<body>
    <script src="./assets/vendor/jquery/jquery.js"></script>
     <script>
        function loadData(uid){
            const xmlhttp = new XMLHttpRequest();
            xmlhttp.onload = function() {
                console.log(this.responseText);
                
                window.history.pushState({"html":"profile.php","pageTitle":""},"", "./profile.php?user="+this.responseText);
            }
            xmlhttp.open("POST", "./assets/php/connectUser.php");
            xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xmlhttp.send("user="+uid);
        }
    </script>
    <?php 
    
    

    if(isset($_COOKIE['kdkuid'])) {
        $user= json_decode($_COOKIE['kdkuid'],false) ;
        $parent=0;
        $path="";
        for ($i=0;$i<$parent;$i++)
        $path.='../';
        include($path.'./assets/component/header.php');
        include($path.'./assets/php/connectUser.php');
        $bills=getBills($user->uid);
        $user=json_decode(getUser($user->uid));
        
    
    ?>
    
    
    
    <div style="margin: 40px 0;">
        <div class="contain" style="box-shadow: 0px 3px 25px 0px rgba(31,38,67,0.1);border-radius: 20px;padding: 30px !important;margin-bottom: 20px;">
            
            <div class="row">
                <div class="tabs col-md-3">
                    <div class="tab show" onclick="changeForm(0)">
                        <i class="fa-thin fa-circle-info"></i>
                        <span>Thông tin cơ bản</span>
                    </div>
                    <div class="tab" onclick="changeForm(1)">
                        <i class="fa-thin fa-user"></i>
                        <span>Bảo mật</span>
                    </div>
                    <div class="tab" onclick="changeForm(2)">
                        <i class="fa-thin fa-inbox"></i>
                        <span>Lịch sử đơn hàng</span>
                    </div>
                </div>
                <div class="view col-md-9">
                    
                    <div class="form info show">
                        <div style="width:100%;display: flex;justify-content: right;">
                            <div class="btnSaveEdit" onclick="save()" class="btnSaveEdit">
                                <strong>Chỉnh sửa</strong>
                            </div>
                        </div>
                        <div class="block row">
                            <strong class="col-md-3">Họ và tên</strong>
                            <input class="col-md-7" type="text" value="<?php echo $user->name?>">
                        </div>
                        <div class="block row">
                            <strong class="col-md-3">Số điện thoại</strong>
                            <input class="col-md-7" type="text" value="<?php echo $user->phone?>">
                        </div>
                        <div class="block row">
                            <strong class="col-md-3">Email</strong>
                            <input class="col-md-7" type="text" value="<?php echo $user->email?>">
                        </div>
                        <div class="block row">
                            <strong class="col-md-3">Địa chỉ</strong>
                            <input class="col-md-7" type="text" value="<?php echo $user->address?>">
                        </div>
                    </div>
                    <div class="form ">
                        <div style="width:100%;display: flex;justify-content: right;">
                            <div class="btnSaveEdit" onclick="save()" class="btnSaveEdit">
                                <strong>Chỉnh sửa</strong>
                            </div>
                        </div>
                        <div class="block row">
                            <strong class="col-md-3">Tên tài khoản</strong>
                            <input class="col-md-7" type="text" value="<?php echo $user->username?>">
                        </div>
                        <div class="block row" id="blockPassword">
                            <strong class="col-md-3">Mật khẩu</strong>
                            <input class="col-md-7" type="password" value="<?php echo $user->password?>">
                            <i class="fa-light fa-eye col-md-2" onclick="changeHidePassword()" ></i>
                        </div>
                    </div>
                    <div class="form history">
                        <div class="row groupBtnStatus">
                            <div class="col-md-2 btnStatus active" onclick="changeStatus(0)">
                                <span>Chờ xác nhận</span>
                                <span class="count"></span>
                            </div>
                            <div class="col-md-2 btnStatus" onclick="changeStatus(1)">
                                <span>Đang đóng gói</span>
                                <span class="count"></span>
                            </div>
                            <div class="col-md-2 btnStatus" onclick="changeStatus(2)">
                                <span>Đang giao</span>
                                <span class="count"></span>
                            </div>
                            <div class="col-md-2 btnStatus" onclick="changeStatus(3)">
                                <span>Đã giao</span>
                                <span class="count"></span>
                            </div>
                            <div class="col-md-2 btnStatus" onclick="changeStatus(4)">
                                <span>Đã hủy</span>
                                <span class="count"></span>
                            </div>
                            <div class="col-md-2 btnStatus" onclick="changeStatus(5)">
                                <span>Trả hàng / Hoàn tiền</span>
                                <span class="count"></span>
                            </div>
                        </div>
                        <div class="tableProduct" id="tableProduct">
                            <div class="groupTitle row">
                                <div class="col-md-2">
                                    <span>STT</span>
                                </div>
                                <div class="col-md-2">
                                    <span>Mã đơn hàng</span>
                                </div>
                                <div class="col-md-2">
                                    <span>Số lượng</span>
                                </div>
                                <div class="col-md-2">
                                    <span>Tổng tiền</span>
                                </div>
                                <div class="col-md-2">
                                    <span>Trạng thái</span>
                                </div>
                                <div class="col-md-2">
                                    <span></span>
                                </div>
                            </div>
                            <div class="contentTable">

                            </div>
                        </div>
                    </div>
                    <div class="form detailBill">
                        <div class="hearderForm row" style="width:100%">
                            <i class="fa-regular fa-left col-md-2" style="color: #9c8350;font-size: 1.3rem;cursor: pointer;" onclick="changeForm(2)"></i>
                            <h4 class="col-md-10" id="titleDetailBill">Ma hoa don #1234567890</h4>
                        </div>
                        <div class="infoCustomer">
                            <div class="icon">
                                <i class="fa-light fa-map-location-dot"></i>
                            </div>
                            <div class="content">
                                <div style="display: flex;width:100%">
                                    <strong id="nameCustomer">Tong Duc Duy</strong>
                                    <span id="phoneCustomer">0586152003</span>
                                </div>
                                <div style="display: flex;width:100%">
                                    <span id="addressCustomer">HCM</span>
                                </div>
                                
                            </div>
                            
                        </div>
                        <div class="listProduct">
                            <h4 style="font-size: 1.3rem;border-bottom: 2px solid #fff;padding-bottom: 10px;">DANH SÁCH SẢN PHẨM</h4>
                            <div id="contentListProduct">
                                <div class="itemProduct">
                                    <div class="row">
                                        <img src="./assets/img/sp10-1.webp" class="col-md-1" alt="">
                                        <div class="infoProduct col-md-8">
                                            <span class="nameProduct">jshakjdhaksjhjdkshjdk</span>
                                            <div style="display: flex;">
                                                <span class="priceProduct">123</span>
                                                <span class="qtyProduct">2</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="infoBill">
                            <div class="block">
                                <strong>Mã đơn hàng</strong>
                                <strong>0586152003</strong>
                            </div>
                            <div class="block">
                                <span>Đặt ngày</span>
                                <span>0586152003</span>
                            </div>
                            <div class="block">
                                <span>Đã thanh toán</span>
                                <span>0586152003</span>
                            </div>
                            <div class="block">
                                <span>Phương thức</span>
                                <span>0586152003</span>
                            </div>
                        </div>
                        <div class="infoCostBill">
                            <div class="block">
                                <strong>Tạm tính</strong>
                                <strong>0586152003</strong>
                            </div>
                            <div class="block">
                                <span>Phí vận chuyển</span>
                                <span>0586152003</span>
                            </div>
                            <div class="block">
                                <span>Tổng tiền</span>
                                <span>0586152003</span>
                            </div>
                        </div>
                        <div class="footerForm">
                            <div class="btnCancelBill">
                                <span>HỦY</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div style="width:100%;margin-bottom: 10px;display: flex;justify-content: right;">
                <div class="btnLogout" onclick="logout()">
                    <strong>Đăng xuất</strong>
                </div>
            </div>
        </div>
    </div>

    

    
      

    

  
    <?php 
    include($path.'./assets/component/footer.php');
    
    ?>
    
    <script src="./assets/js/js_profile.js"></script>
    <script>
        function save(){
            
            if (!allow){
                let inputs = document.querySelectorAll('.info .block input');
                let data={
                    uid:<?php echo $user->uid ?>,
                    name:inputs[0].value,
                    phone:inputs[1].value,
                    email:inputs[2].value,
                    address:inputs[3].value,
                }
                allow=!allow;
                btnSaveEdit[formCurrent].innerHTML='<strong>Chỉnh sửa</strong>';
                iconPassword.style.display='none';
                allowWriteInput();
                saveInfo(data);
            }
            else {
                allow=!allow;
                allowWriteInput();
                btnSaveEdit[formCurrent].innerHTML='<strong>Lưu</strong>';
                iconPassword.style.display='block';
            }
        }
    </script>
    <?php
    echo '<script type="text/javascript">convertBills("'.implodeArray($bills).'");</script>'; 
    echo '<script type="text/javascript">changeStatus(0);</script>'; 
    } else {
        echo '<script type="text/javascript">window.location="login&logup.php"</script>'; 
    }
    ?>
    
</body>
</html>