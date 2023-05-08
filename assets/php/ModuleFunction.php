<?php
    class ModuleFunction{
    
        public function __construct()
        {
          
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