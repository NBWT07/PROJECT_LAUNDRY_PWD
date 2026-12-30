<?php
session_start();
require_once __DIR__ . "/koneksi.php";

// 1. Ambil input dari form
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? ''; // jangan di-trim

if ($username === '' || $password === '') {
    $_SESSION['login_error'] = "Username dan password wajib diisi.";
    header("Location: login.php");
    exit;
}

// 2. Cari user berdasarkan username (prepared statement)
$query = "SELECT id_user, username, password, nama_lengkap FROM user WHERE username = ?";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$hasil = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

// 3. Verifikasi password
if ($user && password_verify($password, $user['password'])) {

    // Cegah session fixation
    session_regenerate_id(true);

    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

    header("Location: dashboard.php");
    exit;
}

// 4. Gagal (pesan sengaja dibuat umum)
$_SESSION['login_error'] = "Username atau password salah.";
header("Location: login.php");
exit;