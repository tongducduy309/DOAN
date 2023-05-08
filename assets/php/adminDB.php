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
                        array_push($pdts,new ProductClass($row["pid"],$row["name"],$row["price"],$row["img"],$row["qty"])
                        );
                        
                        
                    }
                    echo implodeArrayy($pdts);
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
