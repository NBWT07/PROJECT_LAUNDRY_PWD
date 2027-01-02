<?php
require_once __DIR__ . "/cek_login.php";
require_once __DIR__ . "/koneksi.php";

// Mengambil data transaksi beserta pelanggan dan petugas
$query = mysqli_query(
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
    ORDER BY transaksi.id_transaksi DESC"
);

$halaman = "riwayat";

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Riwayat Transaksi Laundry</h2>
        <p>Berikut adalah daftar transaksi laundry yang telah dilakukan.</p>
        <a href="form_transaksi.php">+ Tambah Transaksi</a>
        <br><br>
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Pelanggan</th>
                    <th>Petugas</th>
                    <th>Total</th>
                    <th>Status Pengerjaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                if (mysqli_num_rows($query) > 0) {

                    while ($data = mysqli_fetch_assoc($query)) {
                ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td>
                                <?php echo htmlspecialchars($data['tanggal']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($data['nama_pelanggan']); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($data['nama_lengkap']); ?>
                            </td>
                            <td>
                                Rp <?php echo number_format($data['total'], 0, ',', '.'); ?>
                            </td>
                            <td>
                                <?php echo htmlspecialchars($data['status_pengerjaan']); ?>
                            </td>
                        <td>
    
    <!-- Tombol Detail -->
<a href="detail_transaksi.php?id=<?php echo $data['id_transaksi']; ?>"
   style="
       display: inline-block;
       color: black !important;
       background-color: #efefef;
       border: 1px solid #767676;
       border-radius: 2px;
       padding: 2px 8px;
       text-decoration: none;
       margin-right: 5px;
   ">
    Detail
</a>
    <!-- Tombol Hapus -->
    <form action="hapus_transaksi.php" method="POST"
          onsubmit="return confirm('Yakin ingin menghapus transaksi ini?');"
          style="display: inline;">

        <input type="hidden" name="id"
               value="<?php echo $data['id_transaksi']; ?>">

        <button type="submit" name="hapus">
            Hapus
        </button>
    </form>
</td>

                        </tr>
                    <?php
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="7" align="center">
                            Belum ada transaksi.
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <br>
        <a href="dashboard.php">Kembali ke Dashboard</a>
    </div>
</body>
</html>

