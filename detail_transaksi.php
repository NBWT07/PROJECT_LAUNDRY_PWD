<?php

require_once __DIR__ . "/cek_login.php";
require_once __DIR__ . "/koneksi.php";

// Mengambil ID transaksi dari URL
$id_transaksi = $_GET['id'] ?? '';

if (empty($id_transaksi) || !ctype_digit((string)$id_transaksi)) {
    echo "ID transaksi tidak valid.";
    exit;
}

// Mengambil data transaksi utama
$query_transaksi = mysqli_prepare(
    $koneksi,
    "SELECT
        transaksi.id_transaksi,
        transaksi.tanggal,
        transaksi.total,
        transaksi.status_pengerjaan,
        pelanggan.nama_pelanggan,
        user.nama_lengkap
    FROM transaksi
    JOIN pelanggan
        ON transaksi.id_pelanggan = pelanggan.id_pelanggan
    JOIN user
        ON transaksi.id_user = user.id_user
    WHERE transaksi.id_transaksi = ?"
);

mysqli_stmt_bind_param(
    $query_transaksi,
    "i",
    $id_transaksi
);

mysqli_stmt_execute($query_transaksi);

$hasil_transaksi = mysqli_stmt_get_result($query_transaksi);
$data_transaksi = mysqli_fetch_assoc($hasil_transaksi);

mysqli_stmt_close($query_transaksi);

// Mengecek apakah transaksi ditemukan
if (!$data_transaksi) {
    echo "Data transaksi tidak ditemukan.";
    exit;
}

// Mengambil detail layanan berdasarkan ID transaksi
$query_detail = mysqli_prepare(
    $koneksi,
    "SELECT
        detail_transaksi.id_detail,
        detail_transaksi.jumlah,
        detail_transaksi.subtotal,
        layanan.nama_layanan,
        layanan.harga
    FROM detail_transaksi
    JOIN layanan
        ON detail_transaksi.id_layanan = layanan.id_layanan
    WHERE detail_transaksi.id_transaksi = ?"
);

mysqli_stmt_bind_param(
    $query_detail,
    "i",
    $id_transaksi
);

mysqli_stmt_execute($query_detail);

$hasil_detail = mysqli_stmt_get_result($query_detail);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h2>Detail Transaksi Laundry</h2>

        <!-- Informasi Transaksi -->
        <h3>Informasi Transaksi</h3>

        <table cellpadding="8">

            <tr>
                <td>ID Transaksi</td>
                <td>:</td>
                <td>
                    <?php echo htmlspecialchars($data_transaksi['id_transaksi']); ?>
                </td>
            </tr>

            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>
                    <?php echo htmlspecialchars($data_transaksi['tanggal']); ?>
                </td>
            </tr>

            <tr>
                <td>Nama Pelanggan</td>
                <td>:</td>
                <td>
                    <?php echo htmlspecialchars($data_transaksi['nama_pelanggan']); ?>
                </td>
            </tr>

            <tr>
                <td>Petugas</td>
                <td>:</td>
                <td>
                    <?php echo htmlspecialchars($data_transaksi['nama_lengkap']); ?>
                </td>
            </tr>

            <tr>
                <td>Status Pengerjaan</td>
                <td>:</td>
                <td>
                    <?php echo htmlspecialchars($data_transaksi['status_pengerjaan']); ?>
                </td>
            </tr>

        </table>

        <!-- Daftar Detail Layanan -->
        <h3>Daftar Layanan</h3>

        <table border="1" cellpadding="10" cellspacing="0" width="100%">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Layanan</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>

                <?php

                $no = 1;

                if (mysqli_num_rows($hasil_detail) > 0) {

                    while ($detail = mysqli_fetch_assoc($hasil_detail)) {
                ?>

                        <tr>

                            <td><?php echo $no++; ?></td>

                            <td>
                                <?php echo htmlspecialchars($detail['nama_layanan']); ?>
                            </td>

                            <td>
                                Rp <?php echo number_format($detail['harga'], 0, ',', '.'); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($detail['jumlah']); ?>
                            </td>

                            <td>
                                Rp <?php echo number_format($detail['subtotal'], 0, ',', '.'); ?>
                            </td>

                        </tr>

                    <?php
                    }

                } else {
                    ?>

                    <tr>
                        <td colspan="5" align="center">
                            Belum ada detail layanan.
                        </td>
                    </tr>

                <?php } ?>

            </tbody>

        </table>

        <!-- Total Transaksi -->
        <h3>
            Total Pembayaran:
            Rp <?php echo number_format($data_transaksi['total'], 0, ',', '.'); ?>
        </h3>

        <br>

        <a href="riwayat_transaksi.php">Kembali ke Riwayat Transaksi</a>

    </div>

</body>
</html>

<?php

mysqli_stmt_close($query_detail);

?>
