<?php

class mobilBalap{
    public $bensin;
    public $kecepatan;
    public $warna;
    public $merk;

    public static $jumlah_mobil = 0;

    public function __construct($bensin,$kecepatan,$warna,$merk){
        $this->bensin = $bensin;
        $this->kecepatan = $kecepatan;
        $this->warna = $warna;
        $this->merk = $merk;

        self::$jumlah_mobil++;
    }

    public function __destruct(){
        echo "objek mobilBalap <b>{$this->merk}</b> telah dihapus dari memori komputer. <br>";
    }

    public function tancapGas(){
        echo $this->bensin . "tancapGas" . $this->kecepatan . $this->warna . $this->merk. "<br>";
    }
    public static function getJumlahMobil(){
        return self::$jumlah_mobil;
    }
}

$mobil1 = new mobilBalap("pertalite", 230 , "merah", "toyota");
$mobil2 = new mobilBalap("pertamax", 250 , "biru", "ferrarri");
$mobil3 = new mobilBalap("pertalite", 245 , "kuning", "lamborghini");
$mobil4 = new mobilBalap("pertamax", 255 , "hitam", "koeniggsegg");

$mobil1->tancapGas();
$mobil2->tancapGas();
$mobil3->tancapGas();
$mobil4->tancapGas();

echo "<hr>";

echo "total mobil yang balapan: ". mobilBalap::getJumlahMobil(). "buah . <br>";

unset($mobil);
exit;

?>