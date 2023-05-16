var bills=[];
var btnStatus= document.querySelectorAll('.groupBtnStatus .btnStatus');
var currentStatus=0;
var categories=[];
var modifiedProduct=null;
var optionDate=document.getElementById('optionDate');
var optionCategories=document.getElementById('optionCategoriesProduct');
var optionLocation=document.getElementById('optionLocation');
var locations=[],locationsAll=[];
getLocation();
getLocationAll();
getCategories();

optionDate.addEventListener("change",()=>{
    changeStatus(currentStatus);
})

optionLocation.addEventListener("change",()=>{
    changeStatus(currentStatus);
})

function equalDate(date_1,date_2){
    let s=date_1.split("-");
    let x=date_2.split(" ")[0].split("/");
    s=s.reverse();
    for (let i=0;i<3;i++){
        if (parseInt(s[i])!=parseInt(x[i])) return false;
    }
    return true;
}

function changeStatus(status){
    btnStatus[currentStatus+1].classList.remove("active");
    btnStatus[status+1].classList.add("active");
    //console.log(status);
    currentStatus=status;
    if (bills.length>0){
        if(status+1>0){
            viewBill = bills.filter((b={status:any})=>b.status==status);
        } else viewBill=bills;
            let date=optionDate.value;
            if (date) viewBill = viewBill.filter((b={date:any})=>equalDate(date,b.dateShip));
            let loca=optionLocation.value;
            if (loca!=-1) viewBill = viewBill.filter((b={lid:any})=>b.lid==loca);
            console.log(loca,viewBill);
        
        
        let i=1;
        if (viewBill.length>0){
            document.querySelector("#tableProduct .contentTable").innerHTML='';
            for (let v of viewBill){
                addRowTable('tableProduct',{id:v.id,date:v.date,value:v.value,status:v.status,name:v.name},i++);
            }
            
        }
        else{
            document.querySelector("#tableProduct .contentTable").innerHTML='<h5 style="text-align:center">Chưa có đơn hàng</h5>';
        }
        document.getElementById('amountOfProduct').innerHTML=viewBill.length;
        document.querySelectorAll("#tableProduct .contentTable select").forEach(el=>{
            el.addEventListener("change",()=>{
                updateStatusBill(el.id.replace('select',''),el.value);
            })
        }) 
    }
    else document.querySelector("#tableProduct .contentTable").innerHTML='<h5 style="text-align:center;padding:10px 0;">Chưa có đơn hàng</h5>';
    
}



