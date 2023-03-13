<script>
  export default {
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
          }
        },
        data:function(){
          return{
            // path:this.path,
            index:0,
            links:{
              home:this.path+'./index.html',
              saleoff:this.path+'./contact.html',
              service:this.path+'./contact.html',
              news:this.path+'./news.html',
              contact:this.path+'./contact.html'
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
          printFunction(){
            console.log(123);
          }
          
          
        },
        mounted : function(){

          this.timeChanges()     
      },
  }
</script>
<template>
    <div id="header" >
      <div class="header_container" style="display: flex;align-items: center;">
        <div class="header_container_left" style="padding: 20px 0;">
          <a :href="links.home"><img src="./assets/img/logo.webp" alt="Logo"></a>
        </div>
        <div class="header_container_middle">
            <div class="searchInput">
              <input type="text" placeholder="Tìm kiếm...">
              <div class="searchInput_icon" >
              
              
              <i class="fa-solid fa-magnifying-glass" @click="$emit('some-event')"></i>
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
            <i class="bi bi-suit-heart"></i>
            <i class="bi bi-basket2"></i>
            <i class="bi bi-person"></i>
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
                <div class="col-md-3">
                  <a href="">VPP Học sinh</a>
                  <ul>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                  </ul>
                </div>
                <div class="col-md-3">
                  <a href="">VPP Học sinh</a>
                  <ul>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                  </ul>
                </div>
                <div class="col-md-3">
                  <a href="">VPP Học sinh</a>
                  <ul>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                  </ul>
                </div>
                <div class="col-md-3">
                  <a href="">VPP Học sinh</a>
                  <ul>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
                    <li><a href="">Vở</a></li>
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
  
        </div>
</template>
