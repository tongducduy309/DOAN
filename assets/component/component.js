
var head = document.getElementsByTagName('head')[0];
 
        // Create new link Element
        var link = document.createElement('link');
 
        // set the attributes for link element
        link.rel = 'stylesheet';
     
        link.type = 'text/css';
     
        link.href = './assets/component/style_component.css';
 
        // Append link element to HTML head
        head.appendChild(link);

const { createApp } = Vue

  // createApp({
    
  //   data() {
  //     return {
  //       message: 'Header!',
  //       count:0
  //     }
  //   },
  //   template: `
  //   <button @click="count++">
  //     You clicked me {{ count }} times.
  //   </button>`
  // }).mount('#head')
  
  createApp({
    components:{
      
      Slogan:{
        template:`
        <span class="slogan" :style="{'--slogan-time':((time/2)/1000)+'s'}">{{content[this.index]}}</span>
          
          `,
        data:function(){
          return{
            index:0
          }
        },
        props:{
          content:{
            type:Array,
            default:["Stationery lựa chọn số 1 cho bạn - Hãy đến với chúng tôi","Stationery lựa chọn số 1 cho bạn"]
          },
          time:{
            type:Number,
            default:5000
          }
        },
        
        methods:{
          timeChanges:function(){
            setInterval(function(){
              this.index++;
              if (this.index==this.content.length) this.index =0;
              
          }.bind(this), this.time);
          }
          
        },
        mounted : function(){

          this.timeChanges()     
      },
      },
      HeaderComponent:{
        template:`
        <div id="header" >

      <div class="header_container" style="display: flex;align-items: center;">
        <div class="header_container_left" style="padding: 20px 0;">
          <a :href="links.home"><img src="./assets/img/logo.webp" alt="Logo"></a>
        </div>
        <div class="header_container_middle">
            <div class="searchInput">
              <input type="text" placeholder="Tìm kiếm..." v-model="keySearch">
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
            <a :href="links.favorites"><i class="bi bi-suit-heart"></i></a>
            <i class="bi bi-basket2" type="button" data-bs-toggle="offcanvas" data-bs-target="#drawerCart" aria-controls="drawerCart"></i>
            <a :href="links.favorites"><i class="bi bi-person"></i></a>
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
                <div v-for="item in items" class="list_menu-column">
                  <a :href="item.href">{{item.category}}</a>
                  <ul>
                    <li v-for="product in item.products"><a :href="product.href">{{product.name}}</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="header_menu_middle">
        <span class="slogan" :style="{'--slogan-time':((time/2)/1000)+'s'}">{{content[this.index]}}</span>
        </div>
        <div class="header_menu_right" style="padding-right: 50px;">
          <div class="groupMenu">
            <div class="menu-item" >
              <i class="bi bi-fire"></i>
              <a :href="links.saleoff">Khuyến mãi</a>
            </div>
            <div class="menu-item" >
              <i class="bi bi-shield-fill-check"></i>
              <a :href="links.service">Dịch vụ</a>
            </div>
            <div class="menu-item" >
              <i class="bi bi-megaphone-fill"></i>
              <a :href="links.news">Tin tức</a>
            </div>
            <div class="menu-item" >
              <i class="bi bi-telephone-fill"></i>
              <a :href="links.contact">Liên hệ</a>
            </div>
          </div>
        </div>
      </div>
      <div class="offcanvas offcanvas-end" data-bs-scroll="true" tabindex="-1" id="drawerCart" aria-labelledby="offcanvasWithBothOptionsLabel">
      
        <div class="offcanvas-header">
          <h4 class="offcanvas-title" id="offcanvasWithBothOptionsLabel" style="color: #222222;font-size: 16px;font-weight: 600;">GIỎ HÀNG</h4>
          <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"  @click="isVisibleCart=false"></button>
        </div>
        <div class="offcanvas-body">
          <div class="list_products">
            <div class="product-item" v-for="product in products">
              <img :src="product.img" alt="">
              <div class="product-item-content">
                <a href="" class="name">{{product.name}}</a>
                <div style="display: flex;justify-content: space-between;">
                  <span>Số lượng:</span>
                  <span class="price">{{product.price}}</span>
                </div>
                <div style="display: flex;justify-content: space-between;">
                  <div class="counting-number" style="display: flex;justify-content: space-between;width: 40%;">
                    <div class="buttonAdd" @click="buttonAdd(product);">
                      <span>+</span>
                    </div>
                    <input type="text" v-model="product.qty">
                    <div class="buttonSub">
                      <span @click="buttonSub(product);">-</span>
                    </div>
                  </div>
                  <span class="buttonDelete">XÓA</span>
                </div>
              </div>
            </div>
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
      `,
        props:{
          content:{
            type:Array,
            default:["Stationery lựa chọn số 1 cho bạn - Hãy đến với chúng tôi","Stationery lựa chọn số 1 cho bạn"]
          },
          time:{
            type:Number,
            default:5000
          },
          path:{
            type:String,
            default:""
          },
          items:{
            type:Array,
            default:
              [
                {
                  category:'VPP Học sinh',
                  href:'#',
                  products:[
                    {
                      name:'Vở',
                      href:'#'
                    }
                  ]
                },
                {
                  category:'VPP Văn phòng',
                  href:'#',
                  products:[
                    {
                      name:'Vở',
                      href:'#'
                    }
                  ]
                },
                {
                  category:'Dụng cụ vẽ',
                  href:'#',
                  products:[
                    {
                      name:'Vở',
                      href:'#'
                    }
                  ]
                },
                {
                  category:'Bút viết',
                  href:'#',
                  products:[
                    {
                      name:'Vở',
                      href:'#'
                    }
                  ]
                },
                {
                  category:'Sản phẩm về giấy',
                  href:'#',
                  products:[
                    {
                      name:'Vở',
                      href:'#'
                    }
                  ]
                }
  
              ]
          },
          products:{
            type:Array,
            default:[
              {
                name:"Màu Sắc Bút Đánh Dấu Hai Đầu Màu Graffiti Dành Cho Học Sinh",
                img:"./assets/img/logo.webp",
                price:40000,
                qty:1
              }
            ]
          }
        },
        data:function(){
          return{
            // path:this.path,
            keySearch:'',
            isVisibleCart:false,
            index:0,
            links:{
              home:this.path+'./index.html',
              saleoff:this.path+'./contact.html',
              service:this.path+'./contact.html',
              news:this.path+'./news.html',
              contact:this.path+'./contact.html',
              favorites:this.path+'./children/header/favorites.html'
            }
          }
        },
        methods:{
          timeChanges:function(){
            setInterval(function(){
              this.index++;
              if (this.index==this.content.length) this.index =0;
              
          }.bind(this), this.time);
          },
          searchKey(key){
            console.log(key);
          },
          buttonAdd(product){
            console.log(product.qty);
            product.qty++;
            console.log(product.qty);
          },
          buttonSub(product){
            if (product.qty>1)
              product.qty--;
          }
          
          
        },
        mounted : function(){

          this.timeChanges()     
      },
      }

      ,FooterComponent:{
        template:`
        <div id="footer">
      <div class="footer_container">
        <div style="width: 90%;">
          <div style="width: 100%;border-bottom: 1px solid #c4c4c4;margin-bottom: 20px;">
            <div class="row">
              <div class="col-md-4">
                <img src="./assets/img/logo.webp" alt="" style="width: 100%;margin-bottom: 50px;">
                <div style="display: flex; justify-content: left;margin-bottom: 20px;">
                  <i class="fa-solid fa-location-dot" style="color:#9c8350;"></i>
                  <span><strong>Trụ sở:</strong> Tầng 6 - Tòa nhà Ladeco - 266 Đội Cấn Phường Liễu Giai - Quận Ba Đình - TP Hà Nội</span>
                </div>
                <div style="display: flex; justify-content: left;margin-bottom: 20px;">
                  <i class="fa-regular fa-headset" style="color:#9c8350;"></i>
                  <span><strong>Tổng đài: </strong>19006750</span>
                </div>
                <div style="display: flex; justify-content: left;margin-bottom: 20px;">
                  <i class="fa-solid fa-envelope" style="color:#9c8350;"></i>
                  <span><strong>Email: </strong>support@stationery.vn</span>
                </div>
              </div>
              <div class="col-md-8" style="padding-left: 80px;">
                <div class="row">
                  <div class="col-md-4 footer-column">
                    <span class="title">TÌM HIỂU THÊM</span>
                    <a :href="links.home">Trang chủ</a>
                    <a :href="links.aboutUs">Giới thiệu</a>
                    <a :href="links.allProducts">Sản phẩm</a>
                    <a :href="links.news">Tin tức</a>
                  </div>
                  <div class="col-md-4 footer-column">
                    <span class="title">HỖ TRỢ KHÁCH HÀNG</span>
                    <a :href="links.contact">Liên hệ</a>
                  </div>
                  <div class="col-md-4 footer-column">
                    <span class="title">THEO DÕI CHÚNG TÔI</span>
                    <div style="display: flex;justify-content: space-around;">
                      <a href=""><i class="fa-brands fa-facebook" style="font-size: 30px;color: #9c8350;"></i></a>
                      <a href=""><i class="fa-brands fa-twitter" style="font-size: 30px;color: #9c8350;"></i></a>
                      <a href=""><i class="fa-brands fa-instagram" style="font-size: 30px;color: #9c8350;"></i></a>
                      <a href=""><i class="fa-brands fa-youtube" style="font-size: 30px;color: #9c8350;"></i></a>
                    </div>
                    <span class="title">PHƯƠNG THỨC THANH TOÁN</span>
                    <div style="background-color: #fff;display: flex;justify-content: space-around;border-radius: 100px;padding: 0 10px;">
                      <img src="./assets/img/logo_acb.svg" alt="">
                      <img src="./assets/img/logo_msb.svg" alt="">
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div style="width: 100%;display: flex;justify-content: center;align-items: center;">
            <span style="text-align: center;font-size: 14px;">&copy Bản quyền thuộc về <span style="color: #9c8350;">KDK</span> Team</span>
          </div>

        </div>
        
      </div>
    </div>
        `
        ,
        props:{
          path:{
            type:String,
            default:""
          },
        }
        ,
        data:function(){
          return{
            links:{
              home:this.path+'./index.html',
              aboutUs:this.path+'./contact.html',
              allProducts:this.path+'./allProducts.html',
              news:this.path+'./news.html',
              contact:this.path+'./contact.html',
              
            }
          }
        }
      }
      
    
    
    }
    
    // mounted:function(){
    //   console.log(this.path);
    //   this.links={
    //     saleoff:this.path+'./contact.html',
    //     service:this.path+'./contact.html',
    //     news:this.path+'./news.html',
    //     contact:this.path+'./contact.html'
    //   }
    //   console.log(this.links);
    // }
    
  }).mount('.component')

  

