<?php
require "cek_login.php";
require "koneksi.php";

$cari_input = "";
$cari = "";
if (isset($_GET['cari'])) {
    $cari_input = $_GET['cari'];
    $cari = mysqli_real_escape_string($koneksi, $cari_input);
}

$query = mysqli_query($koneksi, "SELECT * FROM pelanggan
    WHERE nama_pelanggan LIKE '%$cari%' OR no_hp LIKE '%$cari%'
    ORDER BY id_pelanggan DESC");

$halaman = "pelanggan";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - Sistem Informasi Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container">
        <div class="card">
            <div class="page-header">
                <div>
                    <h2 class="page-title">Data Pelanggan</h2>
                    <p class="page-subtitle">Kelola daftar pelanggan laundry dan informasi kontak.</p>
                </div>
                <a href="form_pelanggan.php" class="btn">+ Tambah Pelanggan</a>
            </div>

            <?php if (isset($_GET['pesan'])) { ?>
                <?php if ($_GET['pesan'] == "gagal_hapus") { ?>
                    <div class="pesan-error">Pelanggan tidak bisa dihapus karena sudah dipakai di transaksi.</div>
                <?php } else { ?>
                    <div class="pesan-sukses">Data pelanggan berhasil diproses.</div>
                <?php } ?>
            <?php } ?>

            <form method="GET" action="data_pelanggan.php" class="baris-filter">
                <div class="filter-input">
                    <label for="cari">Cari Pelanggan</label>
                    <input type="text" id="cari" name="cari" value="<?php echo htmlspecialchars($cari_input, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Ketik nama atau nomor HP...">
                </div>
                <button type="submit" class="btn">Cari</button>
                <?php if ($cari !== "") { ?>
                    <a href="data_pelanggan.php" class="btn btn-sekunder">Reset</a>
                <?php } ?>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pelanggan</th>
                            <th>No HP</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query) == 0) { ?>
                        <tr>
                            <td colspan="5" class="empty-state">Data pelanggan tidak ditemukan.</td>
                        </tr>
                        <?php } else { ?>
                            <?php $no = 1; ?>
                            <?php while ($row = mysqli_fetch_assoc($query)) { ?>
                            <tr>
                                <td><?php echo $no; ?></td>
                                <td><strong><?php echo htmlspecialchars($row['nama_pelanggan'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                                <td><?php echo htmlspecialchars($row['no_hp'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo htmlspecialchars($row['alamat'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <div class="aksi-grup">
                                        <a href="form_pelanggan.php?id=<?php echo $row['id_pelanggan']; ?>" class="btn btn-kecil">Ubah</a>
                                        <a href="proses_pelanggan.php?hapus=<?php echo $row['id_pelanggan']; ?>" class="btn btn-hapus btn-kecil" onclick="return konfirmasiHapus()">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                            <?php $no++; ?>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
