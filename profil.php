<?php
require_once __DIR__ . "/cek_login.php";
require_once __DIR__ . "/koneksi.php";

$id_user = $_SESSION['id_user'];

// Pesan dari proses_profil.php (tampil sekali saja)
$pesan_sukses = $_SESSION['profil_sukses'] ?? '';
$pesan_error = $_SESSION['profil_error'] ?? '';
$_SESSION['profil_sukses'] = '';
$_SESSION['profil_error'] = '';

// Ambil data petugas yang sedang login
$query = "SELECT nama_lengkap, username FROM user WHERE id_user = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_user);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Petugas - Sistem Informasi Laundry</title>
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
        <?php if ($pesan_sukses !== '') { ?>
            <div class="pesan-sukses"><?php echo htmlspecialchars($pesan_sukses); ?></div>
        <?php } ?>
        <?php if ($pesan_error !== '') { ?>
            <div class="pesan-error"><?php echo htmlspecialchars($pesan_error); ?></div>
        <?php } ?>

        <div>
            <div class="card setengah">
                <h2>Ubah Data Profil</h2>
                <form action="proses_profil.php" method="post">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" maxlength="100" value="<?php echo htmlspecialchars($data['nama_lengkap']); ?>">

                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" maxlength="50" value="<?php echo htmlspecialchars($data['username']); ?>">

                    <p id="pesan_profil" class="teks-error"></p>
                    <button type="submit" name="simpan_profil" id="tombol_simpan_profil" class="btn">Simpan Profil</button>
                </form>
            </div>

            <div class="card setengah">
                <h2>Ubah Password</h2>
                <form action="proses_profil.php" method="post">
                    <label for="password_lama">Password Lama</label>
                    <input type="password" id="password_lama" name="password_lama" maxlength="100">

                    <label for="password_baru">Password Baru</label>
                    <input type="password" id="password_baru" name="password_baru" maxlength="100">

                    <label for="konfirmasi_password">Konfirmasi Password Baru</label>
                    <input type="password" id="konfirmasi_password" name="konfirmasi_password" maxlength="100">

                    <p id="pesan_password" class="teks-error"></p>
                    <button type="submit" name="ubah_password" id="tombol_ubah_password" class="btn">Perbarui Password</button>
                </form>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>