function addRowTable(idTable,data,index){
    let table = document.querySelector("#"+idTable+" .contentTable");
    let div= document.createElement('div');
    let div_1= document.createElement('div');
    let select = document.createElement('select');
    select.id='select'+data.id;
    let status=['Chờ xác nhận','Đang đóng gói','Đang giao' ,'Đã giao' ,'Đã hủy','Trả hàng / Hoàn tiền' ]
    for (let i=0;i<status.length;i++)
    if (i==data.status) select.innerHTML+= '<option value="'+i+'" selected>'+status[i]+'</option>';
    else select.innerHTML+= '<option value="'+i+'">'+status[i]+'</option>';
    
    div_1.appendChild(select);

    div.className='row rowTable';
    div.innerHTML=`
        <div class="col-md-1">
            <span>`+index+`</span>
        </div>
        
        <div class="col-md-2">
            <span>`+data.id+`</span>
        </div>
        <div class="col-md-1">
            <span>`+data.name+`</span>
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
            loadManageWarehouse();
            return 'QUẢN LÝ SẢN PHẨM'
        case 2:
            getUsers();
            return 'QUẢN LÝ NGƯỜI DÙNG'
        case 3:
            return 'QUẢN LÝ NHÂN VIÊN'
        case 4:
            return 'SỐ LIỆU THỐNG KÊ'
        case 5:
            return 'CHI TIẾT ĐƠN HÀNG'    
        case 6:
            getCategoriesForForm('.view .addProduct',{
                img:'./assets/img/productExam.png',
                name:'',
                price:'',
                percentSale:'',
                qty:'',
                description:'',
                descriptionShort:'',
                functionSubmit:'addProduct()',
                cid:'',
                imgOther:[]
            });
            return 'THÊM SẢN PHẨM'   
        case 7:
            modifiedProduct['functionSubmit']='saveProduct()'
            getCategoriesForForm('.view .modifyProduct',modifiedProduct);
            return 'CHỈNH SỬA SẢN PHẨM' 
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
            let counts=[bills.length,0,0,0,0,0,0];
        
            for (let b of bills) counts[parseInt(b.status)+1]++;
            
            let i=0;
            for (let btn of btnStatus){
                if (counts[i]>0)
                btn.querySelector('.count').innerHTML=counts[i];
                i++;
            }
            changeStatus(-1);
        }
      }
    xmlhttp.open("POST", "./assets/php/adminDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getBill=1");
}

function loadManageWarehouse(){
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        if (this.responseText)
        {
            products=JSON.parse(this.responseText);
            renderFormWarehouse(products);
        }
      }
    xmlhttp.open("POST", "./assets/php/adminDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getProduct=1");
}


var viewBill=[];


function chooseBill(bid,index){
    
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        if (this.responseText){
            let products=JSON.parse(this.responseText);
            renderDetailBill(index,products);
            changeForm(5);
            let select=document.querySelector(".detailBill select");
            select.addEventListener("change",()=>{
                updateStatusBill(select.id.replace('selectDetail',''),select.value);
            })
        }
      }
    xmlhttp.open("POST", "./assets/php/connectDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getDetailBill=" + bid);
    
}

function renderDetailBill(index,products){
    let bill=viewBill[index];
    selectedBill=bill.id;
    let form = document.querySelector('.detailBill');
    div='';
    let div_1= document.createElement('div');
    let select = document.createElement('select');
    select.id='selectDetail'+bill.id;
    let status=['Chờ xác nhận','Đang đóng gói','Đang giao' ,'Đã giao' ,'Đã hủy','Trả hàng / Hoàn tiền' ]
    for (let i=0;i<status.length;i++)
    if (i==bill.status) select.innerHTML+= '<option value="'+i+'" selected>'+status[i]+'</option>';
    else select.innerHTML+= '<option value="'+i+'">'+status[i]+'</option>';
    
    div_1.appendChild(select);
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
    console.log(locationsAll,bill.lid);
    nameLocation=locationsAll.filter((l)=>l.lid==bill.lid);
    if (nameLocation.length>0) nameLocation=nameLocation[0].name;
    else nameLocation='';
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
                <span>Đặt ngày</span>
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
        </div>
        <div class="footerForm">
            `+div_1.innerHTML+`
        </div>
        `;
        
}





