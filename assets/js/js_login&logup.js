var forms=document.querySelectorAll(".form");
var section=document.querySelector("section");

function loginForm(){
    forms[1].classList.remove("show");
    forms[0].classList.add("show");
}
function registerForm(){
    forms[0].classList.remove("show");
    forms[1].classList.add("show");
}

function login(){
    inputs=document.querySelectorAll(".group input");
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onreadystatechange = function() {
        if (this.readyState == 4) {
            var rs =this.response;
            console.log(this.responseText);
            if(rs!=''){
                document.querySelector(".toastnew").innerHTML=`<div class="alert alert-success" role="alert">
                <i class="bi bi-check-circle-fill" role="img" aria-label="Success:"></i> Chào bạn, bạn đã đang nhập tài khoản thành công
                </div>`;
                setTimeout(()=>{
                    window.location="./index.php";
                },2000)
            }
            else {
                document.querySelector(".toastnew").innerHTML=`<div class="alert alert-danger" role="alert">
                <i class="bi bi-check-circle-fill" role="img" aria-label="Success:"></i> Tài khoản hoặc Mật khẩu không chính xác
                </div>`;
            }
            
        }
    };
    xmlhttp.open("GET", "./assets/php/connectUser.php?login=1&username="+inputs[0].value+"&password="+inputs[1].value, true);
    xmlhttp.send();
    
}

function register(){
    
    var inputs=document.querySelectorAll(".register .group input");
    console.log(inputs);
    if (inputs[4].value==inputs[5].value){
    
        const dbParam = JSON.stringify({
            username:inputs[0].value,
            name:inputs[1].value,
            phone:inputs[2].value,
            email:inputs[3].value,
            password:inputs[4].value

        });
        const xmlhttp = new XMLHttpRequest();
        xmlhttp.onload = function() {
            let inputs=document.querySelectorAll(".group input");
            inputs[0].value=dbParam.username;
            inputs[1].value=dbParam.password;
            login();
            }
        xmlhttp.open("POST", "./assets/php/connectUser.php");
        xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xmlhttp.send("registerus=" + dbParam);
    }
    else{
        document.querySelector(".toastnew").innerHTML=`<div class="alert alert-danger" role="alert">
                <i class="bi bi-check-circle-fill" role="img" aria-label="Success:"></i> Xác nhận mật khẩu không khớp
                </div>`;
                setTimeout(()=>{
                    document.querySelector(".toastnew").innerHTML='';
                },2000)
    }

}