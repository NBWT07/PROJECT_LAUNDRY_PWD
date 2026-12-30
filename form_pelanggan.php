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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pelanggan</title>

</head>
<body>
    <h1>Form Pelanggan</h1>
    <button><a href="data.php">Lihat Data Pelanggan</a></button>

    <?php if ($status === 'success') { ?>
        <p class= "sukses">Data berhasil disimpan ke database.</p>
    <?php } ?>

    <form action="proses_pelanggan.php" method="POST">

        <label for="id_pelanggan">id_pelanggan:</label>
            <input type="text" name="id_pelanggan" id="id_pelanggan">

        <label for="nama_pelanggan">Nama Pelanggan:</label>
            <input type="text" name="nama_pelanggan" id="nama_pelanggan">
        
        <label for="no_hp">Nomor Telepon Seluler:</label>
            <input type="text" name="no_hp" id="no_hp">

        <label for="alamat">Alamat :</label>
            <textarea name="alamat" id="alamat" rows="4"></textarea>

            <button type="submit">Simpan Data</button>
    </form>
</body>
</html>