<?php

require_once 'mahasiswa.php';

class MahasiswaBaru extends Mahasiswa {

    private $asalSekolah;

    public function __construct($nama, $npm, $jurusan, $ipk, $asalSekolah){
        parent::__construct($nama, $npm, $jurusan, $ipk);
        $this->asalSekolah = $asalSekolah;
    }

    public function tampilDataMaba(){
        parent::tampilData();
        echo "Asal Sekolah : $this->asalSekolah <br> <br>";
    }
}

?>