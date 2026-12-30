<?php
require_once __DIR__ . "/cek_login.php";
require_once __DIR__ . "/koneksi.php";

// Mengambil data pelanggan
$query_pelanggan = mysqli_query(
    $koneksi,
    "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC"
);

// Mengambil data layanan
$query_layanan = mysqli_query(
    $koneksi,
    "SELECT * FROM layanan ORDER BY nama_layanan ASC"
);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Transaksi Laundry</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Form Transaksi Laundry</h2>
        <p>Silakan isi data transaksi laundry di bawah ini.</p>
        <form action="proses_transaksi.php" method="POST" id="form-transaksi">
            <!-- Tanggal Transaksi -->
            <div class="form-group">
                <label for="tanggal">Tanggal Transaksi</label>
                <input
                    type="date"
                    name="tanggal"
                    id="tanggal"
                    value="<?php echo date('Y-m-d'); ?>"
                    required>
            </div>
            <!-- Pilih Pelanggan -->
            <div class="form-group">
                <label for="id_pelanggan">Nama Pelanggan</label>
                <select name="id_pelanggan" id="id_pelanggan" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php while ($pelanggan = mysqli_fetch_assoc($query_pelanggan)) { ?>
                        <option value="<?php echo $pelanggan['id_pelanggan']; ?>">
                            <?php echo htmlspecialchars($pelanggan['nama_pelanggan']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <!-- Daftar Layanan -->
            <h3>Daftar Layanan</h3>
            <table border="1" cellpadding="10" cellspacing="0" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Layanan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody id="daftar-layanan">
                    <?php for ($i = 1; $i <= 3; $i++) { ?>
                        <tr>
                            <td><?php echo $i; ?></td>
                            <td>
                                <select name="layanan[]" class="layanan">
                                    <option value="" data-harga="0">
                                        -- Pilih Layanan --
                                    </option>
                                    <?php
                                    mysqli_data_seek($query_layanan, 0);
                                    while ($layanan = mysqli_fetch_assoc($query_layanan)) {
                                    ?>
                                        <option
                                            value="<?php echo $layanan['id_layanan']; ?>"
                                            data-harga="<?php echo $layanan['harga']; ?>"
                                        >
                                            <?php echo htmlspecialchars($layanan['nama_layanan']); ?>
                                            - Rp <?php echo number_format($layanan['harga'], 0, ',', '.'); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </td>
                            <td>
                                <input
                                    type="number"
                                    name="jumlah[]"
                                    class="jumlah"
                                    min="1"
                                    placeholder="Jumlah"
                                >
                            </td>
                            <td>
                                Rp <span class="subtotal">0</span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <!-- Total Pembayaran -->
            <div class="total-box">
                <h3>
                    Total Pembayaran:
                    Rp <span id="total">0</span>
                </h3>
            </div>
            <!-- Tombol -->
            <div class="form-group">
                <button type="submit" name="simpan">
                    Simpan Transaksi
                </button>
                <a href="riwayat_transaksi.php">
                    Lihat Riwayat Transaksi
                </a>
            </div>
        </form>
    </div>
    <script src="js/script.js"></script>
</body>
</html>
