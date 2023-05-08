<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "doan";
    // Create connection
    $GLOBALS['conn']=new mysqli($servername, $username, $password, $dbname);
    $conn = new mysqli($servername, $username, $password, $dbname);
    $info=null;
    function getUser($uid){
        try{
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);
            }
            else{
                //$uid=$_POST['user'];
                $sql = "SELECT * FROM users WHERE uid='".$uid."'";
                $result = $GLOBALS['conn']->query($sql);
                if ($result->num_rows > 0) {
                // output data of each row
                while($row = $result->fetch_assoc()) {
                    $info=array(
                        'uid'=>$row["uid"],
                        'username'=>$row["username"],
                        'password'=>$row["password"],
                        'name'=>$row["name"],
                        'email'=>$row["email"],
                        'address'=>$row["address"],
                        'phone'=>$row["phone"],
                    );
                    
                    
                    $user=json_encode($info);
                    return $user;
                }
                } else {
                
                }
            }
        }
        catch (Exception $e){
            echo null;
        }
    }
    if (isset($_GET['login'])){
        try{
            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            else{
                $us=$_GET['username'];
                $pw=$_GET['password'];
                $sql = "SELECT * FROM users WHERE username='".$us."' AND password='".$pw."'";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                // output data of each row
                while($row = $result->fetch_assoc()) {
                    $info=array(
                        'uid'=>$row["uid"],
                        'username'=>$row["username"],
                        'password'=>$row["password"],
                        'name'=>$row["name"],
                    );
                    
                    setcookie("kdkuid", json_encode($info), time() + (86400 * 30), "/");
                    echo $row["uid"];
                }
                } else {
                echo null;
                }
            }
        }
        catch (Exception $e){
            echo null;
        }
        $conn->close();
    }
    if (isset($_POST['updateus'])){
        try{
            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            else{
                header("Content-Type: application/json; charset=UTF-8");
                $user=json_decode($_POST['updateus']);
                $sql = "UPDATE users SET name='".$user->name."' ,phone='".$user->phone."' ,email='".$user->email."' ,address='".$user->address."' WHERE uid='".$user->uid."'";
        
                $result = $conn->query($sql);
                
            }
        }
        catch (Exception $e){
            echo null;
        }
        $conn->close();
    }

    if (isset($_POST['registerus'])){
        try{
            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            else{
                header("Content-Type: application/json; charset=UTF-8");
                $user=json_decode($_POST['registerus']);
                $sql = "INSERT INTO users(`username`, `password`, `name`, `email`, `address`, `phone`, `point`) VALUES ('".$user->username."','".$user->password."','".$user->name."','".$user->email."','','".$user->phone."',0)";
                $result = $conn->query($sql);
                
            }
        }
        catch (Exception $e){
            echo null;
        }
        $conn->close();
    }
?>
