<?php
require_once __DIR__ . "/cek_login.php";
require_once __DIR__ . "/koneksi.php";

// Hitung pelanggan
$jumlah_pelanggan = 0;
$hasil_pelanggan = mysqli_query($koneksi, "SELECT id_pelanggan FROM pelanggan");
while ($baris = mysqli_fetch_assoc($hasil_pelanggan)) {
    $jumlah_pelanggan++;
}

// Hitung layanan
$jumlah_layanan = 0;
$hasil_layanan = mysqli_query($koneksi, "SELECT id_layanan FROM layanan");
while ($baris = mysqli_fetch_assoc($hasil_layanan)) {
    $jumlah_layanan++;
}

// Hitung transaksi berdasarkan status
$jumlah_transaksi = 0;
$jumlah_proses = 0;
$jumlah_selesai = 0;
$hasil_transaksi = mysqli_query($koneksi, "SELECT status_pengerjaan FROM transaksi");
while ($baris = mysqli_fetch_assoc($hasil_transaksi)) {
    $jumlah_transaksi++;

    if ($baris['status_pengerjaan'] === 'Selesai') {
        $jumlah_selesai++;
    } elseif ($baris['status_pengerjaan'] !== 'Diambil') {
        $jumlah_proses++;
    }
}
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
        <a href="logout.php">Logout (<?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?>)</a>
    </div>

    <div class="container">
        <div class="card">
            <h2>Dashboard</h2>
            <p>Selamat datang, <b><?php echo htmlspecialchars($_SESSION['nama_lengkap']); ?></b>. Berikut ringkasan data laundry.</p>
        </div>

        <div>
                    <div class="card">
            <h2>Ringkasan Data</h2>
            <table>
                <tr>
                    <th>Data</th>
                    <th>Jumlah</th>
                </tr>
                <tr>
                    <td>Pelanggan</td>
                    <td><?php echo $jumlah_pelanggan; ?></td>
                </tr>
                <tr>
                    <td>Layanan</td>
                    <td><?php echo $jumlah_layanan; ?></td>
                </tr>
                <tr>
                    <td>Total Transaksi</td>
                    <td><?php echo $jumlah_transaksi; ?></td>
                </tr>
                <tr>
                    <td>Dalam Proses</td>
                    <td><?php echo $jumlah_proses; ?></td>
                </tr>
                <tr>
                    <td>Siap Diambil</td>
                    <td><?php echo $jumlah_selesai; ?></td>
                </tr>
            </table>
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