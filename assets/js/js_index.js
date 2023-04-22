//Sự kiện hover product
$(".highlight-item_products").hover(function(){
    this.children[0].children[0].style.width=30+'px';
    this.children[0].children[0].children[0].style.fontSize=1.3+'rem';
    this.children[3].style.bottom=0+'%';
    this.children[3].style.transition=0.5+'s';
    this.children[1].style.transition=0.5+'s';
    this.children[1].style.opacity=0;
    this.children[2].style.transition=0.5+'s';
    this.children[2].style.opacity=0;
    
},function(){
    this.children[0].children[0].style.width=0+'px';
    this.children[0].children[0].children[0].style.fontSize=0+'rem';
    this.children[3].style.transition=1.2+'s';
    this.children[3].style.bottom=-100+'%';
    this.children[1].style.opacity=1;
    this.children[2].style.opacity=1;
})


//Sự kiện hover product
$(".forYou-item_products").hover(function(){
  this.children[0].children[0].style.width=30+'px';
  this.children[0].children[0].children[0].style.fontSize=1.3+'rem';
  this.children[3].style.bottom=0+'%';
  this.children[3].style.transition=0.5+'s';
  this.children[1].style.transition=0.5+'s';
  this.children[1].style.opacity=0;
  this.children[2].style.transition=0.5+'s';
  this.children[2].style.opacity=0;
  
},function(){
  this.children[0].children[0].style.width=0+'px';
  this.children[0].children[0].children[0].style.fontSize=0+'rem';
  this.children[3].style.transition=1.2+'s';
  this.children[3].style.bottom=-100+'%';
  this.children[1].style.opacity=1;
  this.children[2].style.opacity=1;
})

// var start_x=0,start_y,mouseActive=false;
// var carouselState= {
//     pressed: false,
//     startX: 0,
//     switchCarouselIndex: 0,
//     isSpaceSwitch: false
//   };

// $(".highlight-container").mousedown(function(){
//     let drag=this.children[1];
//      carouselState.pressed = true;
//       carouselState.startX = event.offsetX - drag.offsetLeft;
//       //containerLayer.style.cursor = 'grabbing';
//       mouseActive=true;
   

// })

// counterIndex=0;

// $(".highlight-container").mouseup(function(){
    
//     mouseActive=false;
     
//         //let step = 200;
//         if (event.offsetX>carouselState.startX) {
//           handleNext(this.children[1]);
//         } else {
//         handlePrev(this.children[1]);
//         }
        

// })

// $(".highlight-container").mouseleave(function(){
//     console.log(start_x);
//     mouseActive=false;

// })

// $(".highlight-container").mousemove(function(){
//     if(mouseActive){
//         let drag=this.children[1];
    
//         event.stopPropagation();
//         if (carouselState.pressed === false) return;
//         event.preventDefault();
//         var x = event.offsetX;
//         //drag.style.left = `${x - carouselState.startX}px`;
//         //containerLayer.style.cursor = 'grab';
//         carouselState.switchCarouselIndex = x - carouselState.startX;
        
//     }

// })

 var array=[1,2,3,4],limit=3,widthItem=200;

// function next(){
//     handleNext(document.getElementById("highlightProducts").children[1]);
// }

// function handleNext(drag) {
//     counterIndex += 1;
   

//     //if (counterIndex == array.length-limit) { counterIndex = 0;}


//     drag.style.transform = `translateX(${counterIndex * widthItem
//     }px)`;
//     // this.setActive(array.length-limit-counterIndex-1);
      
      


//   }

// function handlePrev(drag) {
//     counterIndex-=1;
//     if (counterIndex < 0) { counterIndex = array.length-limit-1;}
//         drag.style.transform = `translateX(${drag.getBoundingClientRect().x+counterIndex * widthItem
//         }px)`;
//     // this.setActive(this.array.length-this.limit-this.counterIndex-1);

//   }

  var widthItem,heightItem,marginVer=20;
  setupSize("highlightProducts",3);
  setupSize("forYouProducts",4);
  function setupSize(name,limit){
    let hlp=document.getElementById(name);
    console.log(hlp.getBoundingClientRect().width);
    widthItem=hlp.getBoundingClientRect().width/limit;
    
    hlp.style.setProperty("--widthItem",widthItem+'px');
    hlp.style.setProperty("--marginVer",marginVer+'px');

  }



