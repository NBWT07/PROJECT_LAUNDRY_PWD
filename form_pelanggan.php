<?php
require "cek_login.php";
require "koneksi.php";

$id = "";
$nama = "";
$no_hp = "";
$alamat = "";
$judul = "Tambah Pelanggan";

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query = mysqli_query($koneksi, "SELECT * FROM pelanggan WHERE id_pelanggan='$id'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $nama = $data['nama_pelanggan'];
        $no_hp = $data['no_hp'];
        $alamat = $data['alamat'];
        $judul = "Ubah Pelanggan";
    } else {
        $id = "";
    }
}

$halaman = "pelanggan";
?>

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $judul; ?> - Sistem Informasi Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php include "navbar.php"; ?>

    <div class="container container-sempit">
        <div class="card">
            <div class="page-header">
                <div>
                    <h2 class="page-title"><?php echo $judul; ?></h2>
                    <p class="page-subtitle">Lengkapi data pelanggan dengan benar.</p>
                </div>
            </div>

            <div id="pesan-validasi" class="pesan-error" style="display: none;"></div>

            <form action="proses_pelanggan.php" method="POST" onsubmit="return validasiPelanggan()">
                <input type="hidden" name="id_pelanggan" value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="form-group">
                    <label for="nama_pelanggan">Nama Pelanggan</label>
                    <input type="text" id="nama_pelanggan" name="nama_pelanggan" value="<?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: Budi Santoso">
                </div>

                <div class="form-group">
                    <label for="no_hp">No HP</label>
                    <input type="text" id="no_hp" name="no_hp" value="<?php echo htmlspecialchars($no_hp, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: 081234567890">
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap pelanggan"><?php echo htmlspecialchars($alamat, ENT_QUOTES, 'UTF-8'); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" name="simpan" class="btn">Simpan Data</button>
                    <a href="data_pelanggan.php" class="btn btn-sekunder">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>