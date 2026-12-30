<?php
require "cek_login.php";
require "koneksi.php";

// 1. Mengambil data transaksi beserta pelanggan dan petugas
$sql = "SELECT
            transaksi.*,
            pelanggan.nama_pelanggan,
            user.nama_lengkap
        FROM transaksi
        INNER JOIN pelanggan
            ON transaksi.id_pelanggan = pelanggan.id_pelanggan
        INNER JOIN user
            ON transaksi.id_user = user.id_user
        ORDER BY transaksi.id_transaksi DESC";

$hasil = mysqli_query($koneksi, $sql);

if (!$hasil) {
    die("Gagal mengambil data: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi Laundry</title>
</head>
<body>

    <h2>Riwayat Transaksi Laundry</h2>

    <a href="form_transaksi.php">Tambah Transaksi</a>

    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">

        <tr>
            <th>No</th>
            <th>ID Transaksi</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Petugas</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;

        while ($baris = mysqli_fetch_assoc($hasil)) {
        ?>

        <tr>
            <td><?php echo $no++; ?></td>

            <td>
                <?php echo htmlspecialchars($baris['id_transaksi']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($baris['tanggal']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($baris['nama_pelanggan']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($baris['nama_lengkap']); ?>
            </td>

            <td>
                Rp<?php echo number_format($baris['total'], 0, ',', '.'); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($baris['status_pengerjaan']); ?>
            </td>

            <td>
                <a href="detail_transaksi.php?id=<?php echo $baris['id_transaksi']; ?>">
                    Detail
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

    <br>

    <a href="dashboard.php">Kembali ke Dashboard</a>

</body>
</html>
