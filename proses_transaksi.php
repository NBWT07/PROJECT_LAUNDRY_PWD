
<?php
require_once __DIR__ . "/cek_login.php";
require_once __DIR__ . "/koneksi.php";

// Memeriksa apakah data dikirim melalui tombol simpan
if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST['simpan'])) {
    header("Location: form_transaksi.php");
    exit;
}

// Mengambil data dari form
$tanggal = $_POST['tanggal'] ?? '';
$id_pelanggan = $_POST['id_pelanggan'] ?? '';
$id_user = $_SESSION['id_user'] ?? '';

$layanan = $_POST['layanan'] ?? [];
$jumlah = $_POST['jumlah'] ?? [];

$total = 0;
$daftar_error = [];
$daftar_detail = [];

// Validasi tanggal dan pelanggan
if (empty($tanggal)) {
    $daftar_error[] = "Tanggal transaksi harus diisi!";
}

if (empty($id_pelanggan) || !ctype_digit((string) $id_pelanggan)) {
    $daftar_error[] = "Pelanggan harus dipilih!";
}

if (empty($id_user) || !ctype_digit((string) $id_user)) {
    $daftar_error[] = "Data petugas tidak valid!";
}

// Memeriksa data layanan dan jumlah
if (!is_array($layanan) || !is_array($jumlah)) {
    $daftar_error[] = "Data layanan tidak valid!";
} elseif (count($layanan) != count($jumlah)) {
    $daftar_error[] = "Data layanan dan jumlah tidak sesuai!";
}

// Memeriksa setiap baris layanan
if (empty($daftar_error)) {

    for ($i = 0; $i < count($layanan); $i++) {

        // Melewati baris yang tidak digunakan
        if (empty($layanan[$i]) && empty($jumlah[$i])) {
            continue;
        }

        if (empty($layanan[$i]) || empty($jumlah[$i])) {
            $daftar_error[] = "Layanan dan jumlah harus diisi!";
            break;
        }

        if (!ctype_digit((string) $layanan[$i])) {
            $daftar_error[] = "ID layanan tidak valid!";
            break;
        }

        if (!ctype_digit((string) $jumlah[$i]) || (int) $jumlah[$i] <= 0) {
            $daftar_error[] = "Jumlah layanan harus berupa angka lebih dari 0!";
            break;
        }

        $id_layanan = (int) $layanan[$i];
        $qty = (int) $jumlah[$i];

        // Mengambil harga layanan dari database
        $query_layanan = "SELECT id_layanan, harga
                          FROM layanan
                          WHERE id_layanan = ?";

        $stmt_layanan = mysqli_prepare($koneksi, $query_layanan);

        mysqli_stmt_bind_param($stmt_layanan, "i", $id_layanan);
        mysqli_stmt_execute($stmt_layanan);

        $result_layanan = mysqli_stmt_get_result($stmt_layanan);
        $data_layanan = mysqli_fetch_assoc($result_layanan);

        mysqli_stmt_close($stmt_layanan);

        if (!$data_layanan) {
            $daftar_error[] = "Layanan tidak ditemukan!";
            break;
        }

        // Menghitung subtotal
        $subtotal = $data_layanan['harga'] * $qty;
        $total = $total + $subtotal;

        // Menyimpan sementara detail layanan
        $daftar_detail[] = [
            "id_layanan" => $id_layanan,
            "jumlah" => $qty,
            "subtotal" => $subtotal
        ];
    }
}

// Memastikan minimal ada satu layanan
if (empty($daftar_detail) && empty($daftar_error)) {
    $daftar_error[] = "Pilih minimal satu layanan!";
}

// Memeriksa pelanggan di database
if (empty($daftar_error)) {

    $query_cek = "SELECT id_pelanggan FROM pelanggan
                  WHERE id_pelanggan = ?";

    $stmt_cek = mysqli_prepare($koneksi, $query_cek);

    mysqli_stmt_bind_param($stmt_cek, "i", $id_pelanggan);
    mysqli_stmt_execute($stmt_cek);

    $result_cek = mysqli_stmt_get_result($stmt_cek);
    $pelanggan = mysqli_fetch_assoc($result_cek);

    mysqli_stmt_close($stmt_cek);

    if (!$pelanggan) {
        $daftar_error[] = "Pelanggan tidak ditemukan!";
    }
}

// Menyimpan transaksi jika semua data valid
if (empty($daftar_error)) {

    $query_transaksi = "INSERT INTO transaksi
                        (tanggal, id_user, id_pelanggan, total)
                        VALUES (?, ?, ?, ?)";

    $stmt_transaksi = mysqli_prepare($koneksi, $query_transaksi);

    mysqli_stmt_bind_param(
        $stmt_transaksi,
        "siii",
        $tanggal,
        $id_user,
        $id_pelanggan,
        $total
    );

    if (mysqli_stmt_execute($stmt_transaksi)) {

        $id_transaksi = mysqli_insert_id($koneksi);

        mysqli_stmt_close($stmt_transaksi);

        // Menyimpan detail transaksi
        $berhasil = true;

        $query_detail = "INSERT INTO detail_transaksi
                         (id_transaksi, id_layanan, jumlah, subtotal)
                         VALUES (?, ?, ?, ?)";

        $stmt_detail = mysqli_prepare($koneksi, $query_detail);

        if ($stmt_detail) {

            for ($i = 0; $i < count($daftar_detail); $i++) {

                $id_layanan = $daftar_detail[$i]['id_layanan'];
                $qty = $daftar_detail[$i]['jumlah'];
                $subtotal = $daftar_detail[$i]['subtotal'];

                mysqli_stmt_bind_param(
                    $stmt_detail,
                    "iiii",
                    $id_transaksi,
                    $id_layanan,
                    $qty,
                    $subtotal
                );

                if (!mysqli_stmt_execute($stmt_detail)) {
                    $berhasil = false;
                    break;
                }
            }

            mysqli_stmt_close($stmt_detail);

        } else {
            $berhasil = false;
        }

        if ($berhasil) {
            header("Location: detail_transaksi.php?id=" . $id_transaksi);
            exit;
        } else {
            echo "Transaksi berhasil dibuat, tetapi detail transaksi gagal disimpan.";
        }

    } else {

        mysqli_stmt_close($stmt_transaksi);
        echo "Transaksi gagal disimpan!";
    }

} else {

    foreach ($daftar_error as $error) {
        echo htmlspecialchars($error) . "<br>";
    }

    echo '<a href="form_transaksi.php">Kembali ke Form</a>';
}
?>
