<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "doan";

    $GLOBALS['conn'] = new mysqli($servername, $username, $password, $dbname);

    class ProductClass{
        public $id,$name,$price,$img,$qty;
    
        public function __construct($id,$name,$price,$img,$qty)
        {
          $this->name = $name;
          $this->id = $id;
          $this->img = $img;
          $this->price = $price;
          $this->qty = $qty;
        }
    
        public function __toString(){
          //$id,$name,$price,$percentSale,$img,$root,$qty,$status,$description,$cid,$type
          return $this->id.'//'.$this->name.'//'.$this->price.'//'.$this->img.'//'.$this->qty;
        }

    
        
      }
      function implodeArrayy($array){
        $s="";
        if ($array!=null)
        for ($i=0;$i<count($array);$i++){
          $s.=$array[$i];
          if ($i!=count($array)-1)$s.='||';
        }
        return $s;
      }
    
    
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
                array_push($arr,new itemC($row["cid"],$row["name"]));
            }
            return $arr;
            } else {
            return null;
            }
        }
        catch (Exception $e){
            $GLOBALS['fl']=false;
            return null;
            
        }
        
    }

    function getProducts(){
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "doan";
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
                $sql = "SELECT * FROM products";
                $result = $GLOBALS['conn']->query($sql);
                
                if ($result->num_rows > 0) {
                // output data of each row
                $arr=array();
                while($row = $result->fetch_assoc()) {
                    //$id,$name,$price,$percentSale,$img,$root,$qty,$status,$description,$cid,$type
                    array_push($arr,new productC($row["id"],$row["name"],$row["price"],$row["percentSale"],$row["img"],$row["root"],$row["quantity"],$row["status"],$row["description"],$row['descriptionShort'],$row["cid"],$row["type"],$row["imgOther"]));
                }
                return $arr;
                } else {
                return null;
                }
            }
        }
        catch (Exception $e){
            return null;
        }
        
    }

    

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
                    'datePaid'=>$row["datePaid"],
                    'method'=>$row["method"],
                    'temp'=>$row["temp"],
                    'lid'=>$row["lid"],
                    'feeTransport'=>$row["feeTransport"]));
                
                
                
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
                        'imgOther'=>$row["imgOther"]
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

    if (isset($_POST['addProduct'])){
        try{
            // Check connection
            if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
            }
            else{
                header("Content-Type: application/json; charset=UTF-8");
                $product=json_decode($_POST['addProduct']);
                $sql = "INSERT INTO `products`(`id`, `name`, `price`, `percentSale`, `img`, `root`, `quantity`, `status`, `description`, `descriptionShort`, `cid`, `type`, `imgOther`) VALUES ('".$product->id."','".$product->name."','".$product->price."','".$product->percentSale."','".$product->img."','".$product->root."','".$product->qty."','".$product->status."','".$product->description."','".$product->descriptionShort."','".$product->cid."','','')";
                
                $result = $conn->query($sql);
                echo "Success";
            }
        }
        catch (Exception $e){
            echo null;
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
                $sql = "UPDATE `products` SET `name`='".$product->name."',`price`='".$product->price."',`percentSale`='".$product->percentSale."',`img`='".$product->img."',`root`='".$product->root."',`quantity`='".$product->qty."',`status`='".$product->status."',`description`='".$product->description."',`descriptionShort`='".$product->descriptionShort."',`cid`='".$product->cid."',`type`='',`imgOther`='' WHERE id='".$product->id."'";
                
                $result = $conn->query($sql);
                echo "Success";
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
    
    if (isset($_POST['getLocation'])){
        try{
            // Check connection
            if ($GLOBALS['conn']->connect_error) {
            die("Connection failed: " . $GLOBALS['conn']->connect_error);

            }
            //$sql=$_GET['sql'];
            else{
                $sql = "SELECT * FROM location";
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



    
?>
