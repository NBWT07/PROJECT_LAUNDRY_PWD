<?php
require "cek_login.php";
require "koneksi.php";

$id_user = $_SESSION['id_user'];

// Ubah nama lengkap dan username
if (isset($_POST['simpan_profil'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);

    $cek = mysqli_query($koneksi, "SELECT id_user FROM user WHERE username='$username' AND id_user <> '$id_user'");
    if (mysqli_num_rows($cek) > 0) {
        header("Location: profil.php?pesan=username_terpakai");
        exit;
    }

    mysqli_query($koneksi, "UPDATE user SET nama_lengkap='$nama', username='$username' WHERE id_user='$id_user'");
    $_SESSION['nama_lengkap'] = $_POST['nama_lengkap'];

    header("Location: profil.php?pesan=profil_sukses");
    exit;
}

// Ubah password
if (isset($_POST['ubah_password'])) {
    $lama = $_POST['password_lama'];
    $baru = $_POST['password_baru'];
    $konfirmasi = $_POST['konfirmasi_password'];

    if ($baru != $konfirmasi) {
        header("Location: profil.php?pesan=password_tidak_sama");
        exit;
    }

    $query = mysqli_query($koneksi, "SELECT password FROM user WHERE id_user='$id_user'");
    $data = mysqli_fetch_assoc($query);

    if ($data['password'] != $lama) {
        header("Location: profil.php?pesan=password_lama_salah");
        exit;
    }

    $baru_sql = mysqli_real_escape_string($koneksi, $baru);
    mysqli_query($koneksi, "UPDATE user SET password='$baru_sql' WHERE id_user='$id_user'");

    header("Location: profil.php?pesan=password_sukses");
    exit;
}

header("Location: profil.php");
exit;
?>