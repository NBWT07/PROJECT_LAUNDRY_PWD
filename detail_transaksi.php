<?php
require "cek_login.php";
require "koneksi.php";

// 1. Memeriksa ID transaksi dari URL
if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
    die("ID transaksi tidak valid.");
}

$id_transaksi = $_GET['id'];

// 2. Mengambil data utama transaksi
$sql = "SELECT
            transaksi.*,
            pelanggan.nama_pelanggan,
            pelanggan.no_hp,
            pelanggan.alamat,
            user.nama_lengkap
        FROM transaksi
        INNER JOIN pelanggan
            ON transaksi.id_pelanggan = pelanggan.id_pelanggan
        INNER JOIN user
            ON transaksi.id_user = user.id
        WHERE transaksi.id_transaksi = ?";

$stmt = mysqli_prepare($koneksi, $sql);

mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);

mysqli_stmt_close($stmt);

// 3. Memeriksa apakah transaksi ditemukan
if (!$data) {
    die("Data transaksi tidak ditemukan.");
}

// 4. Mengambil rincian layanan transaksi
$sql_detail = "SELECT
                    detail_transaksi.*,
                    layanan.nama_layanan,
                    layanan.harga
                FROM detail_transaksi
                INNER JOIN layanan
                    ON detail_transaksi.id_layanan = layanan.id_layanan
                WHERE detail_transaksi.id_transaksi = ?";

$stmt = mysqli_prepare($koneksi, $sql_detail);

mysqli_stmt_bind_param($stmt, "i", $id_transaksi);
mysqli_stmt_execute($stmt);

$hasil_detail = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi Laundry</title>
</head>
<body>

    <h2>Detail Transaksi Laundry</h2>
    <h3>Detail Informasi Transaksi</h3>
    <table border="1" cellpadding="8">

        <tr>
            <th>ID Transaksi</th>
            <td><?php echo htmlspecialchars($data['id_transaksi']); ?></td>
        </tr>

        <tr>
            <th>Tanggal</th>
            <td><?php echo htmlspecialchars($data['tanggal']); ?></td>
        </tr>

        <tr>
            <th>Nama Pelanggan</th>
            <td><?php echo htmlspecialchars($data['nama_pelanggan']); ?></td>
        </tr>

        <tr>
            <th>Nomor HP</th>
            <td><?php echo htmlspecialchars($data['no_hp']); ?></td>
        </tr>

        <tr>
            <th>Alamat</th>
            <td><?php echo htmlspecialchars($data['alamat']); ?></td>
        </tr>

        <tr>
            <th>Petugas</th>
            <td><?php echo htmlspecialchars($data['nama_lengkap']); ?></td>
        </tr>

    </table>

    <h3>Rincian Layanan</h3>

    <table border="1" cellpadding="8" cellspacing="0">

        <tr>
            <th>No</th>
            <th>Nama Layanan</th>
            <th>Harga</th>
            <th>Jumlah</th>
            <th>Subtotal</th>
        </tr>

        <?php
        $no = 1;

        while ($detail = mysqli_fetch_assoc($hasil_detail)) {
        ?>

        <tr>
            <td><?php echo $no++; ?></td>

            <td>
                <?php echo htmlspecialchars($detail['nama_layanan']); ?>
            </td>

            <td>
                Rp<?php echo number_format($detail['harga'], 0, ',', '.'); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($detail['jumlah']); ?>
            </td>

            <td>
                Rp<?php echo number_format($detail['subtotal'], 0, ',', '.'); ?>
            </td>
        </tr>

        <?php } ?>

        <tr>
            <th colspan="4">Total Pembayaran</th>
            <th>
                Rp<?php echo number_format($data['total'], 0, ',', '.'); ?>
            </th>
        </tr>

    </table>

    <br>

    <a href="riwayat_transaksi.php">Kembali ke Riwayat</a>

</body>
</html>
<?php
mysqli_stmt_close($stmt);
?>