function renderFormInfoProduct(name,data){
    pathImg=['','','',''];
    names=['','','',''];
    let form = document.querySelector(name);
    div='';
    let div_1= document.createElement('div');
    let select = document.createElement('select');
    select.className='selectCategory';
    for (let i=0;i<categories.length;i++)
    if (data.cid==categories[i].cid) select.innerHTML+= '<option value="'+categories[i].cid+'" selected>'+categories[i].name+'</option>';
    else select.innerHTML+= '<option value="'+categories[i].cid+'">'+categories[i].name+'</option>';
    
    div_1.appendChild(select);

    let imgOther=document.createElement('div');
    for (let i=1;i<data.imgOther.length;i++){
        imgOther.innerHTML+=`
        <div class="imgOtherInfoProduct">
                    <img src="`+data.imgOther[i].img+`" alt="Ảnh" class="imgProduct" onclick="openBrowser(`+i+`)">
                    <input type="file" name="file" id="chooseImage_`+i+`" style="display:none;"/>
                    <span style="margin-top:10px;">Ảnh mô tả</span>
                </div>
        `
        pathImg[i]=data.imgOther[i].img;
        names[i]='pic.png';
    }
    let er=data.imgOther.length;
    if (er==0) er++;
    for (let i=0;i<=3-er;i++){
        imgOther.innerHTML+=`
        <div class="imgOtherInfoProduct">
                    <img src="./assets/img/productExamOther.png" alt="Ảnh" class="imgProduct" onclick="openBrowser(`+(i+er)+`)">
                    <input type="file" name="file" id="chooseImage_`+(i+er)+`" style="display:none;"/>
                    <span style="margin-top:10px;">Ảnh mô tả</span>
                </div>
        `
       // pathImg[i]=data.imgOther[i].img;
    }
    pathImg[0]=data.img;
    names[0]='pic.png';
    console.log(names);
    console.log(pathImg);
    
    form.innerHTML=`
        <div class="groupImageInfoProduct">
            <div class="imgInfoProduct">
                <img src="`+data.img+`" alt="Ảnh" class="imgProduct">
                <input type="file" name="file" id="chooseImage_0" style="display:none;"/>
                <span style="margin-top:10px;">Ảnh chính</span>
                <div class="btnChooseImg" onclick="openBrowser(0)">Tải ảnh lên</div>
            </div>
            <div style="display:flex;justify-content: center;" >
                
                `+imgOther.innerHTML+`
            </div>
        </div>
        <div class="row">
            <div class="contentTab col-md-5">
                <span>Tên sản phẩm</span>
                <input type="text" value="`+data.name+`">
            </div>
            <div class="contentTab col-md-5">
                <span>Danh mục</span>
                `+div_1.innerHTML+`
            </div>
        </div>
        <div class="contentTab">
            <span>Đơn giá</span>
            <input type="text" value="`+data.price+`">
        </div>
        <div class="contentTab">
            <span>Giá giảm (%)</span>
            <input type="text" value="`+data.percentSale+`">
        </div>
        <div class="contentTab">
            <span>Số lượng</span>
            <input type="text" value="`+data.qty+`">
        </div>
        <div class="contentTab">
            <span>Mô tả</span>
            <textarea type="text">`+data.description.replaceAll('<br>','\n')+`</textarea>
        </div>
        <div class="contentTab">
            <span>Mô tả ngắn</span>
            <textarea type="text">`+data.descriptionShort+`</textarea>
        </div>
        <div class="footerForm">
            <div class="submitForm" onclick="`+data.functionSubmit+`">Hoàn tất</div>
        </div>
        `;
        
}

function filter(){
    let optionStatus=document.getElementById('optionStatusProducts');
    let optionCategory=document.getElementById('optionCategoriesProduct');
    let productView=products;
    if (optionStatus.value>0)
    productView=productView.filter((p)=>p.status==2-optionStatus.value+1);
    if (optionCategory.value>0)
    productView=productView.filter((p)=>p.cid==optionCategory.value);
    
    renderFormWarehouse(productView);
    

}


