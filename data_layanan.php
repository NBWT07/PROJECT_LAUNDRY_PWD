<?php

session_start();

require_once "koneksi.php";
require_once "cek_login.php";

$sql= "SELECT * FROM layanan WHERE nama_layanan ORDER BY id_layanan DESC";
$hasil= mysqli_query($koneksi, $sql);
$jumlah_data= mysqli_num_rows($hasil);

?>