
var product=[],view,indexCurrent=1,totalPage=1;
var page=document.querySelectorAll('.pagination .groupPage .page');
var btnNextPage=document.querySelector('.pagination .next');
var btnPreviousPage=document.querySelector('.pagination .previous');
var categories = [],prices=null,roots=[],sort=null,key='all',priceCustom=false;

function convertProducts(pdts){
    //console.log(pdts);
    
    let products=pdts.split("||");
    for (let pdt of products){
        let p=pdt.split("//");
        // $id,$name,$price,$percentSale,$img,$root,$qty,$status,$description,$descriptionShort,$cid,$type
        product.push({
            id:p[0],
            name:p[1],
            price:p[2],
            percentSale:p[3],
            img:p[4],
            qty:p[6],
            cid:p[10]
        })  
    }
    
    
    //console.log(product);
    //
    
    
  
  }

  function setViewIndex(index){
    setView(product,index);
  }

  function goPage(s){
    window.location=s;
  }
  
var countProduct=document.getElementById("countProduct");
function setView(product,index){
    let count=0;
    var list=document.getElementById('listProduct');
    list.innerHTML='';
    if (product.length>12)
    totalPage=parseInt(product.length/12);
    else totalPage=1;
    
    for (let i = index*12-12; i < index*12; i += 3) {
        var arr= product.slice(i, i + 3);
        if (arr.length>0){
            var row=document.createElement('div');
            row.classList.add('row');
            for (let j = 0; j < arr.length; j++){
                count++;
                row.innerHTML+= `
                <div class="item col-md-4" onclick="goPage('./detailProduct.php?pid=`+arr[j].id+`')">
                    <img src="`+arr[j].img+`" alt="SP">
                    <div class="name"><span>`+arr[j].name+`</span></div>
                    <div class="groupPrice">
                        <h4 class="price">`+(arr[j].price-arr[j].price*arr[j].percentSale/100)+`</h4>
                        `+((arr[j].percentSale>0)?(`<h5 class="cost">`+arr[j].price+`</h5>`):``)+`
                    </div>
                    <div class="btnAddToCart">
                    <i class="fa-solid fa-gear"></i> Thêm vào giỏ
                    </div>
                </div>
                `
            }
            list.appendChild(row);
        }
      }
    if ( list.innerHTML=='') list.innerHTML='<h5 style="text-align: center;">Không tìm thấy kết quả</h5>';
    countProduct.innerHTML=count;
    let groupPage= document.getElementById("groupPage");
    groupPage.innerHTML='';
    for (let i=1;i<=totalPage;i++) groupPage.innerHTML+='<div class="page btnP active" onclick="goPageInPagination('+i+')"><span>1</span></div>';
    checkActiveBtnPagiantion();
}

function pushFilter(){
    
    categories = [];
    roots=[];
    sort=null;
    var inputsCategory = document.querySelectorAll('input[name=category]:checked')
    if(!priceCustom)prices = document.querySelector('input[name=price]:checked').value;
    sort = document.querySelector('input[name=sort]:checked').value;
    for (var i = 0; i < inputsCategory.length; i++) {
    categories.push(inputsCategory[i].value)
    }

      
  
    var filter='';
    if (categories.length>0) filter="cid="+categories;
    if (categories.length>0)filter+='&';
    if (prices!=null) filter+="prices="+prices;
    if (prices!=null)filter+='&';
    if (sort!=null) filter+="sort="+sort;
    window.history.pushState({"html":"allProducts.php","pageTitle":""},"", "./allProducts.php?"+filter);
    getFilter();
}

