<?php
require_once __DIR__ . "/cek_login.php";
require_once __DIR__ . "/koneksi.php";

$id_user = $_SESSION['id_user'];

// ===== Ubah nama lengkap dan username =====
if (isset($_POST['simpan_profil'])) {
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $username = trim($_POST['username'] ?? '');

    if ($nama_lengkap === '' || $username === '') {
        $_SESSION['profil_error'] = "Nama lengkap dan username wajib diisi.";
        header("Location: profil.php");
        exit;
    }

    // Cek apakah username sudah dipakai akun lain
    $query = "SELECT id_user FROM user WHERE username = ? AND id_user != ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "si", $username, $id_user);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $dipakai = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if ($dipakai) {
        $_SESSION['profil_error'] = "Username sudah dipakai akun lain.";
        header("Location: profil.php");
        exit;
    }

    $query = "UPDATE user SET nama_lengkap = ?, username = ? WHERE id_user = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ssi", $nama_lengkap, $username, $id_user);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $_SESSION['nama_lengkap'] = $nama_lengkap;
    $_SESSION['username'] = $username;
    $_SESSION['profil_sukses'] = "Data profil berhasil diperbarui.";
    header("Location: profil.php");
    exit;
}

// ===== Ubah password =====
if (isset($_POST['ubah_password'])) {
    $password_lama = $_POST['password_lama'] ?? '';
    $password_baru = $_POST['password_baru'] ?? '';
    $konfirmasi = $_POST['konfirmasi_password'] ?? '';

    if ($password_lama === '' || $password_baru === '' || $konfirmasi === '') {
        $_SESSION['profil_error'] = "Semua kolom password wajib diisi.";
        header("Location: profil.php");
        exit;
    }

    if ($password_baru !== $konfirmasi) {
        $_SESSION['profil_error'] = "Konfirmasi password baru tidak sesuai.";
        header("Location: profil.php");
        exit;
    }

    // Ambil hash password lama dari database
    $query = "SELECT password FROM user WHERE id_user = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_user);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($hasil);
    mysqli_stmt_close($stmt);

    if (!$user || !password_verify($password_lama, $user['password'])) {
        $_SESSION['profil_error'] = "Password lama salah.";
        header("Location: profil.php");
        exit;
    }

    $hash_baru = password_hash($password_baru, PASSWORD_DEFAULT);

    $query = "UPDATE user SET password = ? WHERE id_user = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "si", $hash_baru, $id_user);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    $_SESSION['profil_sukses'] = "Password berhasil diubah.";
    header("Location: profil.php");
    exit;
}

header("Location: profil.php");
exit;