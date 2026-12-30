<?php
require "cek_login.php";
require "koneksi.php";

$id = "";
$nama = "";
$harga = "";
$satuan = "kg";
$judul = "Tambah Layanan";

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query = mysqli_query($koneksi, "SELECT * FROM layanan WHERE id_layanan='$id'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $nama = $data['nama_layanan'];
        $harga = $data['harga'];
        $satuan = $data['satuan'];
        $judul = "Ubah Layanan";
    } else {
        $id = "";
    }
}

$halaman = "layanan";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pelanggan</title>

</head>
<body>
    <h1>Form Layanan</h1>
    <button><a href="data.php">Lihat Data Layanan</a></button>

    <?php if ($status === 'success') { ?>
        <p class= "sukses">Data berhasil disimpan ke database.</p>
    <?php } ?>

    <form action="proses_layanan.php" method="POST">

        <label for="id_layanan">id_layanan:</label>
            <input type="text" name="id_layanan" id="id_layanan">

        <label for="nama_layanan">Nama Layanan:</label>
            <input type="text" name="nama_layanan" id="nama_layanan">
        
        <label for="harga">Harga :</label>
            <input type="text" name="harga" id="harga">

        <label for="satuan">Satuan :</label>
            <textarea name="satuan" id="satuan" rows="4"></textarea>

            <button type="submit">Simpan Data</button>
    </form>
</body>
</html>