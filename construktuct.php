<?php

class mobilBalap{
    public $bensin;
    public $kecepatan;
    public $warna;

    public function __construct($bensin,$kecepatan,$warna){
        $this->bensin = $bensin;
        $this->kecepatan = $kecepatan;
        $this->warna = $warna;
    }
    public function tancapGas(){
        echo $this->bensin . "tancapGas" . $this->kecepatan . "<br>";
    }
}

$mobilMerah = new mobilBalap("pertalite", 230 , "merah");

$mobilMerah->tancapGas();

?>