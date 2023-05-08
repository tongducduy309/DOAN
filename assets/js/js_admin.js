var bills=[];
var btnStatus= document.querySelectorAll('.groupBtnStatus .btnStatus');
var currentStatus=0;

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
                addRowTable('tableProduct',{id:v.id,date:v.date,value:v.value,status:v.status},i++);
            }
        }
        else{
            document.querySelector("#tableProduct .contentTable").innerHTML='<h5 style="text-align:center">Chưa có đơn hàng</h5>';
        }
    }
    else document.querySelector("#tableProduct .contentTable").innerHTML='<h5 style="text-align:center;padding:10px 0;">Chưa có đơn hàng</h5>';
    
}

function addRowTable(idTable,data,index){
    let table = document.querySelector("#"+idTable+" .contentTable");
    let div= document.createElement('div');
    let div_1= document.createElement('div');
    let select = document.createElement('select');
    let status=['Chờ xác nhận','Đang đóng gói','Đang giao' ,'Đã giao' ,'Đã hủy','Trả hàng / Hoàn tiền' ]
    for (let i=0;i<status.length;i++)
    if (i==data.status) select.innerHTML+= '<option value="'+i+'" selected>'+status[i]+'</option>';
    else select.innerHTML+= '<option value="'+i+'">'+status[i]+'</option>';
    div_1.appendChild(select);
    div.className='row rowTable';
    div.innerHTML=`
        <div class="col-md-2">
            <span>`+index+`</span>
        </div>
        
        <div class="col-md-2">
            <span>`+data.id+`</span>
        </div>
        
        <div class="col-md-2">
            <span>`+data.date+`</span>
        </div>
        
        <div class="col-md-2">
            <span>`+data.value+`</span>
        </div>
        
        <div class="col-md-2">
            `+(div_1.innerHTML)+`
        </div>
        
        <div class="col-md-2" onclick="chooseBill('`+data.id+`',`+(index-1)+`)">
            <span>Xem chi tiết</span>
        </div>
    `
    table.appendChild(div);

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

function loadDataByForm(s){

    switch(s){
        
        case 0:
            loadManageBills();
            return 'QUẢN LÝ ĐƠN HÀNG';
            
        case 1:
            return 'QUẢN LÝ SẢN PHẨM'
        case 2:
            return 'QUẢN LÝ NGƯỜI DÙNG'
        case 3:
            return 'QUẢN LÝ NHÂN VIÊN'
        case 4:
            return 'CHI TIẾT ĐƠN HÀNG'
        case 5:
            return 'SỐ LIỆU THỐNG KÊ'
        default:
            return 'Đang cập nhật'
    }
}

var forms=document.querySelectorAll(".form");
var tabs=document.querySelectorAll(".buttonGroup .buttonTab");
var formCurrent=1;
changeForm(0);

function changeForm(index){
    if (formCurrent!=index){
        document.querySelector('.rightPage .titleHead').innerHTML=loadDataByForm(index);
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

function loadManageBills(){
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        // console.log(this.responseText);
        if (this.responseText)
        {
            bills=JSON.parse(this.responseText);
            let counts=[0,0,0,0,0,0];
        
            for (let b of bills) counts[b.status]++;
                
            
            let i=0;
            for (let btn of btnStatus){
                if (counts[i]>0)
                btn.querySelector('.count').innerHTML=counts[i];
                i++;
            }
            changeStatus(0);
        }
      }
    xmlhttp.open("POST", "./assets/php/adminDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getBill=1");
}


var viewBill=[];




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
        let products=convertProducts(this.responseText);
        console.log(products);
        renderDetailBill(index,products);
        changeForm(5);
      }
    xmlhttp.open("POST", "./assets/php/connectDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getDetailBill=" + bid);
    
}

function renderDetailBill(index,products){
    let bill=viewBill[index];
    console.log(bill);
    selectedBill=bill.id;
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
    form.innerHTML=`
        <div class="hearderForm row" style="width:100%">
            <i class="fa-regular fa-left col-md-2" style="color: #9c8350;font-size: 1.3rem;cursor: pointer;" onclick="changeForm(0)"></i>
            <h4 class="col-md-10" id="titleDetailBill">MÃ HÓA ĐƠN `+selectedBill+`</h4>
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
                    <span id="addressCustomer">`+bill.address+`</span>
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
        </div>`;
       
}

function cancelBill(){
    const dbParam = JSON.stringify({bid:selectedBill,status:4});
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        window.location.reload();
        }
    xmlhttp.open("POST", "./assets/php/connectDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("updateStatusBill=" + dbParam);
    
}

function formatNumber(n){
    var s=n+"",rs="";
    while (s.length>3){
        rs="."+s.substr(s.length-3,3)+rs;
        s=s.substring(0,s.length-3);
    }
    return s+rs;
  }
