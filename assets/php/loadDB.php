<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "doan";
    // Create connection
    $GLOBALS['conn']=new mysqli($servername, $username, $password, $dbname);
    
    
    function getCart($uid){
        try{
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);
            }
            else{
                $sql = "SELECT products.*,cart.qty FROM products,cart WHERE cart.uid='".$uid."' AND cart.pid=products.id;";
                $result = $GLOBALS['conn']->query($sql);
                $arr=array();
                if ($result->num_rows > 0) {
                // output data of each row
                while($row = $result->fetch_assoc()) {
                    array_push($arr,new productC($row["id"],$row["name"],$row["price"],$row["percentSale"],$row["img"],$row["root"],$row["qty"],$row["status"],$row["description"],$row['descriptionShort'],$row["cid"],$row["type"],$row["imgOther"]));
                }
                return $arr;
                } else {
                echo null;
                }
            }
        }
        catch (Exception $e){
            echo null;
        }
        $GLOBALS['conn']->close();
    }
?>
