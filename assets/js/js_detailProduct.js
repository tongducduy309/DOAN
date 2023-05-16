function getDetailProduct(id){
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        //console.log(this.responseText);
        if (this.responseText)
        {
            getImageOther(JSON.parse(this.responseText));
            
        }
      }
    xmlhttp.open("POST", "./assets/php/connectDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getDetailProduct="+id);
}
function statusToWord(s){

    switch(s){
        case '0':
            return 'Hết hàng'
        case '1':
            return 'Sắp hết hàng'
        case '2':
            return 'Còn hàng'
        default:
            return 'Đang cập nhật'
    }
}
function splitString(s,x){
    return s.split(x);
}
function getImageOther(data){
    //console.log(data.id);
     const xmlhttp = new XMLHttpRequest();
     xmlhttp.onload = function() {
         //console.log(this.responseText);
         if (this.responseText)
         {
             let imgOther= JSON.parse(this.responseText);
             data['imgOther']=imgOther;
             loadProduct(data);
 
         }
       }
     xmlhttp.open("POST", "./assets/php/connectDB.php");
     xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
     xmlhttp.send("getImageOther="+data.id);
 }
 var product;
function loadProduct(pdt){
    
    product=pdt;
    let imgOther='';
    for (let i=0;i<product.imgOther.length;i++) {
        if (i==0) imgOther='<img src="'+product.imgOther[i].img+'" alt="" class="active" onclick="changeMainImg('+i+')">'
        else imgOther+='<img src="'+product.imgOther[i].img+'" alt="" onclick="changeMainImg('+i+')">'
    }
    var view=document.getElementById('viewProduct');
    view.innerHTML=` <div class="previewProduct">
                
    <div class="img" style="position: relative;">
        <div class="tick_favorite">
            <i class="fa-light fa-heart"></i>
        </div>
        <img src="`+product.img+`" alt="" id="imgMain">
    </div>
    <div class="imgOther">
        `+imgOther+`
    </div>
</div>
<div class="contents">
    <h3 id="nameproduct">`+product.name+`</h3>
    <div class="groupPrice">
        <h4 id="price">`+formatNumber(product.price-product.price*product.percentSale/100)+`</h4>
        `+((product.percentSale>0)?(`<h5 id="cost">`+formatNumber(product.price)+`</h5>`):``)+`
    </div>
    <div class="block">
        <p>Mã sản phẩm:</p>
        <p class="content">`+product.id+`</p>
    </div>
    <div class="block">
        <p>Tác giả:</p>
        <p class="content">`+product.root+`</p>
    </div>
    <div class="block">
        <p>Tình trạng:</p>
        <p class="content">`+statusToWord(product.status)+`</p>
    </div>
    <div class="descriptionShort">
        <p>`+product.descriptionShort+`</p>
    </div>
    <!-- <div class="groupType">
        <p style="font-weight: 600;">Loại</p>
        <div class="types">
            <div class="btnType active">
                <span>Bé mập</span>
            </div>
        </div>
    </div> -->
    <div class="row groupCount">
        <p class="col-md-4" style="font-weight: 600;padding:0;">Số lượng:</p>
        <div class="row count col-md-5">
            <div class="btnSubDetailProduct col-md-2" onclick="subQty()"><i class="fa-light fa-minus"></i></div>
            <input type="text" class="col-md-8" value="1" id="inputQtuDetailProduct" readonly>
            <div class="btnAddDetailProduct col-md-2" onclick="addQty()"><i class="fa-light fa-plus"></i></div>
        </div>
    </div>
    <div class="groupButton">
        <div class="buttonAddCart" onclick="addToCart('`+product.id+`')">
            Thêm vào giỏ hàng
        </div>
        <div class="buttonBuy" onclick="Buy('`+product.id+`')">
            Mua ngay
        </div>
    </div>
    <div class="groupProgramSale">
        <p style="font-weight: 600;">Ưu đãi liên quan:</p>
        <div class="block">
            <i class="fa-solid fa-star"></i>
            <p>Nhập mã <i style="font-weight: 600;font-style: italic;">QRDAY”, Giảm ngay 30%, đơn hàng từ 59k thanh toán Vnpay</i></p>
        </div>
        <div class="block">
            <i class="fa-solid fa-star"></i>
            <p><i style="font-weight: 600;font-style: italic;">Hoàn 30%, tối đa 50k, thanh toán qua ví Moca</i></p>
        </div>
        <div class="block">
            <i class="fa-solid fa-star"></i>
            <p>Nhập mã <i style="font-weight: 600;font-style: italic;">AIRPAY024, giảm ngay 10%, đơn hàng từ 0đ, thanh toán qua ví AirPay</i></p>
        </div>
    </div>
</div>`;
document.getElementById('descriptionDetailProduct').innerHTML=product.description;
}

function changeMainImg(index){
    let imgs=document.querySelectorAll('.imgOther img');
    imgs.forEach((item, key) => {
        item.classList.remove('active');
        if (key == index) {
            item.classList.add('active');
        }
        });
    document.getElementById('imgMain').src=product.imgOther[index].img;
}

function addQty(){
    let input=document.getElementById('inputQtuDetailProduct');
    let value=input.value;
    value++;
    input.value=value;
}

function subQty(){
    let input=document.getElementById('inputQtuDetailProduct');
    let value=input.value;
    if (value>1)
    value--;
    input.value=value;
}

function addToCart(pid){
    let cookie=JSON.parse(getCookie('kdkuid'));
    let input=document.getElementById('inputQtuDetailProduct');
   // console.log({uid:cookie.uid+"",pid:pid,qty:input.value});
    const dbParam=JSON.stringify({uid:cookie.uid+"",pid:pid,qty:input.value});
  
      const xmlhttp = new XMLHttpRequest();
      xmlhttp.onload = function() {
          if (this.responseText)
          {
              console.log(this.responseText);
              toastnew('Đã thêm vào giỏ hàng','success');
              getCart();
          }
        }
      xmlhttp.open("POST", "./assets/php/connectDB.php");
      xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
      xmlhttp.send("addToCart="+dbParam);
  }
  function Buy(pid){
    addToCart(pid);
    window.location='payment.php';
    
  }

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
    return "";
  }