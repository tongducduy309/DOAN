<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stationery</title>
    <link rel="icon" type="image/x-icon" href="./assets/img/favicon.ico">
    <link href="./assets/css/style_allProducts.css" rel="stylesheet">
    
   

</head>
<body>
    
    <?php 
    $parent=0;
    $path="";
    for ($i=0;$i<$parent;$i++)
    $path.='../';
    include($path.'./assets/component/header.php');
    
    ?>
    <div class="banner_title" style="background:url(./assets/img/bg-breadcrumb.webp) no-repeat">
    <div class="container" style="text-align: center;">
      <div class="path">
        <a href="<?php echo $links['home']?>">Trang chủ</a>
        <a href="<?php echo $links['contact']?>">Tất cả sản phẩm</a>
      </div>
      <span>TẤT CẢ SẢN PHẨM</span>
    </div>
    

  </div>
  <div style="position:relative;margin-bottom: 20px;">
      <div class="container">
        <div class="row">
        <div class="filter">
          <!-- <div style="display: flex;align-items: center;">
            <span style="font-weight: 600;color: #9c8350;margin-right: 10px;">Hiển thị</span>
            <div style="display: flex;justify-content: center;align-items: center;background-color: #9c8350;color: #fff;font-weight: 600;padding: 5px;height: 30px;width: 30px;border-radius: 50%;">
              <span id="countProduct">1</span>
            </div>
          </div> -->
          <div style="display: flex;justify-content: center;align-items: center;background-color: #9c8350;color: #fff;font-weight: 600;padding: 5px;height: 30px;width: 30px;border-radius: 50%;margin-bottom: 20px;">
            <span id="countProduct">1</span>
          </div>
          <?php
          if ($key!='') echo '<div class="keywordBox show" id="keywordBox">
          <span>'.$key.'</span>
          <i class="fa-light fa-circle-xmark" style="color: #9c8350;" onclick="cleanKey()"></i>
        </div>'
          ?>
          <div class="groupCollapse">
          <!-- active -->
            <div class="collapseItem">
              <div class="title"><i class="fa-light fa-angle-right"></i><span>THỂ LOẠI</span></div>
              <div class="content">
                <?php
                  foreach ($categories as $cate)
                  echo '<div class="checkbox">
                  <input name="category" type="checkbox" value="'.$cate->cid.'" onclick="pushFilter()">
                  <p>'.$cate->name.'</p>
                </div>'
                ?>
              </div>
            </div>
            
            
          </div>
          <div class="hr-line"></div>
            <div class="collapseItem">
              <div class="title"><i class="fa-light fa-angle-right"></i><span>SẮP XẾP THEO</span></div>
              <div class="content">
              <div class="radio">
                  <input type="radio" name="sort" value="normal" onclick="pushFilter()">
                  <p>Nổi bật</p>
                </div>
                <div class="radio">
                  <input type="radio" name="sort" value="asc" onclick="pushFilter()">
                  <p>Giá thấp đến cao</p>
                </div>
                <div class="radio">
                  <input type="radio" name="sort" value="desc" onclick="pushFilter()">
                  <p>Giá cao đến thấp</p>
                </div>
              </div>
            </div>
            <div class="hr-line"></div>
            <div class="collapseItem">
              <div class="title"><span>KHOẢNG GIÁ</span></div>
              <div class="content">
                <div class="radio">
                  <input type="radio" name="price" value="all" onclick="pushFilter()" checked>
                  <p>Tất cả</p>
                </div>
                <div class="radio">
                  <input type="radio" name="price" value="<=100000" onclick="pushFilter()">
                  <p>Nhỏ hơn 100.000</p>
                </div>
                <div class="radio">
                  <input type="radio" name="price" value=">>100000and<<300000" onclick="pushFilter()">
                  <p>Từ 100.000 - 300.000</p>
                </div>
                <div class="radio">
                  <input type="radio" name="price" value=">=300000and<<500000" onclick="pushFilter()">
                  <p>Từ 300.000 - 500.000</p>
                </div>
                <div class="radio">
                  <input type="radio" name="price" value=">=500000" onclick="pushFilter()">
                  <p>Lớn hơn 500.000</p>
                </div>
                <strong>Nhập giá</strong>
                <div class="groupInputPrice">
                  <input type="text" placeholder="Ví dụ: 100000" onblur="filterPriceInput()">
                  <p style="margin: 0 20px;"> - </p>
                  <input type="text" placeholder="Ví dụ: 200000" onblur="filterPriceInput()">
                </div>
              </div>
            </div>
        </div>
          
          
        <div class="view">
          <div id="listProduct">
            <!-- <div class="row">
              <div class="item col-md-4">
                <img src="./assets/img/sp10.png" alt="">
                <div class="name"><span>Sổ tay mini hoạt hình dễ thương</span></div>
                <div class="groupPrice">
                    <h4 class="price">12.000₫</h4>
                    <h5 class="cost">41.000₫</h5>
                </div>
                <div class="btnAddToCart">
                <i class="fa-solid fa-gear"></i> Thêm vào giỏ
                </div>
              </div>
              <div class="item col-md-4">
                <img src="./assets/img/sp10.png" alt="">
                <div class="name"><span>Sổ tay mini hoạt hình dễ thương</span></div>
                <div class="groupPrice">
                    <h4 class="price">12.000₫</h4>
                    <h5 class="cost">41.000₫</h5>
                </div>
                <div class="btnAddToCart">
                <i class="fa-solid fa-gear"></i> Thêm vào giỏ
                </div>
              </div>
              <div class="item col-md-4">
                <img src="./assets/img/sp10.png" alt="">
                <div class="name"><span>Sổ tay mini hoạt hình dễ thương</span></div>
                <div class="groupPrice">
                    <h4 class="price">12.000₫</h4>
                    <h5 class="cost">41.000₫</h5>
                </div>
                <div class="btnAddToCart">
                <i class="fa-solid fa-gear"></i> Thêm vào giỏ
                </div>
              </div>
            </div>
            
