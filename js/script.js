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