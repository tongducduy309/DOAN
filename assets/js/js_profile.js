
var formInputs = document.querySelectorAll('.form input');
var btnSaveEdit=document.querySelectorAll('.form .btnSaveEdit');
function logout(){
    document.cookie =  'kdkuid=;expires=Thu, 01 Jan 1970 00:00:01 GMT;';
    window.location="./index.php";
}
var locations=[];

function saveInfo(data){
    
    const dbParam = JSON.stringify(data);
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        console.log(this.responseText);
      }
    xmlhttp.open("POST", "./assets/php/connectUser.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("updateus=" + dbParam);
}

var forms=document.querySelectorAll(".form");
var tabs=document.querySelectorAll(".tabs .tab");
var formCurrent=0;
function getBill(){
    let cookie=JSON.parse(getCookie('kdkuid'));
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        if (this.responseText)
        {
            bills=JSON.parse(this.responseText);
           
            setNumForBill(bills);

        }
      }
    xmlhttp.open("POST", "./assets/php/connectDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getBill="+cookie.uid);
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
function changeForm(index){
    if (index==2) getBill();
    if (formCurrent!=index){
        tabs.forEach((item, key) => {
            item.classList.remove('show');
            if (key == index) {
                item.classList.add('show');
            }
            });
        forms.forEach((item, key) => {
            item.classList.remove('show');
            if (key == index) {
                item.classList.add('show');
            }
            });
        
        formCurrent=index;
    }
    
}

var inputPassword= document.querySelector("#blockPassword input");
var iconPassword= document.querySelector("#blockPassword i");

function changeHidePassword(){
    if (inputPassword.type==='password'){
        inputPassword.type='text';
        iconPassword.className='fa-light fa-eye-slash col-md-2';
    }
    else{
        inputPassword.type='password';
        iconPassword.className='fa-light fa-eye col-md-2';
    }
    
}
var allow=true;
allowWriteInput();
function allowWriteInput(){
    let i=0;
    for (let input of formInputs) {
        if (i!=4)
        input.readOnly=allow;
        i++;
    }
}
function addRowTable(idTable,data,bid,index){
    let table = document.querySelector("#"+idTable+" .contentTable");
    let div= document.createElement('div');
    div.className='row rowTable';
    let i=0;
    for (d of data){
        
        if (i==data.length-1) div.innerHTML+=`
        <div class="col-md-`+(12/data.length)+`" onclick="chooseBill('`+bid+`','`+(index-1)+`')">
            <span>`+d+`</span>
        </div>
        `
        else
        div.innerHTML+=`
        <div class="col-md-`+(12/data.length)+`">
            <span>`+d+`</span>
        </div>
        `
        i++;
    }
    table.appendChild(div);

}

var bills=[];
var btnStatus= document.querySelectorAll('.groupBtnStatus .btnStatus');
var currentStatus=0;
var viewBill=[];

function changeStatus(status){
    btnStatus[currentStatus].classList.remove("active");
    btnStatus[status].classList.add("active");
    currentStatus=status;
    if (bills.length>0){
        viewBill = bills.filter((b={status:any})=>b.status==status);
        let i=1;
        if (viewBill.length>0){
            document.querySelector("#tableProduct .contentTable").innerHTML='';
            for (let v of viewBill){
                addRowTable('tableProduct',[i,v.id,v.qty,v.value,statusToWord(v.status),'Xem chi tiết'],v.id,i++);
            }
        }
        else{
            document.querySelector("#tableProduct .contentTable").innerHTML='<h5 style="text-align:center">Chưa có đơn hàng</h5>';
        }
    }
    else document.querySelector("#tableProduct .contentTable").innerHTML='<h5 style="text-align:center;padding:10px 0;">Chưa có đơn hàng</h5>';
    
}


function setNumForBill(bills){
    let counts=[0,0,0,0,0,0];
    for (let b of bills){  
        counts[b.status]++;
    }
    let i=0;
    for (let btn of btnStatus){
        if (counts[i]>0)
        btn.querySelector('.count').innerHTML=counts[i];
        else btn.querySelector('.count').innerHTML='';
        i++;
    }
    changeStatus(0);
    
    
  
  }
  
  
  function statusToWord(s){

    switch(s){
        case '0':
            return 'Chờ xác nhận'
        case '1':
            return 'Đang đóng gói'
        case '2':
            return 'Đang giao'
        case '3':
            return 'Đã giao'
        case '4':
            return 'Đã hủy'
        case '5':
            return 'Trả hàng / Hoàn tiền'
        default:
            return 'Đang cập nhật'
    }
}

function convertProducts(pdts){
    let product=[];
    let products=pdts.split("||");
    for (let pdt of products){
        let p=pdt.split("//");
        // $id,$name,$price,$img,$qty
        product.push({
            id:p[0],
            name:p[1],
            price:p[2],
            img:p[3],
            qty:p[4],
        })  
    }
    return product;
    
    
    //console.log(product);
    //
    
    
  
  }

