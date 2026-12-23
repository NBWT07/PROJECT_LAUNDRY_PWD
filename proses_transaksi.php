<?php
require "cek_login.php";
require "koneksi.php";

// 1. Memeriksa apakah data dikirim melalui tombol simpan
if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['simpan'])) {
    header("Location: form_transaksi.php");
    exit;
}

// 2. Mengambil data dari form
$tanggal = $_POST['tanggal'] ?? '';
$id_pelanggan = $_POST['id_pelanggan'] ?? '';
$id_user = $_SESSION['id_user'] ?? '';

$layanan = $_POST['layanan'] ?? [];
$jumlah = $_POST['jumlah'] ?? [];

// 3. Validasi data transaksi
if (empty($tanggal) || empty($id_pelanggan) || empty($layanan)) {
    die("Data transaksi belum lengkap.");
}

if (!ctype_digit((string) $id_pelanggan) ||
    !ctype_digit((string) $id_user)) {
    die("ID pelanggan atau petugas tidak valid.");
}

if (count($layanan) != count($jumlah)) {
    die("Data layanan dan jumlah tidak sesuai.");
}

// 4. Memulai transaksi database
mysqli_begin_transaction($koneksi);

try {

    // 5. Menyimpan data utama transaksi
    $sql = "INSERT INTO transaksi
            (tanggal, id_user, id_pelanggan, total)
            VALUES (?, ?, ?, 0)";

    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sii",
        $tanggal,
        $id_user,
        $id_pelanggan
    );

    mysqli_stmt_execute($stmt);

    // Mengambil ID transaksi yang baru saja disimpan
    $id_transaksi = mysqli_insert_id($koneksi);

    mysqli_stmt_close($stmt);

    // 6. Menghitung subtotal setiap layanan
    $total = 0;
    $jumlah_item = 0;

    for ($i = 0; $i < count($layanan); $i++) {

        $id_layanan = $layanan[$i];
        $jml = $jumlah[$i];

        // Memeriksa ID layanan dan jumlah
        if (!ctype_digit((string) $id_layanan) ||
            !ctype_digit((string) $jml) ||
            $jml <= 0) {
            continue;
        }

        // Mengambil harga layanan dari database
        $sql = "SELECT harga FROM layanan WHERE id_layanan = ?";
        $stmt = mysqli_prepare($koneksi, $sql);

        mysqli_stmt_bind_param($stmt, "i", $id_layanan);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);
        $data = mysqli_fetch_assoc($hasil);

        mysqli_stmt_close($stmt);

        // Memeriksa apakah layanan tersedia
        if (!$data) {
            throw new Exception("Layanan tidak ditemukan.");
        }

        // Menghitung subtotal
        $subtotal = $data['harga'] * $jml;
        $total = $total + $subtotal;

        // 7. Menyimpan rincian layanan
        $sql = "INSERT INTO detail_transaksi
                (id_transaksi, id_layanan, jumlah, subtotal)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($koneksi, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "iiii",
            $id_transaksi,
            $id_layanan,
            $jml,
            $subtotal
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $jumlah_item++;
    }

    // 8. Memastikan minimal ada satu layanan
    if ($jumlah_item == 0) {
        throw new Exception("Pilih minimal satu layanan.");
    }

    // 9. Memperbarui total harga transaksi
    $sql = "UPDATE transaksi
            SET total = ?
            WHERE id_transaksi = ?";

    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "ii",
        $total,
        $id_transaksi
    );

    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // 10. Menyimpan seluruh perubahan ke database
    mysqli_commit($koneksi);

    // 11. Mengarahkan ke halaman detail transaksi
    header("Location: detail_transaksi.php?id=" . $id_transaksi);
    exit;

} catch (Throwable $e) {

    // Membatalkan penyimpanan jika terjadi kesalahan
    mysqli_rollback($koneksi);

    die("Transaksi gagal disimpan: " .
        htmlspecialchars($e->getMessage()));
}
?>
