<?php
    class Product{
        public $id,$name,$price,$percentSale,$img,$root,$qty,$status,$description,$descriptionShort,$cid,$type,$imgOther;
    
        public function __construct($id,$name,$price,$percentSale,$img,$root,$qty,$status,$description,$descriptionShort,$cid,$type,$imgOther)
        {
          $this->name = $name;
          $this->id = $id;
          $this->img = $img;
          $this->imgOther = $imgOther;
          $this->price = $price;
          $this->qty = $qty;
          $this->type = $type;
          $this->percentSale = $percentSale;
          $this->root = $root;
          $this->status = $status;
          $this->description = $description;
          $this->descriptionShort = $descriptionShort;
          $this->cid = $cid;
        }
    
        public function __toString(){
          //$id,$name,$price,$percentSale,$img,$root,$qty,$status,$description,$cid,$type
          return $this->id.'//'.$this->name.'//'.$this->price.'//'.$this->percentSale.'//'.$this->img.'//'.$this->root.'//'.$this->qty.'//'.$this->status.'//'.$this->description.'//'.$this->descriptionShort.'//'.$this->cid.'//'.$this->type.'//'.$this->imgOther;
        }

        function implodeArray($array){
            $s="";
            if ($array!=null)
            for ($i=0;$i<count($array);$i++){
              $s.=$array[$i];
              if ($i!=count($array)-1)$s.='||';
            }
            if (count($array)>1)
            $s=substr($s,0,strlen($s)-2);
            return $s;
          }
    
        
      }
?>