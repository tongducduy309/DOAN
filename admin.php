<?php
    if (isset($_GET['loginAdminSuccess'])&&isset($_COOKIE["kdksid"])){
        $position=$_GET['loginAdminSuccess'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stationery</title>
    <link rel="icon" type="image/x-icon" href="./assets/img/favicon-admin.ico">
    <link href="./assets/css/style_admin.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/vendor/bootstrap/style_bs.css">
    <link rel="stylesheet" href="./assets/vendor/fontawesome/all.min.css">
    <link href="./assets/fonts/AlumniSansPinstripe.css" rel="stylesheet">
    <link href="./assets/fonts/YanoneKaffeesatz.css" rel="stylesheet">
    
   

</head>
<body>
    
    <?php
    ?>    
        
    <div class="contain">
        <div class="leftPage" data-aos="fade-right">
            <h1 class="titleHead" style="text-transform: uppercase;"><?php echo $position?></h1>
            <div class="buttonGroup">
                
                <div class="buttonTab show" onclick="changeForm(0)">
                    <span>QUẢN LÝ ĐƠN HÀNG</span>
                </div>
                
                <div class="buttonTab" onclick="changeForm(1)">
                    <span>QUẢN LÝ SẢN PHẨM</span>
                </div>
                <div class="buttonTab" onclick="changeForm(2)">
                    <span>QUẢN LÝ NGƯỜI DÙNG</span>
                </div>
                <div class="buttonTab" onclick="changeForm(3)">
                    <span>QUẢN LÝ NHÂN VIÊN</span>
                </div>
                <div class="buttonTab" onclick="changeForm(4)">
                    <span>SỐ LIỆU THÔNG KÊ</span>
                </div>
            </div>

        </div>
        <div class="rightPage">
            <div class="view">
                <h1 class="titleHead" style="color:#000">QUẢN LÝ ĐƠN HÀNG</h1>
                
                <div class="form history show">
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
                                <span>Ngày đặt</span>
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
                <div class="form"></div>
                <div class="form"></div>
                <div class="form"></div>
                <div class="form"></div>
                <div class="form detailBill">
                    <div class="hearderForm row" style="width:100%">
                        <i class="fa-regular fa-left col-md-2" style="color: #9c8350;font-size: 1.3rem;cursor: pointer;" onclick="changeForm(0)"></i>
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
                        <div class="block">
                            <span>Phương thức</span>
                            <span>0586152003</span>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>


    
    <script src="./assets/vendor/jquery/jquery.js"></script>
    <script src="./assets/js/js_admin.js"></script>
</body>
</html>
<?php
}
else {
    echo '<script type="text/javascript">window.location="loginAdmin.php"</script>'; 
}
?>