function findInArray(array,key){
    for (arr of array) 
    if (arr==key) return true;
    return false;
}
function compare(s,n){
   
    let x=s.substring(0,2);
    s=s.substr(2);
    switch(x){
        case '<=': 
            return n<=parseInt(s);
        case '>=': 
            return n>=parseInt(s);
        case '>>': 
            return n>parseInt(s);    
        case '<<': 
            return n<parseInt(s);

    }
}
function comparePrice(s,price){
    let k=s.split("and");
    if (k.length==1){
        return compare(k[0]+"",price);
    }
    else {
        return compare(k[0]+"",price)&&compare(k[1]+"",price);
    }
}
function getFilter(){
    var view;
    if (key!='all') view =product.filter((p={id:String,name:String})=>p.id.toUpperCase().indexOf(key.toUpperCase())>-1||p.name.toUpperCase().indexOf(key.toUpperCase())>-1);
    else view=product;
    if (categories.length>0) view =product.filter((p={cid:String})=>findInArray(categories,p.cid));
    if (prices!=null && prices!='all') view =view.filter((p={price:String})=>comparePrice(prices,p.price));
    switch (sort){
        case 'asc':
            view.sort(function(a, b){
                let x = a.price-a.price*a.percentSale/100;
                let y = b.price-b.price*b.percentSale/100;
                if (x < y) {return -1;}
                if (x > y) {return 1;}
                return 0;});
            break;
        case 'desc':
            view.sort(function(a, b){
                let x = a.price-a.price*a.percentSale/100;
                let y = b.price-b.price*b.percentSale/100;
                if (x < y) {return 1;}
                if (x > y) {return -1;}
                return 0;});
            break;
    }
    setView(view,indexCurrent);

}

function loadProductFromFilter(k,cids,ps,s){
   
    if (cids!='none')
    {
        categories=cids.split(",");
        let inputsCategory = document.querySelectorAll('input[name=category]');
        for (let input of inputsCategory){
            if (findInArray(categories,input.value)) input.checked=true;
        }
    }
    else categories=[];
    key=k;
    prices=ps;
    sort=s;
    let inputsPrices = document.querySelectorAll('input[name=price]');
    for (let input of inputsPrices){
        if (prices==input.value) input.checked=true;
    }
    let inputsSort = document.querySelectorAll('input[name=sort]');
    for (let input of inputsSort){
        if (sort==input.value) input.checked=true;
    }
    getFilter();
}

function cleanKey(){
    document.getElementById("keySearch").value="";
    document.getElementById("keywordBox").classList.remove('show');
    key='';
    pushFilter();
}



function checkActiveBtnPagiantion(){
    if (indexCurrent==1) {
        btnPreviousPage.style.backgroundColor='transparent';
        btnPreviousPage.style.color='#5b5b5e';
        btnPreviousPage.style.fontSize='0.8rem';
    }
    else{
        btnPreviousPage.style.backgroundColor='#f3f5f7';
        btnPreviousPage.style.color='#000';
        btnPreviousPage.style.fontSize='1rem';
    }
    if (indexCurrent==totalPage) {
        btnNextPage.style.backgroundColor='transparent';
        btnNextPage.style.color='#5b5b5e';
        btnNextPage.style.fontSize='0.8rem';
    }else{
        btnNextPage.style.backgroundColor='#f3f5f7';
        btnNextPage.style.color='#000';
        btnNextPage.style.fontSize='1rem';
    }
}
function goPageInPagination(index){
    indexCurrent=index;
    getFilter();
    checkActiveBtnPagiantion();
    page.forEach((item, key) => {
        item.classList.remove('active');
        if (key == index-1) {
          item.classList.add('active');
        }
      });
    
}

function nextPage(){
    if (indexCurrent<totalPage){
        goPageInPagination(indexCurrent+1);
    }
    
}

function previousPage(){
    if (indexCurrent>1){
        goPageInPagination(indexCurrent-1);
    }
    
}

var groupInputPrice=document.querySelectorAll('.groupInputPrice input');

function filterPriceInput(){
    let in_1=groupInputPrice[0].value.trim(),in_2=groupInputPrice[1].value.trim();
    if (in_1!=''&&in_2!='') 
    {
        prices='>='+in_1+'and<='+in_2;
        priceCustom=true;
        pushFilter();
    }
    
}