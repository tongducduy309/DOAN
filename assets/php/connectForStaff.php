<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "doan";
    // Create connection
    $GLOBALS['conn']=new mysqli($servername, $username, $password, $dbname);
    $conn = new mysqli($servername, $username, $password, $dbname);
    $info=null;
    
    if (isset($_POST['loginStaff'])){
        try{
            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            else{
                header("Content-Type: application/json; charset=UTF-8");
                $login=json_decode($_POST['loginStaff']);
                $sql = "SELECT * FROM staff WHERE username='".$login->username."' AND password='".$login->password."'";
                $result = $conn->query($sql);
                
                if ($result->num_rows > 0) {
                // output data of each row
                while($row = $result->fetch_assoc()) {
                    $info=array(
                        'sid'=>$row["id"],
                        'name'=>$row["name"],
                        'position'=>$row["position"],
                    );
                    
                    setcookie("kdksid", json_encode($info), time() + (86400 * 30), "/");
                    echo json_encode($info);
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
?>
