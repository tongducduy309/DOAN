var forms=document.querySelectorAll(".form");
var section=document.querySelector("section");

function loginForm(){
    forms[1].classList.remove("show");
    forms[0].classList.add("show");
    section.style.height="80vh";
}
function registerForm(){
    forms[0].classList.remove("show");
    forms[1].classList.add("show");
    section.style.height="120vh";
}

function login(){
    inputs=document.querySelectorAll(".group input");
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4) {
            var rs =this.response;
            
            if(rs!=null){
                document.querySelector(".toastnew").innerHTML=`<div class="alert alert-success" role="alert">
                <i class="bi bi-check-circle-fill" role="img" aria-label="Success:"></i> Chào bạn, bạn đã đang nhập tài khoản thành công
                </div>`;
                setTimeout(()=>{
                    window.location="./index.php";
                },2000)
            }
            
        }
    };
    xmlhttp.open("GET", "connectUser.php?username="+inputs[0].value+"&password="+inputs[1].value, true);
    xmlhttp.send();
    
}