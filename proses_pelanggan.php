<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form_pelanggan.php');
    exit();
}

$id_pelanggan = isset($_POST['id_pelanggan']) ? trim($_POST['id_pelanggan']) : '';
$nama_pelanggan = isset($_POST['nama_pelanggan']) ? trim($_POST['nama_pelanggan']) : '';
$no_hp = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
$alamat = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';

$daftar_pelanggan = array (
    'id_pelanggan' => $id_pelanggan,
    'nama_pelanggan' => $nama_pelanggan,
    'no_hp' => $no_hp,
    'alamat' => $alamat
);

if (empty($id_pelanggan)) {
    $error_message[] = "Id Pelanggan tidak boleh kosong.";
} else if(strlen($id_pelanggan) > 10) {
    $error_message[] = "Id Pelanggan tidak boleh lebih dari 10 karakter.";
}

if (empty($nama_pelanggan)) {
    $error_message[] = "Nama Pelanggan tidak boleh kosong.";
} else if(strlen($nama_pelanggan) > 100) {
    $error_message[] = "Nama Pelanggan tidak boleh lebih dari 100 karakter.";
}

if (empty($no_hp)) {
    $error_message[] = "Nomor HP tidak boleh kosong.";
} else if(strlen($no_hp) > 15) {
    $error_message[] = "Nomor HP tidak boleh lebih dari 15 karakter.";
}

if (empty($alamat)) {
    $error_message[] = "Alamat tidak boleh kosong.";
} else if(strlen($alamat) > 100) {
    $error_message[] = "Alamat tidak boleh lebih dari 100 karakter.";
}

$berhasil = false;
$pesan_db = '';
if (empty($error_message)) {
    
    require_once "koneksi.php";

    $sql = "INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, no_hp, alamat) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssss", $id_pelanggan, $nama_pelanggan, $no_hp, $alamat);
        if (mysqli_stmt_execute($stmt)) {
            $berhasil = true;
        } else {
            $pesan_db = "Gagal menyimpan data: " . mysqli_error($koneksi);
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = "Gagal menyiapkan statement: " . mysqli_error($koneksi);
    }
    mysqli_close($koneksi);

    if ($berhasil) {
        header("Location: form_pelanggan.php?status=success");
        exit();
    } else {
        $error_message[] = $pesan_db;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Penyimpanan Data</title>
   
</head>
<body>
    <?php if (!empty($error_message)) { ?>
        <h1>Data Tidak Valid</h1>
        <p class="gagal">Data belum dapat disimpan ke database. Perbaiki kesalahan berikut:</p>
            <ul>
                <?php foreach ($error_message as $pesan) { ?>
                    <li><?php echo htmlspecialchars($pesan); ?></li>
                <?php } ?>
            </ul>

    <?php } else { ?>
        <h1>Data Gagal Disimpan</h1>
        <p class="gagal">Terjadi kesalahan saat menyimpan data ke database.</p>
        <p>Pesan dari MySQL: <?php echo htmlspecialchars($pesan_db); ?></p>

        <?php } ?>
        
    <p><a href="form_pelanggan.php">Kembali ke Form Pendaftaran Anggota dan Perbaiki Data</a></p>
</body>
</html>