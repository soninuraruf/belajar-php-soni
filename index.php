<?php
class MobilBalap{
    public $Bensin;
    public $Kecepatan;
    public $Warna;
    
    public function rem ($rem){
        return $rem;
    }
    public function gantiOli ($gantiOli){
        return $gantiOli;;
    }
    public function tancapGas ($tancapGas){
        return $tancapGas;
    }
    
}

$mobilMerah = new mobilBalap;
$mobilMerah -> bensin = 50; 
$mobilMerah -> kecepatan = 0;
$mobilMerah -> warna = "merah";

echo $mobilMerah -> rem ("rem gigi");
echo $mobilMerah -> gantiOli ("Gardan");
echo $mobilMerah -> tancapGas ("maju");

?>