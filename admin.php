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
    <div id="modalGroup">
        
        </div>    
    <div class="toastnew"></div>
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
                <div style="width:100%;text-align:center">
                    <span class="buttonTab" onclick="logout()">ĐĂNG XUẤT</span>
                </div>
            </div>

        </div>
        <div class="rightPage">
            <div class="view">
                <h1 class="titleHead" style="color:#000">QUẢN LÝ ĐƠN HÀNG</h1>
                
                <div class="form history">
                    <div class="row groupBtnStatus">
                        <div class="col-md-1 btnStatus active" onclick="changeStatus(-1)">
                            <span>Tất cả</span>
                            <span class="count"></span>
                        </div>
                        <div class="col-md-2 btnStatus" onclick="changeStatus(0)">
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
                        <div class="col-md-1 btnStatus" onclick="changeStatus(4)">
                            <span>Đã hủy</span>
                            <span class="count"></span>
                        </div>
                        <div class="col-md-2 btnStatus" onclick="changeStatus(5)">
                            <span>Trả hàng / Hoàn tiền</span>
                            <span class="count"></span>
                        </div>
                    </div>
                    <div class="groupOption">
                    
                    <input type="date" id="optionDate">
                    <select name="" class="box" id="optionLocation">
                        
                    <option value="0">Tất cả</option><option value="1">Áo thun</option><option value="2">Polo</option><option value="3">Sơ mi</option><option value="4">Hoodie</option><option value="5">Sweater</option><option value="6">Áo khoác</option></select>
                    <div class="box" style="flex:3">
                        <div class="contentBox">
                            <div class="leftBox">
                                <h2 id="amountOfProduct">19</h2>
                                <span>SẢN PHẨM</span>
                            </div>
                            <i class="fa-light fa-store rightBox"></i>
                        </div>
                        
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
                <div class="form wareHouse show">
                    <div style="display: flex;">
                       <div style="height: 50px;display:flex">
                            <div class="btnAddProduct" onclick="changeForm(6)">
                                <h3>+</h3>
                            </div>
                            <select name="" class="box" id="optionStatusProducts" style="margin:0 10px">
                            
                                <option value="0">Tất cả trạng thái</option>
                                <option value="1">Còn hàng</option>
                                <option value="2">Sắp hết hàng</option>
                                <option value="3">Hết hàng</option>
                            </select>
                            <select name="" class="box" id="optionCategoriesProduct"  style="margin:0 10px"></select>
                       </div>
                        
                        
                        
                        <div class="box" style="width:20%;margin-left: 30px;">
                            <div class="contentBox">
                                <div class="leftBox">
                                    <h2 id="amountOfProductWarehouse">0</h2>
                                    <span>SẢN PHẨM</span>
                                </div>
                                <i class="fa-light fa-box-check"></i>
                            </div>
                        </div>
                    </div>
                    <h4 class="titleHead_2">DANH SÁCH SẢN PHẨM</h4>
                    <div id="contentListProduct">
                        
                    </div>
                </div>
                <div class="form manageCustomer">
                    <div class="areaNumberAboutAccounts">
                        <div class="box">
                            <div class="contentBox">
                                <div class="leftBox">
                                    <h2 id="amountOfAccount">0</h2>
                                    <span>TÀI KHOẢN</span>
                                </div>
                                <i class="fa-light fa-id-card rightBox"></i>
                            </div>
                        </div>
                        <div class="box">
                            <div class="contentBox">
                                <div class="leftBox">
                                    <h2 id="amountunlockedAccount">0</h2>
                                    <span>TK HOẠT ĐỘNG</span>
                                </div>
                                <i class="fa-light fa-user-unlock rightBox"></i>
                            </div>
                        </div>
                        <div class="box">
                            <div class="contentBox">
                                <div class="leftBox">
                                    <h2 id="amountlockedAccount">0</h2>
                                    <span>TK BỊ KHÓA</span>
                                </div>
                                <i class="fa-light fa-user-lock rightBox"></i>
                            </div>
                        </div>
                    </div>
                    <div class="titleCol">
                        <span class="idAccount">ID</span><span class="nameAccount">Họ và tên</span><span class="phoneAccount">SĐT</span><span class="emailAccount">Email</span><span class="usernameAccount">Tên đăng nhập</span><span class="passwordAccount">Mật khẩu</span><span class="statusAccount">Trạng thái</span>
                    </div>
                    <div id="manageCustomer-body">

                    </div>
                </div>
                <div class="form"></div>
                <div class="form"></div>
                <div class="form detailBill">
                    
                    
                </div>
                <div class="form addProduct">
                    
                </div>
                <div class="form modifyProduct">
                    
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