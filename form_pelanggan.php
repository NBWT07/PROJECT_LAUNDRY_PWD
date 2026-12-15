<?php
require "cek_login.php";
require "koneksi.php";

$id = "";
$nama = "";
$no_hp = "";
$alamat = "";
$judul = "Tambah Pelanggan";

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan='$id'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $nama = $data['nama_pelanggan'];
        $no_hp = $data['no_hp'];
        $alamat = $data['alamat'];
        $judul = "Ubah Pelanggan";
    } else {
        $id = "";
    }
}

$halaman = "pelanggan";
?>