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
                   // array_push($arr,new productC($row["id"],$row["name"],$row["price"],$row["percentSale"],$row["img"],$row["root"],$row["qty"],$row["status"],$row["description"],$row['descriptionShort'],$row["cid"],$row["type"],$row["imgOther"]));
                    array_push($arr,array(
                        'id'=>$row["id"],
                        'name'=>$row["name"],
                        'price'=>$row["price"],
                        'percentSale'=>$row["percentSale"],
                        'img'=>$row["img"],
                        'root'=>$row["root"],
                        'qty'=>$row["qty"],
                        'status'=>$row["status"],
                        'description'=>$row["description"],
                        'descriptionShort'=>$row['descriptionShort'],
                        'cid'=>$row["cid"],
                        'type'=>$row["type"],
                        'imgOther'=>$row["imgOther"],
                        'hide'=>$row["hide"]
                    ));
                }
                return json_encode($arr);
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
    if (isset($_POST['getCart'])) echo getCart($_POST['getCart']);

    if (isset($_POST['updateQtyOfCart'])){
        try{
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);
            }
            else{
                header("Content-Type: application/json; charset=UTF-8");
                $cart=json_decode($_POST['updateQtyOfCart']);
                $sql = "UPDATE cart SET qty='".$cart->qty."' WHERE uid='".$cart->uid."' AND pid='".$cart->pid."'";
                
                $result = $GLOBALS['conn']->query($sql);
                //echo "Success";
                
            }
        }
        catch (Exception $e){
            echo null;
        }
        $GLOBALS['conn']->close();
    }
    if (isset($_POST['deleteItemCart'])){
        try{
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);
            }
            else{
                header("Content-Type: application/json; charset=UTF-8");
                $cart=json_decode($_POST['deleteItemCart']);
                $sql = "DELETE FROM `cart` WHERE uid='".$cart->uid."' AND pid='".$cart->pid."'";
                
                $result = $GLOBALS['conn']->query($sql);
                //echo "Success";
                
            }
        }
        catch (Exception $e){
            echo null;
        }
        $GLOBALS['conn']->close();
    }
?>
