<?php
require "cek_login.php";
require "koneksi.php";

$id_user = $_SESSION['id_user'];

$query = mysqli_query($koneksi, "SELECT nama_lengkap, username FROM user WHERE id_user='$id_user'");
$data = mysqli_fetch_assoc($query);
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
        <a href="logout.php">Logout (<?php echo $_SESSION['nama_lengkap']; ?>)</a>
    </div>

    <div class="container">
        <?php if (isset($_GET['pesan'])) { ?>
            <?php if ($_GET['pesan'] == "profil_sukses") { ?>
                <div class="pesan-sukses">Data profil berhasil diperbarui.</div>
            <?php } elseif ($_GET['pesan'] == "password_sukses") { ?>
                <div class="pesan-sukses">Password berhasil diubah.</div>
            <?php } elseif ($_GET['pesan'] == "username_terpakai") { ?>
                <div class="pesan-error">Username sudah dipakai akun lain.</div>
            <?php } elseif ($_GET['pesan'] == "password_lama_salah") { ?>
                <div class="pesan-error">Password lama salah!</div>
            <?php } elseif ($_GET['pesan'] == "password_tidak_sama") { ?>
                <div class="pesan-error">Konfirmasi password baru tidak sesuai!</div>
            <?php } ?>
        <?php } ?>

        <div class="profil-grid">
            <div class="card">
                <h2>Ubah Data Profil</h2>
                <form action="proses_profil.php" method="POST" onsubmit="return validasiProfil()">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo $data['nama_lengkap']; ?>">

                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo $data['username']; ?>">

                    <button type="submit" name="simpan_profil" class="btn">Simpan Profil</button>
                </form>
            </div>

            <div class="card">
                <h2>Ubah Password</h2>
                <form action="proses_profil.php" method="POST" onsubmit="return validasiPassword()">
                    <label for="password_lama">Password Lama</label>
                    <input type="password" id="password_lama" name="password_lama">

                    <label for="password_baru">Password Baru</label>
                    <input type="password" id="password_baru" name="password_baru">

                    <label for="konfirmasi_password">Konfirmasi Password Baru</label>
                    <input type="password" id="konfirmasi_password" name="konfirmasi_password">

                    <button type="submit" name="ubah_password" class="btn">Perbarui Password</button>
                </form>
            </div>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>