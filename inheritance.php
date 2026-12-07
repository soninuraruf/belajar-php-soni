<?php
class MobilBalap{

    public $merk;
    protected $kecepatan;
    private $warna;

    public static $jumlah_mobil = 0;

    public function __construct($merk, $kecepatan, $warna) {

        $this->nama = $merk;
        $this->kecepatan = $kecepatan;
        $this->warna = $warna;

        self::$jumlah_mobil++;

        echo "mobil {$this->merk} berhasil dibuat.<br>";
    }
    public function __destruct() {
        echo "Objek mobil {$this->merk} telah dihapus.<br>";
    }

    public function tancapGas() {
        echo $this->merk . "ngebut " . $this->kecepatan . "<br>";
    }

    public function tampilkanData() {

        echo "merk: " . $this->merk . "<br>";
        echo "keceoatan: " . $this->kecepatan . "<br>";
        echo "warna: " . $this->warna . "<br>";
    }

    public static function getJumlahmobil() {
        return self::$jumlah_mobil;
    }
}

class BMW extends MobilBalap {

    public function tampilkanInfoBMW() {

        echo "<b>tampilkan infomasi BMW </b><br>";

        echo "merk: " . $this->merk . "<br>";

        echo "kecepatan: " . $this->kecepatan . "<br>";

        $this->tancapGas();
    }
}

$BMW = new BMW("BMW M4", "260", "putih");

$toyota = new mobilBalap("toyota", "230", "merah");
$perrari = new mobilBalap("perrari", "250", "biru");
$lamborgini = new mobilBalap("lamborgani", "245", "kuning");

echo "<hr>";

$BMW->tampilkanInfoBMW();

echo "<hr>";

$toyota->tancapGas();
$perrari->tancapGas();
$lamborgini->tancapGas();

echo "<hr>";

echo "merk mobil: " . $BMW->merk . "<br>";

echo "<hr>";

echo "Total mobilBalap yang  di buat: "
    . mobilBalap::getJumlahmobil() . " buah.<br>";

echo "<hr>";

unset($BMW);

if (isset($BMW

)) {
    echo "Objek masih ada di memori.<br>";
} else {
    echo "Objek mobil sudah tidak ada di memori.<br>";
}

?>