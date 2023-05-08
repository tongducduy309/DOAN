function login(){
    inputs=document.querySelectorAll("input");
    const dbParam = JSON.stringify({username:inputs[0].value,password:inputs[1].value});
    var xmlhttp = new XMLHttpRequest();
    xmlhttp.onload = function() {
        console.log(123);
        if (this.responseText) 
        {
            
            let data=JSON.parse(this.responseText);
            
            window.location='./admin.php?loginAdminSuccess='+data.position;
            
        }
      }
    xmlhttp.open("POST", "./assets/php/connectForStaff.php");
    xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    xmlhttp.send("loginStaff=" + dbParam);
}