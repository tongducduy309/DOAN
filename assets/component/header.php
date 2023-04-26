
    <script>
      function addLink(path){
        if(!path) path="";
          var head = document.getElementsByTagName('head')[0];
          
          var div = document.createElement('div');
          div.innerHTML=`
          <link href="`+path+`./assets/vendor/bootstrap/style_bs.css" rel="stylesheet">
          <link rel="stylesheet" href="`+path+`./assets/vendor/fontawesome/all.min.css">
          <link href="`+path+`./assets/component/style_header.css" rel="stylesheet">
          `
          head.innerHTML+=div.innerHTML;
          var body = document.getElementsByTagName('body')[0];
          var script = document.createElement('script');
          script.src=path+'./assets/vendor/bootstrap/js_bs.js';
          body.appendChild(script);
      }

      function addListenerForBtnQtyItemProduct(pdts){
        products=pdts.split("||");
        
        buttonsAdd=document.querySelectorAll(".buttonAdd");
        buttonsAdd.forEach((element,index) => {
          element.addEventListener("click",function(){
            let id=products[index].split("//")[0];
            let input=document.getElementById("input_"+id);
            let value=input.value;
            value++;
            input.setAttribute("value",value);
          })
        });
        buttonsSub=document.querySelectorAll(".buttonSub");
        buttonsSub.forEach((element,index) => {
          element.addEventListener("click",function(){
            let id=products[index].split("//")[0];
            let input=document.getElementById("input_"+id);
            let value=input.value;
            if(value>1)value--;
            input.setAttribute("value",value);
          })
        });
        let list_products=document.querySelector(".list_products");
        buttonsDelete=document.querySelectorAll(".buttonDelete");
        buttonsDelete.forEach((element,index) => {
          element.addEventListener("click",function(){
            let id=products[index].split("//")[0];
            list_products.removeChild(document.getElementById(id));
            
          })
        });
        
      
      }

      
    </script>
    <?php 
    
    echo '<script type="text/javascript">addLink("'.$path.'");</script>';
    
    $links=array(
      'home'=>$path.'./index.php',
      'saleoff'=>$path.'./contact.html',
      'service'=>$path.'./contact.html',
      'news'=>$path.'./news.html',
      'contact'=>$path.'./contact.php',
      'favorites'=>$path.'./children/header/favorites.php',
      'aboutUs'=>$path.'./aboutUs.html',
      'allProducts'=>$path.'./allProducts.php',
      'verify'=> $path.'./login&logup.php'
    );
      
              
      
    class items{
      public $category='';
      public $href;
      public $products=[];

      public function __construct($category, $href, $products)
      {
        $this->category = $category;
        $this->href = $href;
        $this->products = $products;
      }
    }
    class products{
      public $name='';
      public $href;
      public $id,$img,$price,$qty;

      public function __construct($id ,$name, $img, $price, $qty)
      {
        $this->name = $name;
        $this->id = $id;
        $this->img = $img;
        $this->price = $price;
        $this->qty = $qty;
      }

      public function __toString(){
        return $this->id.'//'.$this->name.'//'.$this->img.'//'.$this->price.'//'.$this->qty.'||';
      }

      
    }

    function implodeArray($array){
      $s="";
      foreach ($array as $arr){
        $s.=$arr;
      }
      return $s;
    }
    $products=array(
      new products("1","Màu Sắc Bút Đánh Dấu Hai Đầu Màu Graffiti Dành Cho Học Sinh","./assets/img/sp6.webp",100000,2),
      new products("2","Màu Sắc Bút Đánh Dấu Hai Đầu Màu Graffiti Dành Cho Học Sinh","./assets/img/sp6.webp",100000,2),
      new products("3","Màu Sắc Bút Đánh Dấu Hai Đầu Màu Graffiti Dành Cho Học Sinh","./assets/img/sp6.webp",100000,2),
      new products("4","Màu Sắc Bút Đánh Dấu Hai Đầu Màu Graffiti Dành Cho Học Sinh","./assets/img/sp6.webp",100000,2)
    );
    
    $items = array(
      // new items('VPP Học sinh','#',array(new products(name:'Vở',
      // href:'#')))
    );
    
      
      if(isset($_COOKIE["kdkuid"])) $linksVerify='';
      else $linksVerify= $links['verify'];
              ?>
    <div id="header" >

      <div class="header_container" style="display: flex;align-items: center;">
        <div class="header_container_left" style="padding: 20px 0;">
          <a href="<?php echo $links['home']?>"><img alt="Logo"></a>
        </div>
        <div class="header_container_middle">
            <div class="searchInput">
              <input type="text" placeholder="Tìm kiếm...">
              <div class="searchInput_icon" >
              
              
              <i class="fa-solid fa-magnifying-glass" @click="searchKey(keySearch)"></i>
              </div>
            </div>
          
        </div>
        <div class="header_container_right">
          <div class="hotlineNumber">
            <i class="bi bi-phone-vibrate" style="margin-right: 5px;"></i>
            <strong style="margin: 0 5px;">HOTLINE:</strong>
            <span class="numberPhone">19006750</span>
          </div>
          <div class="groupIcon" style="color:#fff;font-size: 28px;display: flex;justify-content: space-around;padding: 0 30px;">
            <a href="<?php echo $links['favorites']?>"><i class="bi bi-suit-heart"></i></a>
            <i class="bi bi-basket2" type="button" data-bs-toggle="offcanvas" data-bs-target="#drawerCart"></i>
            <a href="<?php echo $linksVerify?>"><i class="bi bi-person"></i></a>
          </div>
        </div>
        
      </div>
      <div class="header_menu" style="display: flex;align-items: center;height: 30%;">
        <div class="header_menu_left" style="padding-left: 50px;">
          <div class="dropdown-category">
            <div class="title_category">
              <i class="bi bi-list" style="font-size: 22px;margin-right: 10px;"></i>
              <span>Danh mục sản phẩm</span>
            </div>
            <div class="list_menu dropdown-menu">
              <div class="row">
                <?php
                   foreach ($items as $item)
                   echo '
                   <div class="list_menu-column">
                   <a>'.$item->category.'</a>
                   <ul>
                     <li><a href="'.$item->products[0]->href.'">'.$item->products[0]->name.'</a></li>
                   </ul>
                 </div>'
                ?>
              </div>
            </div>
          </div>
        </div>
        <div class="header_menu_middle">
          <?php
          
          
          ?>
        <span class="slogan" id="sloganHeader" style="--slogan-time:((5000/2)/1000)+'s'"></span>
        </div>
        <div class="header_menu_right" style="padding-right: 50px;">
          <div class="groupMenu">
            <div class="menu-item" >
              <i class="bi bi-fire"></i>
              <a href="<?php echo $links['allProducts']?>">Tất cả sản phẩm</a>
            </div>
            <div class="menu-item" >
              <i class="bi bi-shield-fill-check"></i>
              <a href="<?php echo $links['service']?>">Dịch vụ</a>
            </div>
            <div class="menu-item" >
              <i class="bi bi-megaphone-fill"></i>
              <a href="<?php echo $links['news']?>">Tin tức</a>
            </div>
            <div class="menu-item" >
              <i class="bi bi-telephone-fill"></i>
              <a href="<?php echo $links['contact']?>">Liên hệ</a>
            </div>
          </div>
        </div>
      </div>
      <div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="drawerCart" aria-labelledby="drawerCart">
      
        <div class="offcanvas-header">
          <h4 class="offcanvas-title" id="drawerCartLabel" style="color: #222222;font-size: 16px;font-weight: 600;">GIỎ HÀNG</h4>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close" ></button>
        </div>
        <div class="offcanvas-body">
          <div class="list_products">
            <?php
            foreach ($products as $product)
            echo '<div class="product-item" id="'.$product->id.'">
            <img src="'.$path.$product->img.'" alt="">
            <div class="product-item-content">
              <a href="" class="name">'.$product->name.'</a>
              <div style="display: flex;justify-content: space-between;">
                <span>Số lượng:</span>
                <span class="price">'.$product->price.'</span>
              </div>
              <div style="display: flex;justify-content: space-between;">
                <div class="counting-number" style="display: flex;justify-content: space-between;width: 40%;">
                  <div class="buttonAdd">
                    <span>+</span>
                  </div>
                  <input type="text" id="input_'.$product->id.'" value="1">
                  <div class="buttonSub">
                    <span>-</span>
                  </div>
                </div>
                <span class="buttonDelete">XÓA</span>
              </div>
            </div>
          </div>'
            ?>
          </div>
          <div class="buttonNvalue">
            <div class="value" style="display: flex;justify-content: space-between;height: 20%;">
              <span>Tổng:</span>
              <span class="valueBill" style="color: #dc2028;">20000</span>
            </div>
            <button type="button" class="btn" style="width: 100%;margin-top: 10%;padding: 3% 0;background-color: #9c8350;color: #fff;"><span>Thanh toán</span></button>
          </div>
        </div>

      </div>
    </div>
    <?php
    echo '<script type="text/javascript">addListenerForBtnQtyItemProduct("'.implodeArray($products).'");</script>';
    ?>
    <script>
    var index=0;
    var content=["Stationery lựa chọn số 1 cho bạn - Hãy đến với chúng tôi","Stationery lựa chọn số 1 cho bạn"];
    document.getElementById('sloganHeader').innerHTML=content[index];
    setInterval(function(){
      index++;
      if (index==content.length) index =0;
      document.getElementById('sloganHeader').innerHTML=content[index];
     
    },5000);
  </script>