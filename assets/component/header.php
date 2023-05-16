<link href="./assets/fonts/YanoneKaffeesatz.css" rel="stylesheet">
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
      var carts=[],uid;

    function getCookie(cname) {
    let name = cname + "=";
    let decodedCookie = decodeURIComponent(document.cookie);
    let ca = decodedCookie.split(';');
    for(let i = 0; i <ca.length; i++) {
      let c = ca[i];
      while (c.charAt(0) == ' ') {
        c = c.substring(1);
      }
      if (c.indexOf(name) == 0) {
        return c.substring(name.length, c.length);
      }
    }
    return null;
  }
    

    function getCart(){
      if (getCookie('kdkuid'))
      {
        let cookie=JSON.parse(getCookie('kdkuid'));
        const xmlhttp = new XMLHttpRequest();
        xmlhttp.onload = function() {
            if (this.responseText)
            {
                carts=JSON.parse(this.responseText);
                renderCart(carts);
            }
          }
        xmlhttp.open("POST", "./assets/php/loadDB.php");
        xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xmlhttp.send("getCart="+cookie.uid);
      }
    }

    function updateQtyOfCart(pid,qty){
      let cookie=JSON.parse(getCookie('kdkuid'));
      const data=JSON.stringify({uid:cookie.uid,pid:pid,qty:qty})
      const xmlhttp = new XMLHttpRequest();
      xmlhttp.onload = function() {
          if (this.responseText)
          {
              
          }
        }
      xmlhttp.open("POST", "./assets/php/loadDB.php");
      xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
      xmlhttp.send("updateQtyOfCart="+data);
    }

    function deleteItemCart(pid){
      let cookie=JSON.parse(getCookie('kdkuid'));
      const data=JSON.stringify({uid:cookie.uid,pid:pid})
      const xmlhttp = new XMLHttpRequest();
      xmlhttp.onload = function() {
          if (this.responseText)
          {
              
          }
        }
      xmlhttp.open("POST", "./assets/php/loadDB.php");
      xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
      xmlhttp.send("deleteItemCart="+data);
    }
      
    function totalPriceCart(){
      let total=0;
      for (let c of carts) total+=(c.price-c.price*c.percentSale/100)*c.qty;
      document.getElementById("valueTotalBill").innerHTML=formatNumber(total);
    }
    
      function addListenerForBtnQtyItemProduct(products){
        
        buttonsAdd=document.querySelectorAll(".buttonAdd");
        buttonsAdd.forEach((element,index) => {
          element.addEventListener("click",function(){
            //let id=ids[index].split("//")[0];
            let input=document.getElementById("input_"+products[index].id);
            let value=input.value;
            value++;
            updateQtyOfCart(products[index].id,value);
            carts[index].qty=value;
            totalPriceCart();
            input.setAttribute("value",value);
          })
        });
        buttonsSub=document.querySelectorAll(".buttonSub");
        buttonsSub.forEach((element,index) => {
          element.addEventListener("click",function(){
           // let id=products[index].id.split("//")[0];
            let input=document.getElementById("input_"+products[index].id);
            let value=input.value;
            if(value>1)value--;
            updateQtyOfCart(products[index].id,value);
            carts[index].qty=value;
            totalPriceCart();
            input.setAttribute("value",value);
          })
        });
        let list_products=document.querySelector(".list_products");
        buttonsDelete=document.querySelectorAll(".buttonDelete");
        buttonsDelete.forEach((element,index) => {
          element.addEventListener("click",function(){
           // let id=products[index].id.split("//")[0];
           deleteItemCart(products[index].id);
            list_products.removeChild(document.getElementById(products[index].id));
            carts.splice(index, 1);
            
            totalPriceCart();
          })
          
        });
        
      
      }

      
    </script>
    <?php 
    echo '<script type="text/javascript">addLink("'.$path.'");</script>';
    echo '<script type="text/javascript">var path="'.$path.'";</script>';
    
    $links=array(
      'home'=>$path.'./index.php',
      'saleoff'=>$path.'./contact.html',
      'service'=>$path.'./service.php',
      'news'=>$path.'./news.php',
      'contact'=>$path.'./contact.php',
      'favorites'=>$path.'./favorites.php',
      'aboutUs'=>$path.'./aboutUs.php',
      'allProducts'=>$path.'./allProducts.php',
      'verify'=> $path.'./login&logup.php',
      'profile'=> $path.'./profile.php',
    );

    include($path.'./assets/php/connectDB.php');
    
    

    function formatNumber($n){
      $s=$n."";
      $rs="";
      while (strlen($s)>3){
        $rs=".".(substr($s,strlen($s)-3,3)).$rs;
        $s=substr($s,0,strlen($s)-3);
      }
      return $s.$rs;
    }
    // function formatNumber(n){
    //   var s=n+"",rs="";
    //   while (s.length>3){
    //       rs="."+s.substr(s.length-3,3)+rs;
    //       s=s.substring(0,s.length-3);
    //   }
    //   return s+rs;
    // }
              
      
    

   
    
    
        $categories = json_decode(getCategories());
      $cart=[];
      
      if(isset($_COOKIE["kdkuid"])) {
        
        $user= json_decode($_COOKIE['kdkuid'],false) ;
        include($path.'./assets/php/loadDB.php');
        $cart=json_decode(getCart($user->uid));
      
        $linksVerify=$links['profile'];
      }
      else $linksVerify= $links['verify'];
        //$products=getProducts();
        $key='';
        if (isset($_GET['key']))
        {
          $key=$_GET['key'];
        }
              ?>
    <div class="toastnew">
        
    </div>
    <div id="modalGroup">
        
    </div>
    <div id="header" >

      <div class="header_container" style="display: flex;align-items: center;">
        <div class="header_container_left" style="padding: 20px 0;">
          <a href="<?php echo $links['home']?>"><img alt="Logo"></a>
        </div>
        <div class="header_container_middle">
            <div class="searchInput">
              <input type="text" placeholder="Tìm kiếm..." id="keySearch" value="<?php echo $key?>">
              <div class="searchInput_icon" >
              
              
              <i class="fa-solid fa-magnifying-glass" onclick="searchKey()"></i>
              </div>
            </div>
          
        </div>
        <div class="header_container_right">
          <div class="hotlineNumber">
            <i class="bi bi-phone-vibrate" style="margin-right: 5px;"></i>
            <strong style="margin: 0 5px;">HOTLINE:</strong>
            <span class="numberPhone">19006750</span>
          </div>
          <div class="groupBlock">
            <div class="groupIcon" style="color:#fff;font-size: 1.6rem;display: flex;justify-content: space-around;padding: 0 30px;">
              <a href="<?php echo $links['favorites']?>"><i class="bi bi-suit-heart"></i></a>
              <i class="bi bi-basket2" type="button" data-bs-toggle="offcanvas" data-bs-target="#drawerCart"></i>
              <a href="<?php echo $linksVerify?>"><i class="bi bi-person"></i></a>
            </div>
            <?php
            if(isset($_COOKIE["kdkuid"])) echo '<span style="color:#efefef;text-align: center;font-family:'.'Yanone Kaffeesatz'.', sans-serif !important;">Chào, '.$user->name.'</span>';
            ?>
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
                   foreach ($categories as $cate)
                   echo '
                   <div class="list_menu-column">
                   <a href="'.$path.'./allProducts.php?cid='.$cate->cid.'">'.$cate->name.'</a>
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
          <div class="list_products" id="list_products">
            
          </div>
          <div class="buttonNvalue">
            <div class="value" style="display: flex;justify-content: space-between;height: 20%;">
              <span>Tổng:</span>
              <span class="valueBill" id="valueTotalBill" style="color: #dc2028;"></span>
            </div>
            <?php
            echo '<button type="button" class="btn" style="width: 100%;margin-top: 10%;padding: 3% 0;background-color: #9c8350;color: #fff;" data-bs-dismiss="offcanvas" onclick=submitCart("'.isset($_COOKIE["kdkuid"]).'")><span>Thanh toán</span></button>';
            ?>
          </div>
        </div>

      </div>
    </div>
    <script>
    var index=0;
  
    var content=["Stationery lựa chọn số 1 cho bạn - Hãy đến với chúng tôi","Stationery lựa chọn số 1 cho bạn"];
    document.getElementById('sloganHeader').innerHTML=content[index];
    setInterval(function(){
      index++;
      if (index==content.length) index =0;
      document.getElementById('sloganHeader').innerHTML=content[index];
     
    },5000);
    var keyInput = document.getElementById("keySearch");
    function searchKey(){
      
      window.location.href=path+'./allProducts.php?key='+keyInput.value;
    }
    keyInput.addEventListener("keypress", function(event) {
  if (event.key === "Enter") {
    event.preventDefault();
    searchKey();
  }
});
  function submitCart(fl){
    if (carts.length>0)
    {
      if (fl) window.location="payment.php";
    }
    else toastnew('Giỏ hàng đang rỗng không thể thanh toán','warning');
  }

  function newModal({time=8000,content='',ok=''}){
    let modal =document.getElementById('modalGroup');
    console.log(123);
    modal.innerHTML=`
    <div class="modal fade show" tabindex="-1" id="staticBackdrop" aria-modal="true" role="dialog" style="display: block;">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                <div class="modal-body">
                    <p>`+content+`</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close" data-bs-dismiss="modal">Không</button>
                    <button type="button" class="btn btn-primary close" onclick="`+ok+`">Chắc chắn</button>
                </div>
               
            </div>
        </div>
    `
    let close =modal.querySelectorAll('.close');
    close.forEach(el=>{
      el.addEventListener('click',()=>{
        modal.innerHTML='';
      })
    })
    setTimeout(()=>{
      modal.innerHTML='';
    },time);
  }
  function formatNumber(n){
    var s=n+"",rs="";
    while (s.length>3){
        rs="."+s.substr(s.length-3,3)+rs;
        s=s.substring(0,s.length-3);
    }
    return s+rs;
  }
  function toastnew(content,type){
    document.querySelector(".toastnew").innerHTML=`<div class="alert alert-`+type+`" role="alert">
                <i class="bi bi-check-circle-fill" role="img" aria-label="Success:"></i> `+content+`
                </div>`;
    setTimeout(()=>{
        document.querySelector(".toastnew").innerHTML='';
    },3000)
}
  getCart();

  function renderCart(products){
    let list= document.getElementById('list_products');
    list.innerHTML='';
    for (let product of products){
      list.innerHTML+=`
      <div class="product-item" id="`+product.id+`">
        <img src="`+product.img+`" alt="">
        <div class="product-item-content">
          <a href="./detailProduct.php?pid=`+product.id.replace('#','%23')+`" class="name">`+product.name+`</a>
          <div style="display: flex;justify-content: space-between;">
            <span>Số lượng:</span>
            <span class="price">`+formatNumber(product.price-product.price*product.percentSale/100)+`</span>
          </div>
          <div style="display: flex;justify-content: space-between;">
            <div class="counting-number" style="display: flex;justify-content: space-between;width: 40%;">
              
              <div class="buttonSub">
                <span>-</span>
              </div>
              <input type="text" id="input_`+product.id+`" value="`+product.qty+`">
              <div class="buttonAdd">
                <span>+</span>
              </div>
            </div>
            <span class="buttonDelete">XÓA</span>
          </div>
        </div>
      </div>
      `
    }
    addListenerForBtnQtyItemProduct(products);
    totalPriceCart();
      
  }
  </script>
    <?php
    if (!empty($cart))
    {
      $arr=[];
      foreach ($cart as $c) array_push($arr,$c->id);
      echo '<script type="text/javascript">addListenerForBtnQtyItemProduct("'.implode(",",$arr).'");</script>';
    }
    // echo '<script type="text/javascript">loadDataCart("'.implodeArray($cart).'");</script>'; 
    ?>
    