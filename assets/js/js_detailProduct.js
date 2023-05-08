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
function loadProduct(pdt){
    let p=pdt.split("//");
    console.log(p);
    console.log(pdt);
        // $id,$name,$price,$percentSale,$img,$root,$qty,$status,$description,$descriptionShort,$cid,$type
    p[7]=statusToWord(p[7]);
    let product={
        id:p[0],
        name:p[1],
        price:p[2],
        percentSale:p[3],
        img:p[4],
        imgOther:splitString(p[12],','),
        root:p[5],
        qty:p[6],
        status:p[7],
        description:p[8],
        descriptionShort:p[9],
        cid:p[10]
        } 
    //
    console.log(product.imgOther);
    let imgOther='';
    for (let i=0;i<product.imgOther.length;i++) {
        if (i==0) imgOther='<img src="'+product.imgOther[i]+'" alt="" class="active">'
        else imgOther+='<img src="'+product.imgOther[i]+'" alt="">'
    }
    var view=document.getElementById('viewProduct');
    view.innerHTML=` <div class="previewProduct">
                
    <div class="img" style="position: relative;">
        <div class="tick_favorite">
            <i class="fa-light fa-heart"></i>
        </div>
        <img src="`+product.img+`" alt="">
    </div>
    <div class="imgOther">
        `+imgOther+`
    </div>
</div>
<div class="contents">
    <h3 id="nameproduct">`+product.name+`</h3>
    <div class="groupPrice">
        <h4 id="price">`+(product.price-product.price*product.percentSale/100)+`</h4>
        `+((product.percentSale>0)?(`<h5 id="cost">`+product.price+`</h5>`):``)+`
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
        <p class="content">`+product.status+`</p>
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
            <div class="btnSub col-md-2"><i class="fa-light fa-minus"></i></div>
            <input type="text" class="col-md-8" value="1">
            <div class="btnAdd col-md-2"><i class="fa-light fa-plus"></i></div>
        </div>
    </div>
    <div class="groupButton">
        <div class="buttonAddCart">
            Thêm vào giỏ hàng
        </div>
        <div class="buttonBuy">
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
</div>`
}