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

function addToCart(uid,pid){
  console.log({uid:uid,pid:pid,qty:1});
  const dbParam=JSON.stringify({uid:uid,pid:pid,qty:1});

    const xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        if (this.responseText)
        {
            console.log(this.responseText);
        }
      }
    xmlhttp.open("POST", "./assets/php/connectDB.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("addToCart="+dbParam);
}

function goPage(s){
  window.location=s;
}