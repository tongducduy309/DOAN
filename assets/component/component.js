
var head = document.getElementsByTagName('head')[0];
 
        // Create new link Element
        var div = document.createElement('div');
 
        // set the attributes for link element
        // link.rel = 'stylesheet';
     
        // link.type = 'text/css';
     
        // link.href = './assets/component/style_component.css';

        div.innerHTML=`<link href="./assets/vendor/bootstrap/style_bs.css" rel="stylesheet">
        <link rel="stylesheet" href="./assets/vendor/fontawesome/all.min.css">`
 
        // Append link element to HTML head
        head.appendChild(div.innerHTML);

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

  

