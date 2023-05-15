<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stationery</title>
    <link rel="icon" type="image/x-icon" href="./assets/img/favicon.ico">
    <link href="./assets/css/style_payment.css" rel="stylesheet">
</head>
<body>
    <?php 
    
  
    
    if(isset($_COOKIE["kdkuid"])) {
        $parent=0;
        $path="";
        for ($i=0;$i<$parent;$i++)
        $path.='../';
        include($path.'./assets/component/header.php');
        include($path.'./assets/php/connectUser.php');
        
        $user= json_decode($_COOKIE['kdkuid'],false) ;
        
        $user=json_decode(getUser($user->uid));
        
        //$cart=getCart($user->uid);
        

    ?>
    
    <div style="margin:20px 0;">
        <h1 class="titleHead titleView" data-aos="fade-down">THÔNG TIN GIAO HÀNG</h1>
        <div class="contain">
            <div class="infoCustomer box">
                <div id="infoCustomer-body">
                <div class="row block">
                    <span class="col-md-3">Họ và tên: </span>
                    <input type="text" class="input col-md-6" id="name" value="<?php echo $user->name; ?>">
                </div>
                <div class="row block">
                    <span class="col-md-3">Số điện thoại: </span>
                    <input type="text" class="input col-md-6" id="phone" value="<?php echo $user->phone; ?>">
                </div>
                <div class="row block">
                    <span class="col-md-3">Địa chỉ: </span>
                    <input type="text" class="input col-md-6" id="address" value="<?php echo $user->address; ?>">
                </div>
                <div class="block row">
                    <span class="col-md-3">Khu vực</span>
                    <select class="col-md-7 form-select" aria-label="Default select example" style="width:auto;" id="selectLocation">
                        
                    </select>
                </div>    
                </div>
            </div>
            <div class="payment box">
                <div class="viewCart">
                    <div class="titleCol">
                        <span class="serialProduct">STT</span><span class="idProduct">ID</span><span class="imgProduct">Hình ảnh</span><span class="nameProduct">Tên sản phẩm</span><span class="countProduct">Số lượng</span><span class="groupPrice">Đơn giá</span>
                    </div>
                    
                    <div id="viewCart-body">

                    </div>
                    
                </div>
                <div class="infoCostBill">
                    <div class="contentTab">
                        <strong>Tạm tính</strong>
                        <strong id="valueTemporary">0586152003</strong>
                    </div>
                    <div class="contentTab">
                        <span>Phí vận chuyển</span>
                        <span>15.000</span>
                    </div>
                </div>
                <div class="methodPayment">
                    <h4>PHƯƠNG THỨC THANH TOÁN</h4>
                    <div class="method">
                        <input type="radio" value="Thẻ tín dụng / Thẻ ghi nợ" name="method">
                        <i class="fa-regular fa-credit-card"></i>
                        <div style="flex:7">
                            <span>Thẻ tín dụng / Thẻ ghi nợ</span>
                            <input style="flex:0" type="text" class="input col-md-6" id="name" placeholder="XXXX-XXXX-XXXX-XXX">
                        </div>
                    </div>
                    <div class="method">
                        <input type="radio" name="method" value="Thanh toán khi nhận hàng (COD)" checked>
                        <i class="fa-regular fa-hand-holding-box"></i>
                        <span>Thanh toán khi nhận hàng (COD)</span>
                    </div>
                    <div class="infoBill">
                        <div class="contentTab">
                            <strong>Tổng: </strong>
                            <span id="valueBill">123</span>
                        </div>
                    </div>
                </div>
                <div class="effect-for-btn button" id="submit" onclick="submitPayment()">THANH TOÁN</div>
            </div>
        </div>
    </div>
    <script src="./assets/vendor/jquery/jquery.js"></script>
    <script src="./assets/js/js_payment.js"></script>
    <?php 
    include($path.'./assets/component/footer.php');
  
    // echo '<script type="text/javascript">loadData("'.implodeArray($cart).'");</script>'; 
    echo '<script type="text/javascript">loadUser("'.$user->uid.'");</script>'; 
    }
    else{

    }
    ?>
    


    
</body>
</html>