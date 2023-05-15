<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "doan";

    $GLOBALS['conn'] = new mysqli($servername, $username, $password, $dbname);

    
    
    function getCategories(){
        
        try{
            // Create connection
            
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);
            }
            //$sql=$_GET['sql'];
            $sql = "SELECT * FROM categories";
            $result = $GLOBALS['conn']->query($sql);
            
            if ($result->num_rows > 0) {
            // output data of each row
            $arr=array();
            while($row = $result->fetch_assoc()) {
                array_push($arr,array(
                    "cid"=>$row["cid"],
                    "name"=>$row["name"]
                ));
            }
            return json_encode($arr);
            } else {
            return null;
            }
        }
        catch (Exception $e){
            $GLOBALS['fl']=false;
            return null;
            
        }
        
    }

    if (isset($_POST['getProduct'])){
        try{
            // Create connection
            $GLOBALS['conn'] = new mysqli($servername, $username, $password, $dbname);
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
                $GLOBALS['fl']=false;
            die("Connection failed: " . $GLOBALS['conn']->connect_error);

            }
            //$sql=$_GET['sql'];
            else{
                $sql = "SELECT * FROM products WHERE hide==0";
                $result = $GLOBALS['conn']->query($sql);
                
                if ($result->num_rows > 0) {
                // output data of each row
                $arr=array();
                while($row = $result->fetch_assoc()) {
                    //$id,$name,$price,$percentSale,$img,$root,$qty,$status,$description,$cid,$type
                    array_push($arr,array(
                        'id'=>$row["id"],
                        'name'=>$row["name"],
                        'price'=>$row["price"],
                        'percentSale'=>$row["percentSale"],
                        'img'=>$row["img"],
                        'root'=>$row["root"],
                        'qty'=>$row["quantity"],
                        'status'=>$row["status"],
                        'description'=>$row["description"],
                        'descriptionShort'=>$row['descriptionShort'],
                        'cid'=>$row["cid"],
                        'type'=>$row["type"],
                        'imgOther'=>$row["imgOther"],
                        'hide'=>$row["hide"]
                    ));
                }
                echo json_encode($arr);
                } else {
                return null;
                }
            }
        }
        catch (Exception $e){
            return null;
        }
        
    }

    if (isset($_POST['getDetailProduct'])){
        try{
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);
            }
            else{
                header("Content-Type: application/json; charset=UTF-8");
                $pid=$_POST['getDetailProduct'];
                $sql = "SELECT * FROM products WHERE id='".$pid."' AND hide=0";
                $result = $GLOBALS['conn']->query($sql);
                
                if ($result->num_rows > 0) {
                // output data of each row
                while($row = $result->fetch_assoc()) {
                    $arr=array(
                        'id'=>$row["id"],
                        'name'=>$row["name"],
                        'price'=>$row["price"],
                        'percentSale'=>$row["percentSale"],
                        'img'=>$row["img"],
                        'root'=>$row["root"],
                        'qty'=>$row["quantity"],
                        'status'=>$row["status"],
                        'description'=>$row["description"],
                        'descriptionShort'=>$row['descriptionShort'],
                        'cid'=>$row["cid"],
                        'type'=>$row["type"],
                        'imgOther'=>$row["imgOther"],
                        'hide'=>$row["hide"]
                    );
                    
                }
                
                echo json_encode($arr);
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

    

    if (isset($_POST['getBill'])){
        
        try{
            // Create connection
            
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);
            }
            $uid=$_POST['getBill'];
            //$sql=$_GET['sql'];
            $sql = "SELECT * FROM bills WHERE uid='".$uid."'";
            $result = $GLOBALS['conn']->query($sql);
            
            if ($result->num_rows > 0) {
            // output data of each row
            $bills=array();
            while($row = $result->fetch_assoc()) {
                
                array_push($bills,array(
                    "uid"=>$row["uid"],
                    "bid"=>$row["bid"],
                    "qty"=>$row["qty"],
                    "value"=>$row["value"],
                    "status"=>$row["status"],
                    "name"=>$row["nameCustomer"],
                    "phone"=>$row["phoneCustomer"],
                    "address"=>$row["address"],
                    "email"=>$row["email"],
                    "date"=>$row["date"],
                    "datePaid"=>$row["datePaid"],
                    "method"=>$row["method"],
                    "temp"=>$row["temp"],
                    "feeTransport"=>$row["feeTransport"]
                ));
                
                
                
            }
            echo json_encode($bills);
            
            } else {
            return null;
            }
        }
        catch (Exception $e){
            $GLOBALS['fl']=false;
            return null;
            
        }
        
    }

    
     

    if (isset($_POST['getDetailBill'])){
        try{
            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            else{
                header("Content-Type: application/json; charset=UTF-8");
                $bid=$_POST['getDetailBill'];
                $sql = "SELECT detailbill.* FROM detailbill WHERE detailbill.bid='".$bid."'";
                $result = $conn->query($sql);
                $pdts=array();
                if ($result->num_rows > 0) {
                    // output data of each row
                    while($row = $result->fetch_assoc()) {
                        //$id,$name,$price,$img,$qty
                        array_push($pdts,array(
                        "pid"=>$row["pid"],
                        "name"=>$row["name"],
                        "price"=>$row["price"],
                        "img"=>$row["img"],
                        "qty"=>$row["qty"]
                        ));
                        
                        
                    }
                    echo json_encode($pdts);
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



    function deleteCart($uid,$pid){
        
        try{
            // Create connection
            
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);
            }
            //$sql=$_GET['sql'];
            $sql = "DELETE FROM `cart` WHERE uid='".$uid."' AND pid='".$pid."'";
            $result = $GLOBALS['conn']->query($sql);
            
            
        }
        catch (Exception $e){
            $GLOBALS['fl']=false;
            return null;
            
        }
        
    }

    

    function addDetailBills($product,$bid,$uid){
        
        try{
            // Create connection
            
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);
            }
            //$sql=$_GET['sql'];
            $sql = "INSERT INTO `detailbill`(`bid`, `pid`, `name`, `price`, `img`, `qty`) VALUES ('".$bid."','".$product->pid."','".$product->name."','".$product->price."','".$product->img."','".$product->qty."')";
            deleteCart($uid,$product->pid);
            $result = $GLOBALS['conn']->query($sql);
            
            
        }
        catch (Exception $e){
            $GLOBALS['fl']=false;
            return null;
            
        }
        
    }

    if (isset($_POST['updateStatusBill'])){
        try{
            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            else{
                header("Content-Type: application/json; charset=UTF-8");
                $bill=json_decode($_POST['updateStatusBill']);
                $sql = "UPDATE bills SET status='".$bill->status."' WHERE bid='".$bill->bid."'";
                
                $result = $conn->query($sql);
                echo $bill->status.' '.$bill->bid;
                
            }
        }
        catch (Exception $e){
            echo null;
        }
        $conn->close();
    }

    

    if (isset($_POST['billPayment'])){
        try{
            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            else{
                header("Content-Type: application/json; charset=UTF-8");
                $bill=json_decode($_POST['billPayment']);
                $sql = "INSERT INTO bills(`uid`, `bid`, `qty`, `date`, `status`, `nameCustomer`, `phoneCustomer`, `address`, `email`, `datePaid`, `method`, `temp`, `feeTransport`, `value`) VALUES ('".$bill->uid."','".$bill->bid."','".$bill->qty."','".$bill->date."','0','".$bill->info->name."','".$bill->info->phone."','".$bill->info->address."','".'-'."','".$bill->datePaid."','".$bill->method."','".$bill->temp."','".$bill->feeTransport."','".($bill->temp+$bill->feeTransport)."')";
                foreach($bill->products as $product)
                addDetailBills($product,$bill->bid,$bill->uid);
                $result = $conn->query($sql);
                echo "Success";
            }
        }
        catch (Exception $e){
            echo null;
        }
        $conn->close();
    }

    if (isset($_POST['getImageOther'])){
        try{
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);

            }
            //$sql=$_GET['sql'];
            else{
                $pid=$_POST['getImageOther'];
                $sql = "SELECT * FROM imagestore WHERE pid='".$pid."'";
                
                $result = $GLOBALS['conn']->query($sql);
                
                if ($result->num_rows > 0) {
                // output data of each row
                $arr=array();
                while($row = $result->fetch_assoc()) {
                    //$id,$name,$price,$percentSale,$img,$root,$qty,$status,$description,$cid,$type
                    array_push($arr,array(
                        'img'=>$row["img"],
                        'indexImg'=>$row["indexImg"],
                    ));
                }
                
                echo json_encode($arr);
                } else {
                return null;
                }
            }
        }
        catch (Exception $e){
            return null;
        }
        $GLOBALS['conn']->close();
    }

    if (isset($_POST['addToCart'])){
        try{
            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            else{
                header("Content-Type: application/json; charset=UTF-8");
                $cart=json_decode($_POST['addToCart']);
                $sql = "INSERT INTO `cart`(uid, pid, qty) VALUES ('".$cart->uid."','".$cart->pid."','".$cart->qty."') on duplicate key update
                qty = qty + values(qty)" ;
                
                $result = $conn->query($sql);
                echo "Success";
            }
        }
        catch (Exception $e){
            echo null;
        }
        $conn->close();
    }

    
?>
