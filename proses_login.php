<?php
session_start();
require "koneksi.php";

global $koneksi;

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

$query = mysqli_query($koneksi, "SELECT * FROM user WHERE username='$username' AND password='$password'");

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