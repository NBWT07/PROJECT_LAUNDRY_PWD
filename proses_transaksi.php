<?php
require_once "cek_login.php";
require_once "koneksi.php";

// Memeriksa tombol simpan
if (isset($_POST['simpan'])) {

    $tanggal = $_POST['tanggal'];
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_user = $_SESSION['id_user'];

    $layanan = $_POST['layanan'];
    $jumlah = $_POST['jumlah'];

    $total = 0;
    $daftar_error = [];

    // Validasi tanggal dan pelanggan
    if (empty($tanggal)) {
        $daftar_error[] = "Tanggal transaksi harus diisi!";
    }

    if (empty($id_pelanggan) || !ctype_digit($id_pelanggan)) {
        $daftar_error[] = "Pelanggan harus dipilih!";
    }

    if (empty($id_user)) {
        $daftar_error[] = "Data petugas tidak ditemukan!";
    }

    if (!is_array($layanan) || !is_array($jumlah)) {
        $daftar_error[] = "Data layanan tidak valid!";
    }

    if (count($layanan) != count($jumlah)) {
        $daftar_error[] = "Data layanan dan jumlah tidak sesuai!";
    }

    // Memeriksa jumlah layanan
    $jumlah_dipilih = 0;

    if (empty($daftar_error)) {
        for ($i = 0; $i < count($layanan); $i++) {

            if (!ctype_digit((string)$layanan[$i])) {
                $daftar_error[] = "ID layanan tidak valid!";
                break;
            }

            if (!ctype_digit((string)$jumlah[$i])) {
                $daftar_error[] = "Jumlah layanan harus berupa angka!";
                break;
            }

            if ($jumlah[$i] > 0) {
                $jumlah_dipilih++;
            }
        }

        if ($jumlah_dipilih == 0) {
            $daftar_error[] = "Pilih minimal satu layanan!";
        }
    }

    // Jika tidak ada error
    if (empty($daftar_error)) {

        // Memeriksa pelanggan di database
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

    // Memeriksa layanan dan harga sebelum menyimpan transaksi
    $daftar_detail = [];

    if (empty($daftar_error)) {

        for ($i = 0; $i < count($layanan); $i++) {

            if ($jumlah[$i] > 0) {

                $id_layanan = $layanan[$i];
                $qty = $jumlah[$i];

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
                } else {

                    $subtotal = $data_layanan['harga'] * $qty;
                    $total = $total + $subtotal;

                    $daftar_detail[] = [
                        "id_layanan" => $id_layanan,
                        "jumlah" => $qty,
                        "subtotal" => $subtotal
                    ];
                }
            }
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

} else {
    header("Location: form_transaksi.php");
    exit;
}
?>
