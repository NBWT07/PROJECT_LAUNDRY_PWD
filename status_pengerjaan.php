<?php
require_once __DIR__ . "/cek_login.php";
require_once __DIR__ . "/koneksi.php";

$daftar_status = ['Diterima', 'Dicuci', 'Disetrika', 'Selesai', 'Diambil'];

$query = "SELECT transaksi.id_transaksi, transaksi.tanggal, transaksi.status_pengerjaan, pelanggan.nama_pelanggan
    FROM transaksi
    JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id_pelanggan
    ORDER BY transaksi.id_transaksi DESC";
$hasil = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pengerjaan - Sistem Informasi Laundry</title>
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
            <h2>Status Pengerjaan Laundry</h2>

            <table>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Status Saat Ini</th>
                    <th>Ubah Status</th>
                </tr>

                <?php while ($baris = mysqli_fetch_assoc($hasil)) { ?>
                <tr>
                    <td><?php echo htmlspecialchars($baris['id_transaksi']); ?></td>
                    <td><?php echo htmlspecialchars($baris['tanggal']); ?></td>
                    <td><?php echo htmlspecialchars($baris['nama_pelanggan']); ?></td>
                    <td><b><?php echo htmlspecialchars($baris['status_pengerjaan']); ?></b></td>
                    <td>
                        <form action="proses_status.php" method="post">
                            <input type="hidden" name="id_transaksi" value="<?php echo htmlspecialchars($baris['id_transaksi']); ?>">
                            <select name="status_pengerjaan">
                                <?php foreach ($daftar_status as $status) { ?>
                                    <option value="<?php echo $status; ?>" <?php if ($baris['status_pengerjaan'] === $status) { echo 'selected'; } ?>><?php echo $status; ?></option>
                                <?php } ?>
                            </select>
                            <button type="submit" class="btn btn-kecil">Simpan</button>
                        </form>
                    </td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</body>
</html>