function renderFormWarehouse(products){
    
    let list = document.querySelector('.view .wareHouse #contentListProduct');
    list.innerHTML='';
    for (let product of products){
        let status='';
        switch(product.status){
            case '0':
                status= 'Hết hàng';
                break;
            case '1':
                status= 'Sắp hết hàng';
                break;
            case '2':
                status= 'Còn hàng';
                break;
            default:
                status= 'Đang cập nhật'
        }
        // var image = new Image();
        // // 
        // //var item_image = product.img.replace(/^data:image\/(png|jpg);base64,/, "") ; 
        // image.src=product.img;
        // let div = document.createElement('div');
        // div.appendChild(image)
        
        
        list.innerHTML+=`
        <div class="itemProduct">
            <div class="row">
            <img src="`+product.img+`" class="col-md-1" alt="">
                <div class="infoProduct col-md-8">
                    <div style="display:flex">
                        <span class="nameProduct">`+product.name+`</span>
                        <span class="idProduct">`+product.id+`</span>
                    </div>
                    <div style="display:flex">
                        <span class="priceProduct" style="margin-right:20px;">Đơn giá:   `+product.price+`</span>
                        <span class="costProduct" style="margin-right:20px;">Giảm giá:   `+product.percentSale+`%</span>
                    </div>
                    <div style="display:flex">
                        <span class="qtyProduct" style="margin-right:20px;">Số lượng:   `+product.qty+`</span>
                        <label class="switch" >
                            <input class="checkHide" type="checkbox" `+((product.hide==1)?``:`checked`)+` >
                            <span class="slider round"></span>
                        </label>
                        <span style="margin-left:10px;" class="statusHide">`+((product.hide==1)?`Sản phẩm đang bị ẩn`:`Sản phẩm đang công khai`)+`</span>
                    </div>
                </div>
                <div class="option col-md-3">
                    <div style="display: flex;flex-direction: column;align-items: flex-end;justify-content: space-between;">
                        <div>
                            <i class="fa-regular fa-pen" style="font-size:1.8rem;cursor: pointer;color:rgb(54, 162, 235);" onclick='modify(`+(JSON.stringify(product))+`)'></i>
                            <i class="fa-light fa-trash-can" style="font-size:1.8rem;cursor: pointer;color:rgb(255, 99, 132);margin-left:10px;" onclick="deleteQues('`+product.id+`')"></i>
                        </div>
                        <div class="statusProduct">`+status+`</div>
                        <div class="categoryProduct">CH</div>
                    </div>

                </div>
            </div>
        </div>
        `
        
    }
    document.getElementById('amountOfProductWarehouse').innerHTML=products.length;
    //console.log(products.length);
    let hides=document.querySelectorAll('.statusHide');
    list.querySelectorAll('.checkHide').forEach((el,index)=>{
        el.addEventListener('change',(event)=>{
            let status=(!event.target.checked)?1:0;
            if (status==1){
                hides[index].innerHTML='Sản phẩm đang bị ẩn'
            }
            else hides[index].innerHTML='Sản phẩm đang công khai'
            updateStatusHide(products[index].id,status);
            
        })
    })
    
        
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

function deleteQues(id){
    newModal({content:"Bạn có muốn xóa sản phẩm không?",ok:"removeProduct('"+id+"')"});
}

function removeProduct(id){
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        console.log(this.responseText);
        if (this.responseText){
            loadDataByForm(1);
            toastnew('Đã xóa thành công 1 sản phẩm','success');
        }
        else toastnew('Đã xóa sản phẩm thất bại','danger');
        
      }
    xmlhttp.open("POST", "./assets/php/adminDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("removeProduct=" + id);
}

function modify(product){
    modifiedProduct=product;
    changeForm(7);
}

function formatNumber(n){
    var s=n+"",rs="";
    while (s.length>3){
        rs="."+s.substr(s.length-3,3)+rs;
        s=s.substring(0,s.length-3);
    }
    return s+rs;
  }

  function updateStatusBill(bid,status){
    console.log(bid,status);
    const dbParam = JSON.stringify({bid:bid,status:status});
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        window.location.reload();
        }
    xmlhttp.open("POST", "./assets/php/connectDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("updateStatusBill=" + dbParam);
    
}

function logout(){
    document.cookie =  'kdksid=;expires=Thu, 01 Jan 1970 00:00:01 GMT;';
    window.location="./loginAdmin.php";
}
var pathImg=['','','',''];
var names=['','','',''];

function openBrowser(index){
    let inputFile=document.getElementById('chooseImage_'+index);
    let img = document.querySelectorAll('.groupImageInfoProduct img');
    console.log(img);
    inputFile.click();
    inputFile.addEventListener('change', function(event) {
        if (this.files && this.files[0]) {
            
            img[index].onload = () => {
                URL.revokeObjectURL(img[index].src);  // no longer needed, free memory
            }
  
            img[index].src = URL.createObjectURL(this.files[0]);
            names[index]=this.files[0]['name'];
            //pathImg[index]=event.target.value;
            var fReader = new FileReader();
            fReader.readAsDataURL(this.files[0]);
            fReader.onloadend = function(event){
                //pathImg=event.target.result;
                pathImg[index] = event.target.result.replace(/[\r\n]/gm, '');
                
            }
            
        }
    });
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
    let d=[date.getDate(),date.getMonth(),(date.getFullYear()+"").slice(2,4),date.getHours(),date.getMinutes(),date.getSeconds(),date.getMilliseconds()];
    let n=[2,2,2,2,2,2,4];
    let id='#';
    for (let i=0;i<d.length;i++) id+=formatEncode(d[i],n[i]);
    return id;
}

function getCategoriesForForm(name,data){
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        if (this.responseText)
        {
            categories= JSON.parse(this.responseText);
            if (name=='.view .modifyProduct') 
            getImageOther(name,data);
            else renderFormInfoProduct(name,data)

        }
      }
    xmlhttp.open("POST", "./assets/php/adminDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getCategory=1");
}

