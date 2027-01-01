<?php
require "cek_login.php";
require "koneksi.php";

// Tambah atau ubah
if (isset($_POST['simpan'])) {
    $id = mysqli_real_escape_string($koneksi, $_POST['id_pelanggan']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_pelanggan']);
    $no_hp = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);

    if ($id == "") {
        mysqli_query($koneksi, "INSERT INTO pelanggan (nama_pelanggan, no_hp, alamat)
            VALUES ('$nama', '$no_hp', '$alamat')");
    } else {
        mysqli_query($koneksi, "UPDATE pelanggan
            SET nama_pelanggan='$nama', no_hp='$no_hp', alamat='$alamat'
            WHERE id_pelanggan='$id'");
    }

    header("Location: data_pelanggan.php?pesan=sukses");
    exit;
}

// Hapus
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['hapus']);

    $cek = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM transaksi WHERE id_pelanggan='$id'");
    $data = mysqli_fetch_assoc($cek);

    if ($data['jumlah'] > 0) {
        header("Location: data_pelanggan.php?pesan=gagal_hapus");
    } else {
        mysqli_query($koneksi, "DELETE FROM pelanggan WHERE id_pelanggan='$id'");
        header("Location: data_pelanggan.php?pesan=sukses");
    }
    exit;
}

header("Location: data_pelanggan.php");
exit;
?>