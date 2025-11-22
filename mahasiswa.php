<?php

class Mahasiswa {

    private $nama, $npm, $jurusan, $ipk;

    public function __construct($nama, $npm, $jurusan, $ipk){
        $this->nama = $nama;
        $this->npm = $npm;
        $this->jurusan = $jurusan;
        $this->ipk = $ipk;
    }

    public function belajar(){
        echo "$this->nama sedang belajar...";
    }

    public function praktikum(){
        echo "$this->nama sedang praktikum...";
    }

    public function tampilData(){
        echo "Data Mahasiswa : <br>";
        echo "Nama : $this->nama <br>";
        echo "NPM : $this->npm <br>";
        echo "Jurusan : $this->jurusan <br>";
        echo "IPK : $this->ipk <br>";
    }

    public function setNama($nama){
        $this->nama = $nama;
    }

    public function getNama(){
        return $this->nama;
    }

    public function __destruct(){
        echo "<br> <br> objek mahasiswa {$this->nama} dihapus";
    }
}

?>