function getImageOther(name,data){
   // console.log(data.id);
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        console.log(this.responseText);
        if (this.responseText)
        {
            let imgOther= JSON.parse(this.responseText);
            data['imgOther']=imgOther;
            

        }
        renderFormInfoProduct(name,data);
      }
    xmlhttp.open("POST", "./assets/php/adminDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getImageOther="+data.id);
}

function addProduct(){
    let inputs=document.querySelectorAll('.addProduct .contentTab input');
    let texts=document.querySelectorAll('.addProduct .contentTab textarea');
    let select=document.querySelector('.addProduct .contentTab select');
    names=names.filter(name=>name!='');
    pathImg=pathImg.filter(path=>path!='');
    

    let status=0;
    if (inputs[3].value==0) status=0;
    else
    if (inputs[3].value<20) status=1;
    if (inputs[3].value>=20) status=2;
    console.log(names);
    console.log(pathImg);
    const dbParam = JSON.stringify({
        id:createID(),
        name:inputs[0].value,
        price:inputs[1].value,
        percentSale:inputs[2].value,
        qty:inputs[3].value,
        description:texts[0].value.replace(/\n.*$/,"<br>"),
        descriptionShort:texts[1].value.replace(/\n.*$/,"<br>"),
        cid:select.value,
        status:status,
        img:names,
        path:pathImg,
        root:'Đang cập nhật'

    });
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        console.log(this.responseText);
        if (this.responseText){
            changeForm(1);
            toastnew('Đã thêm thành công 1 sản phẩm','success');
        }
        else toastnew('Đã thêm sản phẩm thất bại','danger');
      }
    xmlhttp.open("POST", "./assets/php/adminDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send('addProduct='+dbParam);
}

function saveProduct(){
    let inputs=document.querySelectorAll('.modifyProduct .contentTab input');
    let texts=document.querySelectorAll('.modifyProduct .contentTab textarea');
    let select=document.querySelector('.modifyProduct .contentTab select');
    let status=0;
    if (inputs[3].value==0) status=0;
    else
    if (inputs[3].value<20) status=1;
    if (inputs[3].value>=20) status=2;
    names=names.filter(name=>name!='');
    pathImg=pathImg.filter(path=>path!='');
    console.log(pathImg);
    console.log(names);
    //console.log(modifiedProduct.id);
    const dbParam = JSON.stringify({
        id:modifiedProduct.id,
        name:inputs[0].value,
        price:inputs[1].value,
        percentSale:inputs[2].value,
        qty:inputs[3].value,
        description:texts[0].value.replace(/[\r\n]/gm, '<br>'),
        descriptionShort:texts[1].value.replace(/[\r\n]/gm, '<br>'),
        cid:select.value,
        status:status,
        img:names,
        path:pathImg,
        root:'Đang cập nhật',
        type:modifiedProduct.type

    });
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        console.log(this.responseText);
        if (this.responseText){
            changeForm(1);
            toastnew('Đã cập nhật thành công 1 sản phẩm','info');
        }
        else toastnew('Đã cập nhật sản phẩm thất bại','warning');
      }
    xmlhttp.open("POST", "./assets/php/adminDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("saveProduct=" + dbParam);
}

