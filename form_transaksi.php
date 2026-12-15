<?php
require "cek_login.php";
require "koneksi.php";

// 1. Mengambil data pelanggan
$sql_pelanggan = "SELECT * FROM pelanggan ORDER BY id_pelanggan DESC";
$hasil_pelanggan = mysqli_query($koneksi, $sql_pelanggan);

// 2. Mengambil data layanan
$sql_layanan = "SELECT * FROM layanan ORDER BY id_layanan ASC";
$hasil_layanan = mysqli_query($koneksi, $sql_layanan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Transaksi Laundry</title>
</head>
<body>

    <h2>Form Transaksi Laundry</h2>

    <a href="riwayat_transaksi.php">Lihat Riwayat Transaksi</a>

    <form action="proses_transaksi.php" method="POST">

        <!-- Tanggal transaksi -->
        <label>Tanggal Transaksi</label><br>
        <input type="date" name="tanggal" required>
        <br><br>

        <!-- Memilih pelanggan -->
        <label>Pilih Pelanggan</label><br>
        <select name="id_pelanggan" required>
            <option value="">-- Pilih Pelanggan --</option>

            <?php while ($pelanggan = mysqli_fetch_assoc($hasil_pelanggan)) { ?>
                <option value="<?php echo $pelanggan['id_pelanggan']; ?>">
                    <?php echo htmlspecialchars($pelanggan['nama_pelanggan']); ?>
                </option>
            <?php } ?>

        </select>
        <br><br>

        <h3>Pilih Layanan Laundry</h3>

        <?php for ($i = 0; $i < 3; $i++) { ?>

            <h4>Layanan <?php echo $i + 1; ?></h4>

            <label>Jenis Layanan</label><br>
            <select name="layanan[]">
                <option value="">-- Pilih Layanan --</option>

                <?php
                $hasil_layanan = mysqli_query($koneksi, $sql_layanan);

                while ($layanan = mysqli_fetch_assoc($hasil_layanan)) {
                ?>

                    <option value="<?php echo $layanan['id_layanan']; ?>">
                        <?php echo htmlspecialchars($layanan['nama_layanan']); ?>
                        - Rp<?php echo number_format($layanan['harga'], 0, ',', '.'); ?>
                    </option>

                <?php } ?>

            </select>
            <br><br>

            <label>Jumlah (Kg)</label><br>
            <input type="number" name="jumlah[]" min="1">
            <br><br>

        <?php } ?>

        <button type="submit" name="simpan">
            Simpan Transaksi
        </button>

    </form>

</body>
</html>
