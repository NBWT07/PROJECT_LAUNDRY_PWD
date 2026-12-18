<?php
require "cek_login.php";
require "koneksi.php";

$q_pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");
$jumlah_pelanggan = mysqli_num_rows($q_pelanggan);

$q_layanan = mysqli_query($koneksi, "SELECT * FROM layanan");
$jumlah_layanan = mysqli_num_rows($q_layanan);

$q_transaksi = mysqli_query($koneksi, "SELECT * FROM transaksi");
$jumlah_transaksi = mysqli_num_rows($q_transaksi);

$q_proses = mysqli_query($koneksi, "SELECT * FROM transaksi
    WHERE status_pengerjaan='Diterima' OR status_pengerjaan='Dicuci' OR status_pengerjaan='Disetrika'");
$jumlah_proses = mysqli_num_rows($q_proses);

$q_selesai = mysqli_query($koneksi, "SELECT * FROM transaksi WHERE status_pengerjaan='Selesai'");
$jumlah_selesai = mysqli_num_rows($q_selesai);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Informasi Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <a href="dashboard.php">Dashboard</a>
        <a href="data_pelanggan.php">Pelanggan</a>
        <a href="data_layanan.php">Layanan</a>
        <a href="form_transaksi.php">Transaksi</a>
        <a href="status_pengerjaan.php">Status</a>
        <a href="riwayat_transaksi.php">Riwayat</a>
        <a href="profil.php">Profil</a>
        <a href="logout.php">Logout (<?php echo $_SESSION['nama_lengkap']; ?>)</a>
    </div>

    <div class="container">
        <div class="card">
            <h2>Dashboard</h2>
            <p>Selamat datang, <b><?php echo $_SESSION['nama_lengkap']; ?></b>. Berikut ringkasan data laundry.</p>
        </div>

        <div>
            <div class="card stat">
                <div class="angka"><?php echo $jumlah_pelanggan; ?></div>
                <div>Pelanggan</div>
            </div>
            <div class="card stat">
                <div class="angka"><?php echo $jumlah_layanan; ?></div>
                <div>Layanan</div>
            </div>
            <div class="card stat">
                <div class="angka"><?php echo $jumlah_transaksi; ?></div>
                <div>Total Transaksi</div>
            </div>
            <div class="card stat">
                <div class="angka"><?php echo $jumlah_proses; ?></div>
                <div>Dalam Proses</div>
            </div>
            <div class="card stat">
                <div class="angka"><?php echo $jumlah_selesai; ?></div>
                <div>Siap Diambil</div>
            </div>
        </div>

        <div class="card">
            <h2>Menu Cepat</h2>
            <a href="form_transaksi.php" class="btn">+ Catat Transaksi</a>
            <a href="form_pelanggan.php" class="btn">+ Tambah Pelanggan</a>
            <a href="form_layanan.php" class="btn">+ Tambah Layanan</a>
            <a href="riwayat_transaksi.php" class="btn">Riwayat Transaksi</a>
        </div>
    </div>
</body>
</html>