-->
          </div>
          <div class="pagination">
            <div class="previous btnP" onclick="previousPage()"><i class="fa-light fa-chevrons-left"></i></div>
            <div class="groupPage" id="groupPage">
              
            </div>
            <div class="next btnP" onclick="nextPage()"><i class="fa-light fa-chevrons-right"></i></div>

          </div>
        </div>
        </div>
        
      </div>
      
    </div>

    

    
      



  
    <?php 
    include($path.'./assets/component/footer.php');
    ?>
    <script src="./assets/vendor/jquery/jquery.js"></script>
    <script src="./assets/js/js_allProducts.js"></script>
    <?php 
    //echo '<script type="text/javascript">convertProducts("'.implodeArray($products).'");</script>'; 
    $fll=true;
    $key='';
    $cid='none';
    $prices='all';
    $sort='normal';
    if (isset($_GET['key']))
    {
      $key=$_GET['key'];
      $fll=false;
    }
    if (isset($_GET['cid']))
    {
      $cid=$_GET['cid'];
      $fll=false;
    }
    if (isset($_GET['prices']))
    {
      $prices=$_GET['prices'];
      $fll=false;
    }
    if (isset($_GET['sort']))
    {
      $sort=$_GET['sort'];
      $fll=false;
    }
    
     if($fll)
     echo '<script type="text/javascript">getProduct(1);</script>'; 
     else echo '<script type="text/javascript">getProduct({key:"'.$key.'",cids:"'.$cid.'",prices:"'.$prices.'",sort:"'.$sort.'"});</script>'; 
      // if (isset($_GET['cid'])) {
      //   $products=getProducts();
      //   echo '<script type="text/javascript">convertProducts("'.implodeArray($products).'");</script>'; 
      // }
      echo $fll;
    ?>
</body>
</html>