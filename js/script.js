// ===== BAGIAN NAUFAL: VALIDASI LOGIN =====
const tombolLogin = document.getElementById("tombol_login");

if (tombolLogin) {
    tombolLogin.addEventListener("click", function (event) {
        const username = document.getElementById("username").value;
        const password = document.getElementById("password").value;
        const pesan = document.getElementById("pesan_login");

        if (username === "" || password === "") {
            pesan.textContent = "Username dan password wajib diisi!";
            event.preventDefault();
        } else {
            pesan.textContent = "";
        }
    });
}

// ===== BAGIAN NAUFAL: VALIDASI PROFIL =====
const tombolSimpanProfil = document.getElementById("tombol_simpan_profil");

if (tombolSimpanProfil) {
    tombolSimpanProfil.addEventListener("click", function (event) {
        const nama = document.getElementById("nama_lengkap").value;
        const username = document.getElementById("username").value;
        const pesan = document.getElementById("pesan_profil");

        if (nama === "" || username === "") {
            pesan.textContent = "Nama lengkap dan username wajib diisi!";
            event.preventDefault();
        } else {
            pesan.textContent = "";
        }
    });
}

// ===== BAGIAN NAUFAL: VALIDASI UBAH PASSWORD =====
const tombolUbahPassword = document.getElementById("tombol_ubah_password");

if (tombolUbahPassword) {
    tombolUbahPassword.addEventListener("click", function (event) {
        const lama = document.getElementById("password_lama").value;
        const baru = document.getElementById("password_baru").value;
        const konfirmasi = document.getElementById("konfirmasi_password").value;
        const pesan = document.getElementById("pesan_password");

        if (lama === "" || baru === "" || konfirmasi === "") {
            pesan.textContent = "Semua kolom password wajib diisi!";
            event.preventDefault();
        } else if (baru !== konfirmasi) {
            pesan.textContent = "Konfirmasi password baru tidak sesuai!";
            event.preventDefault();
        } else {
            pesan.textContent = "";
        }
    });
}

// ===== BAGIAN KIKIT: PERHITUNGAN TRANSAKSI =====

const formTransaksi = document.getElementById("form-transaksi");
if (formTransaksi) {
    // Fungsi menghitung subtotal dan total
    function hitungTotal() {
        const daftarBaris = document.querySelectorAll("#daftar-layanan tr");
        let total = 0;
        daftarBaris.forEach(function (baris) {
            const pilihanLayanan = baris.querySelector(".layanan");
            const inputJumlah = baris.querySelector(".jumlah");
            const tampilanSubtotal = baris.querySelector(".subtotal");
            const harga = Number(
                pilihanLayanan.selectedOptions[0].dataset.harga || 0
            );
            const jumlah = Number(inputJumlah.value || 0);
            const subtotal = harga * jumlah;
            tampilanSubtotal.textContent = subtotal.toLocaleString("id-ID");
            total += subtotal;
        });
        document.getElementById("total").textContent =
            total.toLocaleString("id-ID");
    }

    // Menghitung ulang ketika layanan atau jumlah berubah
    formTransaksi.addEventListener("change", hitungTotal);
    formTransaksi.addEventListener("input", hitungTotal);

    // Validasi sebelum transaksi dikirim
    formTransaksi.addEventListener("submit", function (event) {
        const daftarBaris = document.querySelectorAll("#daftar-layanan tr");
        let adaLayanan = false;
        let dataTidakLengkap = false;
        daftarBaris.forEach(function (baris) {
            const pilihanLayanan = baris.querySelector(".layanan").value;
            const jumlah = baris.querySelector(".jumlah").value;

            // Melewati baris yang kosong
            if (pilihanLayanan === "" && jumlah === "") {
                return;
            }
            // Memeriksa layanan dan jumlah
            if (pilihanLayanan === "" || jumlah === "") {
                dataTidakLengkap = true;
                return;
            }
            if (Number(jumlah) <= 0 || !Number.isInteger(Number(jumlah))) {
                dataTidakLengkap = true;
                return;
            }
            adaLayanan = true;

        });

        if (!adaLayanan) {
            alert("Pilih minimal satu layanan terlebih dahulu!");
            event.preventDefault();

        } else if (dataTidakLengkap) {
            alert("Pastikan semua layanan dan jumlah sudah diisi dengan benar!");
            event.preventDefault();
        }

    });
    // Menghitung total saat halaman pertama kali dibuka
    hitungTotal();
}