<?php
require "cek_login.php";
require "koneksi.php";

$id = "";
$nama = "";
$harga = "";
$satuan = "kg";
$judul = "Tambah Layanan";

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($koneksi, $_GET['id']);
    $query = mysqli_query($koneksi, "SELECT * FROM layanan WHERE id_layanan='$id'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        $nama = $data['nama_layanan'];
        $harga = $data['harga'];
        $satuan = $data['satuan'];
        $judul = "Ubah Layanan";
    } else {
        $id = "";
    }
}

$halaman = "layanan";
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
  

    <div class="container container-sempit">
        <div class="card">
            <div class="page-header">
                <div>
                    <h2 class="page-title"><?php echo $judul; ?></h2>
                    <p class="page-subtitle">Tentukan nama layanan, tarif harga, dan satuan ukur.</p>
                </div>
            </div>

            <div id="pesan-validasi" class="pesan-error" style="display: none;"></div>

            <form action="proses_layanan.php" method="POST" onsubmit="return validasiLayanan()">
                <input type="hidden" name="id_layanan" value="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>">

                <div class="form-group">
                    <label for="nama_layanan">Nama Layanan</label>
                    <input type="text" id="nama_layanan" name="nama_layanan" value="<?php echo htmlspecialchars($nama, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: Cuci Setrika">
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label for="harga">Harga (Rp)</label>
                        <input type="text" id="harga" name="harga" value="<?php echo htmlspecialchars($harga, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Contoh: 10000">
                    </div>

                    <div class="form-group">
                        <label for="satuan">Satuan</label>
                        <select id="satuan" name="satuan">
                            <option value="kg" <?php if ($satuan == 'kg') echo 'selected'; ?>>kg</option>
                            <option value="pcs" <?php if ($satuan == 'pcs') echo 'selected'; ?>>pcs</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="simpan" class="btn">Simpan Layanan</button>
                    <a href="data_layanan.php" class="btn btn-sekunder">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
