<?php
session_start();
require_once __DIR__ . "/koneksi.php";
global $koneksi;

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

$stmt = mysqli_prepare($koneksi, "SELECT * FROM user WHERE username = ? AND password = ?");
mysqli_stmt_bind_param($stmt, "ss", $username, $password);
mysqli_stmt_execute($stmt);
$query = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($query) == 1) {
    $data = mysqli_fetch_assoc($query);
    $_SESSION['id_user'] = $data['id_user'];
    $_SESSION['nama_lengkap'] = $data['nama_lengkap'];
    header("Location: dashboard.php");
} else {
    header("Location: login.php?pesan=gagal");
}
exit;
?>