function chooseBill(bid,index){
    
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        let products=JSON.parse(this.responseText);
        renderDetailBill(index,products);
        changeForm(3);
      }
    xmlhttp.open("POST", "./assets/php/connectDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getDetailBill=" + bid);
    
}

var selectedBill,productsDetail;

function renderDetailBill(index,products){
    let bill=viewBill[index];
    selectedBill=bill;
    productsDetail=products;
    let form = document.querySelector('.detailBill');
    div='';
    
    for (let product of products){
        div+=`
        <div class="itemProduct">
            <div class="row">
                <img src="`+product.img+`" class="col-md-1" alt="">
                <div class="infoProduct col-md-8">
                    <span class="nameProduct">`+product.name+`</span>
                    <div style="display:flex">
                        <span class="qtyProduct" style="margin-right:20px">Đơn giá:   `+product.price+`</span>
                        <span class="qtyProduct">Số lượng:   `+product.qty+`</span>
                    </div>
                </div>
            </div>
        </div>
        `
    }
    nameLocation=locations.filter((l)=>l.lid==bill.lid);
    if (nameLocation.length>0) nameLocation=nameLocation[0].name;
    else nameLocation='';
    form.innerHTML=`
        <div class="hearderForm row" style="width:100%">
            <i class="fa-regular fa-left col-md-2" style="color: #9c8350;font-size: 1.3rem;cursor: pointer;" onclick="changeForm(2)"></i>
            <h4 class="col-md-10" id="titleDetailBill">MÃ HÓA ĐƠN `+selectedBill.id+`</h4>
        </div>
        <div class="infoCustomer">
            <div class="icon">
                <i class="fa-light fa-map-location-dot"></i>
            </div>
            <div class="content">
                <div style="display: flex;width:100%">
                    <strong id="nameCustomer">`+bill.name+`</strong>
                    <span id="phoneCustomer">`+bill.phone+`</span>
                </div>
                <div style="display: flex;width:100%">
                    <span id="addressCustomer">`+bill.address+`<br>`+nameLocation+`</span>
                </div>
                
            </div>
            
        </div>
        <div class="listProduct">
            <h4 style="font-size: 1.3rem;border-bottom: 2px solid #fff;padding-bottom: 10px;">DANH SÁCH SẢN PHẨM</h4>
            <div id="contentListProduct">
                `+
                div
                +`
            </div>
        </div>
        <div class="infoBill">
            <div class="block">
                <strong>Mã đơn hàng</strong>
                <strong>`+bill.id+`</strong>
            </div>
            <div class="block">
                <span>Đặt ngày</span>
                <span>`+bill.date+`</span>
            </div>
            <div class="block">
                <span>Đặt giao</span>
                <span>`+bill.dateShip+`</span>
            </div>
            <div class="block">
                <span>Đã thanh toán</span>
                <span>`+bill.datePaid+`</span>
            </div>
            <div class="block">
                <span>Phương thức</span>
                <span>`+bill.method+`</span>
            </div>
        </div>
        <div class="infoCostBill">
            <div class="block">
                <strong>Tạm tính</strong>
                <strong>`+formatNumber(bill.temp)+`</strong>
            </div>
            <div class="block">
                <span>Phí vận chuyển</span>
                <span>`+formatNumber(bill.feeTransport)+`</span>
            </div>
            <div class="block">
                <span>Tổng tiền</span>
                <span>`+formatNumber(bill.value)+`</span>
            </div>
        </div>`+
        ((bill.status<3)?
        `
        <div class="footerForm">
            <div class="btnCancelBill" onclick="newModal({content:'Bạn có chắc chắn muốn hủy đơn hàng ?',ok:'cancelBill()'})">
                <span>HỦY</span>
            </div>
        </div>
    `:``);
}

function cancelBill(){
    const dbParam = JSON.stringify({bid:selectedBill.id,status:4,products:productsDetail});
    console.log(productsDetail);
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        console.log(this.responseText);
        changeForm(2);
        toastnew('Đã hủy đơn hàng mã số '+selectedBill.id,'danger');
        
        }
    xmlhttp.open("POST", "./assets/php/connectDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("cancelBill=" + dbParam);
    
}
getLocation();

function getLocation(){
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        if (this.responseText){
            locations=JSON.parse(this.responseText);
            loadLoacation(locations);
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

// function updateLocation(cookie,value){
//     cookie.lid=value;
//     const dbParam = JSON.stringify(cookie);
//     const xmlhttp = new XMLHttpRequest();
//     // xmlhttp.onload = function() {
        
//     //     }
//     xmlhttp.open("POST", "./assets/php/connectUser.php");
//     xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
//     xmlhttp.send("updateLocation=" + dbParam);
// }


