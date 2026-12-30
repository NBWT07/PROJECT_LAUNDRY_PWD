<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: form_pelanggan.php');
    exit();
}

$id = isset($_POST['id']) ? trim($_POST['id']) : '';
$nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$harga = isset($_POST['harga']) ? trim($_POST['harga']) : '';
$satuan = isset($_POST['satuan']) ? trim($_POST['satuan']) : '';

$daftar_layanan = array (
    'id' => $id_layanan,
    'nama' => $nama_layanan,
    'harga' => $harga,
    'satuan' => $satuan
);

if (empty($id_layanan)) {
    $error_message[] = "Id Layanan tidak boleh kosong.";
} else if(strlen($id_layanan) > 10) {
    $error_message[] = "Id layanan tidak boleh lebih dari 10 karakter.";
}

if (empty($nama_layanan)) {
    $error_message[] = "Nama Layanan tidak boleh kosong.";
} else if(strlen($nama_layanan) > 100) {
    $error_message[] = "Nama Layanan tidak boleh lebih dari 100 karakter.";
}

if (empty($harga)) {
    $error_message[] = "Harga tidak boleh kosong.";
} else if(strlen($harga) > 15) {
    $error_message[] = "Harga tidak boleh lebih dari 15 karakter.";
}

if (empty($satuan)) {
    $error_message[] = "Satuan tidak boleh kosong.";
} else if(strlen($satuan) > 100) {
    $error_message[] = "Satuan tidak boleh lebih dari 100 karakter.";
}

$berhasil = false;
$pesan_db = '';
if (empty($error_message)) {
    
    require_once "koneksi.php";

    $sql = "INSERT INTO layanan (id_layanan, nama_layanan, harga, satuan) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ssss", $id_layanan, $nama_layanan, $harga, $satuan);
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