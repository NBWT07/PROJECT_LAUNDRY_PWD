<?php

session_start();

require_once "koneksi.php";
require_once "cek_login.php";

$sql= "SELECT * FROM pelanggan WHERE nama_pelanggan ORDER BY id_pelanggan DESC";
$hasil= mysqli_query($koneksi, $sql);
$jumlah_data= mysqli_num_rows($hasil);

?>