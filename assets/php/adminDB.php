<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "doan";

    $GLOBALS['conn'] = new mysqli($servername, $username, $password, $dbname);

    

    

    if (isset($_POST['getBill'])){
        
        try{
            // Create connection
            
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);
            }
            //$sql=$_GET['sql'];
            $sql = "SELECT * FROM bills";
            $result = $GLOBALS['conn']->query($sql);
            
            if ($result->num_rows > 0) {
            // output data of each row
            $bills=array();
            while($row = $result->fetch_assoc()) {
                
                array_push($bills,array(
                    'uid'=>$row["uid"],
                    'id'=>$row["bid"],
                    'qty'=>$row["qty"],
                    'value'=>$row["value"],
                    'status'=>$row["status"],
                    'name'=>$row["nameCustomer"],
                    'phone'=>$row["phoneCustomer"],
                    'address'=>$row["address"],
                    'email'=>$row["email"],
                    'date'=>$row["date"],
                    'dateShip'=>$row["dateShip"],
                    'datePaid'=>$row["datePaid"],
                    'method'=>$row["method"],
                    'temp'=>$row["temp"],
                    'lid'=>$row["lid"],
                    'feeTransport'=>$row["feeTransport"]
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

    
     

    if (isset($_POST['getProduct'])){
        try{
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);

            }
            //$sql=$_GET['sql'];
            else{
                $sql = "SELECT * FROM products";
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


    if (isset($_POST['getCategory'])){
        try{
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);

            }
            //$sql=$_GET['sql'];
            else{
                $sql = "SELECT * FROM categories";
                $result = $GLOBALS['conn']->query($sql);
                
                if ($result->num_rows > 0) {
                // output data of each row
                $arr=array();
                while($row = $result->fetch_assoc()) {
                    //$id,$name,$price,$percentSale,$img,$root,$qty,$status,$description,$cid,$type
                    array_push($arr,array(
                        'cid'=>$row["cid"],
                        'name'=>$row["name"],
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
                return 'Empty';
                }
            }
        }
        catch (Exception $e){
            return null;
        }
        $GLOBALS['conn']->close();
    }

    if (isset($_POST['getUser'])){
        try{
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);

            }
            //$sql=$_GET['sql'];
            else{
                $sql = "SELECT * FROM users";
                $result = $GLOBALS['conn']->query($sql);
                
                if ($result->num_rows > 0) {
                // output data of each row
                $arr=array();
                while($row = $result->fetch_assoc()) {
                    //$id,$name,$price,$percentSale,$img,$root,$qty,$status,$description,$cid,$type
                    array_push($arr,array(
                        'uid'=>$row["uid"],
                        'username'=>$row["username"],
                        'password'=>$row["password"],
                        'name'=>$row["name"],
                        'email'=>$row["email"],
                        'phone'=>$row["phone"],
                        'status'=>$row["status"],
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

    function addImageOtherProduct($pid,$name,$path,$index){
        try{
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);
            }
            else{
                
                $fileType = pathinfo($name, PATHINFO_EXTENSION); 
                
                // Allow certain file formats 
                $allowTypes = array('jpg','png','jpeg','gif','webp'); 
                if(in_array($fileType, $allowTypes)){ 
                    // $imgContent = $fileName;
                    $image = str_replace(' ','+',$path); 
                $sql = "INSERT INTO `imagestore`(`pid`, `img`, `indexImg`) VALUES ('".$pid."','".$image."','".$index."')";
                $result = $GLOBALS['conn']->query($sql);
                echo "Success";
            }
            }
                
        }
        catch (Exception $e){
            echo 123;
        }
        //$GLOBALS['conn']->close();
    }
    

    if (isset($_POST['addProduct'])){
        try{
            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            else{
                header("Content-Type: application/json; charset=UTF-8");
                $product=json_decode($_POST['addProduct']);
                $fileName = basename($product->img[0]); 
                $fileType = pathinfo($fileName, PATHINFO_EXTENSION); 
                
                // Allow certain file formats 
                $allowTypes = array('jpg','png','jpeg','gif','webp'); 
                if(in_array($fileType, $allowTypes)){ 
                    // $imgContent = $fileName;
                    $image = str_replace(' ','+',$product->path[0]); 
                $sql = "INSERT INTO `products`(`id`, `name`, `price`, `percentSale`, `img`, `root`, `quantity`, `status`, `description`, `descriptionShort`, `cid`, `type`) VALUES ('".$product->id."','".$product->name."','".$product->price."','".$product->percentSale."','".$image."','".$product->root."','".$product->qty."','".$product->status."','".$product->description."','".$product->descriptionShort."','".$product->cid."','')";
                $paths=$product->path;
                $result = $conn->query($sql);
                for ($i=0;$i<count($paths);$i++)
                    addImageOtherProduct($product->id,$product->img[$i],$paths[$i],$i);
                echo "Success";
            }
            }
                
        }
        catch (Exception $e){
            echo 123;
        }
        $conn->close();
    }


    if (isset($_POST['saveProduct'])){
        try{
            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            else{
                header("Content-Type: application/json; charset=UTF-8");
                $product=json_decode($_POST['saveProduct']);
                $fileName = basename($product->img[0]); 
                $fileType = pathinfo($fileName, PATHINFO_EXTENSION); 
                
                // Allow certain file formats 
                $allowTypes = array('jpg','png','jpeg','gif','webp'); 
                if(in_array($fileType, $allowTypes)){ 
                    // $imgContent = $fileName;
                    $image = str_replace(' ','+',$product->path[0]); 
                $sql="DELETE FROM `imagestore` WHERE pid='".$product->id."'";
                $result = $conn->query($sql);
                $sql = "UPDATE `products` SET `name`='".$product->name."',`price`='".$product->price."',`percentSale`='".$product->percentSale."',`img`='".$image."',`root`='".$product->root."',`quantity`='".$product->qty."',`status`='".$product->status."',`description`='".$product->description."',`descriptionShort`='".$product->descriptionShort."',`cid`='".$product->cid."',`type`=".$product->type."' WHERE id='".$product->id."'";
                $paths=$product->path;
                for ($i=0;$i<count($paths);$i++)
                    addImageOtherProduct($product->id,$product->img[$i],$paths[$i],$i);
                $result = $conn->query($sql);
                echo "Success";
            }
        }
        }
        catch (Exception $e){
            echo null;
        }
        $conn->close();
    }
    if (isset($_POST['removeProduct'])){
        try{
            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            else{
                $id=$_POST['removeProduct'];
                $sql = "DELETE FROM `products` WHERE id='".$id."'";
                
                $result = $conn->query($sql);
                echo "Success";
            }
        }
        catch (Exception $e){
            echo null;
        }
        $conn->close();
    }

    if (isset($_POST['updateStatusUser'])){
        try{
            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            else{
                header("Content-Type: application/json; charset=UTF-8");
                $user=json_decode($_POST['updateStatusUser']);
                $sql = "UPDATE users SET status='".$user->status."' WHERE uid='".$user->uid."'";
                
                $result = $conn->query($sql);
                echo "Success";
                
            }
        }
        catch (Exception $e){
            echo null;
        }
        $conn->close();
    }

    if (isset($_POST['updateStatusHide'])){
        try{
            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            else{
                
                header("Content-Type: application/json; charset=UTF-8");
                $product=json_decode($_POST['updateStatusHide']);
               
                $sql = "UPDATE products SET hide='".$product->status."' WHERE id='".$product->pid."'";
                
                $result = $conn->query($sql);
                echo "Success";
                
            }
        }
        catch (Exception $e){
            echo null;
        }
        $conn->close();
    }
    
    if (isset($_POST['getLocation'])){
        try{
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);

            }
            //$sql=$_GET['sql'];
            else{
                $sql = "SELECT location.* FROM bills LEFT OUTER JOIN location ON location.pid=bills.lid WHERE location.pid is not null ";
                $result = $GLOBALS['conn']->query($sql);
                
                if ($result->num_rows > 0) {
                // output data of each row
                $arr=array();
                while($row = $result->fetch_assoc()) {
                    //$id,$name,$price,$percentSale,$img,$root,$qty,$status,$description,$cid,$type
                    array_push($arr,array(
                        'lid'=>$row["pid"],
                        'name'=>$row["name"],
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

    if (isset($_POST['getCategoriesProduct'])){
        try{
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);

            }
            //$sql=$_GET['sql'];
            else{
                $sql = "SELECT * FROM categories";
                $result = $GLOBALS['conn']->query($sql);
                
                if ($result->num_rows > 0) {
                // output data of each row
                $arr=array();
                while($row = $result->fetch_assoc()) {
                    //$id,$name,$price,$percentSale,$img,$root,$qty,$status,$description,$cid,$type
                    array_push($arr,array(
                        'cid'=>$row["cid"],
                        'name'=>$row["name"],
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



    
?>
