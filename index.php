<?php

require_once 'mahasiswa.php';
require_once 'mahasiswaBaru.php';

// $mhs1 = new Mahasiswa("Dadun", "5501", "Informatika", 3.5);

$maba1 = new MahasiswaBaru("Bete", "55002", "Informatika", 0, "SMK 1 Cianjur");
$maba2 = new MahasiswaBaru("Abdullah", "55003", "Informatika", 0, "SMK 1 Cilaku");

$maba1->tampilDataMaba();
$maba2->tampilDataMaba();
?>