function getUsers(){
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        if (this.responseText)
        {
            let users= JSON.parse(this.responseText);
            
            renderUsers(users);

        }
      }
    xmlhttp.open("POST", "./assets/php/adminDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getUser=1");
}

function renderUsers(users){
    document.getElementById("manageCustomer-body").innerHTML="";
    let lock=0;
    for (let user of users) {
        if (user.status==0) lock++;
        account(user);
    }
    document.getElementById("amountOfAccount").innerHTML=users.length;
    document.getElementById("amountunlockedAccount").innerHTML=users.length-lock;
    document.getElementById("amountlockedAccount").innerHTML=lock;
}

function account(data)
{

    var account=document.createElement('div');
    account.classList.add("account");
    account.innerHTML=`
    <span class="idAccount">`+data.uid+`</span>
    <span class="nameAccount">`+data.name+`</span>
    <span class="phoneAccount">`+data.phone+`</span>
    <span class="emailAccount">`+data.email+`</span>
    <span class="usernameAccount">`+data.username+`</span>
    <span class="passwordAccount">`+data.password+`</span>
    <div class="statusAccount">`+
    ((data.status==1)?`<i class="fa-regular fa-lock" onclick="updateStatusUser(`+data.uid+`,0)"></i>`:`<i class="fa-regular fa-unlock" onclick="updateStatusUser(`+data.uid+`,1)"></i>`)+`
    </div>`

    document.getElementById("manageCustomer-body").appendChild(account);
    return account;
}

function updateStatusUser(uid,status){
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        if (this.responseText)
        {
            console.log(this.responseText);
            getUsers();

        }
      }
    xmlhttp.open("POST", "./assets/php/adminDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("updateStatusUser="+(JSON.stringify({uid:uid,status:status})));
}

function getLocation(){
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        console.log(this.responseText);
        if (this.responseText)
        {
            locations=JSON.parse(this.responseText);
            optionLocation.innerHTML='<option value="-1">Tất cả khu vực</option>'
            for (let l of locations)
            optionLocation.innerHTML+='<option value="'+l.lid+'">'+l.name+'</option>'

        }
      }
    xmlhttp.open("POST", "./assets/php/adminDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getLocation=1");
}

function getLocationAll(){
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        console.log(this.responseText);
        if (this.responseText)
        {
            locationsAll=JSON.parse(this.responseText);

        }
      }
    xmlhttp.open("POST", "./assets/php/connectDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getLocation=1");
}

function getCategories(){
    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        if (this.responseText)
        {
            const categories=JSON.parse(this.responseText);
            optionCategories.innerHTML='<option value="-1">Tất cả danh mục</option>'
            for (let c of categories)
            optionCategories.innerHTML+='<option value="'+c.cid+'">'+c.name+'</option>'

        }
      }
    xmlhttp.open("POST", "./assets/php/adminDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("getCategoriesProduct=1");
}

function updateStatusHide(pid,status){
    const dbParam=JSON.stringify({pid:pid,status:status});

    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        if (this.responseText)
        {
            console.log(this.responseText);
        }
      }
    xmlhttp.open("POST", "./assets/php/adminDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("updateStatusHide="+dbParam);
}

function toastnew(content,type){
    document.querySelector(".toastnew").innerHTML=`<div class="alert alert-`+type+`" role="alert">
                <i class="bi bi-check-circle-fill" role="img" aria-label="Success:"></i> `+content+`
                </div>`;
    setTimeout(()=>{
        document.querySelector(".toastnew").innerHTML='';
    },3000)
}

