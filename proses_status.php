<?php
require_once __DIR__ . "/cek_login.php";
require_once __DIR__ . "/koneksi.php";

$daftar_status = ['Diterima', 'Dicuci', 'Disetrika', 'Selesai', 'Diambil'];

$id_transaksi = $_POST['id_transaksi'] ?? '';
$status = $_POST['status_pengerjaan'] ?? '';

// Hanya proses jika ID berupa angka dan status ada di daftar
if (ctype_digit($id_transaksi) && in_array($status, $daftar_status, true)) {
    $query = "UPDATE transaksi SET status_pengerjaan = ? WHERE id_transaksi = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "si", $status, $id_transaksi);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}

header("Location: status_pengerjaan.php");
exit;