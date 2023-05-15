var cartsPayment=[];
var uid;
function loadUser(user){
    uid=user;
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
    
getCart();
function getCart(){
    let cookie=JSON.parse(getCookie('kdkuid'));
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        if (this.responseText)
        {
            let carts=JSON.parse(this.responseText);
            loadData(carts);
        }
        else window.location="index.php";
    }
    xmlhttp.open("POST", "./assets/php/loadDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getCart="+cookie.uid);
}
function loadData(carts){
    cartsPayment=carts;
    let i=0;
    for (let cart of carts){
        i++;
        product({id:cart.id,img:cart.img,name:cart.name,count:cart.qty,price:cart.price,percentSale:cart.percentSale,no:i});
        
    }
        
    totalPrice();
}




function removeProduct(no){
    let product=document.querySelectorAll('#viewCart-body .product');
    document.getElementById("viewCart-body").removeChild(product[no-1]);
    let id=cartsPayment[no-1].id;
    cartsPayment=cartsPayment.filter((p={id:any})=>p.id!=id);
    totalPrice(product[no-1]);
}
function totalPrice(){
    // 
    let total=0;
    for (let c of cartsPayment) total+=(c.price-c.price*c.percentSale/100)*c.qty;
    
    document.getElementById("valueTemporary").innerHTML=formatNumber(total);
    document.getElementById("valueBill").innerHTML=formatNumber(total+15000);
    //console.log(totalPrice());
}
function product({
    id='',
    img='',
    name='',
    count=0,
    price='---',
    percentSale=0,
    no
})
{
    let product=document.createElement('div');
    //var value=calValueBill();
    let value=0;
    product.classList.add("product");
    product.ariaValueText=no;
    product.onclick=function(event){
        if (event.target.closest(".buttonMinus")){
            if (countInp.value>1)
            {
                countInp.value--;
                cartsPayment[no-1].qty=countInp.value;
                totalPrice();
            }
        }
        if (event.target.closest(".buttonPlus")){
            countInp.value++;
            cartsPayment[no-1].qty=countInp.value;
            totalPrice();

        }
        if (event.target.closest(".delProduct")){
            newModal({content:"Bạn có muốn xóa sản phẩm không?",ok:'removeProduct('+no+','+countInp.value+')'});
           
            
        }
        // document.getElementById("valueTemporary").innerHTML=value;
        // document.getElementById("valueBill").innerHTML=value;
    }
    product.innerHTML=`
    <span class="serialProduct">`+no+`</span>
    <span class="idProduct">`+id+`</span>
    <img src="`+img+`" class="imgProduct" alt="Ảnh"></img>
    <span class="nameProduct">`+name+`</span>
    <div class="countProduct">
    <div class="contentCount">
        <i class="fa-solid fa-minus buttonMinus"></i>
        <input type="text" value="`+count+`" min="min" max="max" readonly class="count">
        <i class="fa-solid fa-plus buttonPlus"></i>
    </div>
    </div>
    <div class="groupPrice">
        <span class="priceProduct">`+formatNumber(price-price*percentSale/100)+`</span>
        <span class="costProduct">`+formatNumber(price)+`</span>
    </div>
    <span class="delProduct">XÓA</span>`;
    let countInp=product.querySelector('.count');
    // document.getElementById("valueTemporary").innerHTML=value;
    // document.getElementById("valueBill").innerHTML=value;
    document.getElementById("viewCart-body").appendChild(product);
    return product;
}

function formatEncode(n,a){
    let code=['A','B','C','D','E','F','G','H','I','J'];
    s=n+"";
    while (s.length<a) s='0'+s;
    let x='';
    for (let i=0;i<a;i++) x+=code[parseInt(s[i])];
    
    
    return x;
}
function createID(){
    let date = new Date();
    let d=[date.getDate(),date.getMonth()+1,(date.getFullYear()+"").slice(2,4),date.getHours(),date.getMinutes(),date.getSeconds(),date.getMilliseconds()];
    let n=[2,2,2,2,2,2,4];
    let id='#';
    for (let i=0;i<d.length;i++) id+=formatEncode(d[i],n[i]);
    return id;
}


function submitPayment(){
    let select = document.getElementById('selectLocation');
    let date = new Date();
    let inputs=document.querySelectorAll('#infoCustomer-body input');
    let carts=[];
    let total=0;
    for (let c of cartsPayment) {
        total+=(c.price-c.price*c.percentSale/100)*c.qty;
        carts.push({pid:c.id,name:c.name,img:c.img,qty:c.qty,price:(c.price-c.price*c.percentSale/100)})
    }
    let method=document.querySelector('input[name=method]:checked');
    console.log(method.value,method);
    let dateShip=new Date();
    dateShip.setDate(date.getDate()+15);
    const dbParam = JSON.stringify({
        uid:uid,
        bid:createID(),
        info:{
            name:inputs[0].value,
            phone:inputs[1].value,
            address:inputs[2].value
        },
        date:date.getDate()+'/'+(date.getMonth()+1)+'/'+date.getFullYear()+'  '+date.getHours()+':'+date.getMinutes()+':'+date.getSeconds(),
        products:carts,
        feeTransport:15000,
        method:method.value,
        datePaid:'-',
        temp:total,
        qty:carts.length,
        dateShip:dateShip.getDate()+'/'+(dateShip.getMonth()+1)+'/'+dateShip.getFullYear(),
        lid:select.value
    });
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        console.log(this.responseText);
        window.location="index.php";
      }
    xmlhttp.open("POST", "./assets/php/connectDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("billPayment=" + dbParam);
}

getLocation();

function getLocation(){
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        if (this.responseText){
            loadLoacation(JSON.parse(this.responseText));
        } 
       // console.log(JSON.parse(this.responseText));
        }
    xmlhttp.open("POST", "./assets/php/connectDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getLocation=1");
    
}

function loadLoacation(locations){
    let cookie=JSON.parse(getCookie('kdkuid'));
    let select = document.getElementById('selectLocation');
    select.innerHTML='';
    for (let location of locations)
    
    select.innerHTML+='<option value="'+location.lid+'" '+((cookie.lid==location.lid)?'selected':'')+'>'+location.name+'</option>';
    // select.addEventListener("change",()=>{
    //     updateLocation(cookie,select.value);
    // })
}