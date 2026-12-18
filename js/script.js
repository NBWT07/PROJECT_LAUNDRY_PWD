// ===== BAGIAN NAUFAL: LOGIN =====
function validasiLogin() {
    var username = document.getElementById("username").value;
    var password = document.getElementById("password").value;

    if (username == "" || password == "") {
        alert("Username dan password wajib diisi!");
        return false;
    }
    return true;
}

// ===== BAGIAN NAUFAL: PROFIL =====
function validasiProfil() {
    var nama = document.getElementById("nama_lengkap").value;
    var username = document.getElementById("username").value;

    if (nama == "" || username == "") {
        alert("Nama lengkap dan username wajib diisi!");
        return false;
    }
    return true;
}

function validasiPassword() {
    var lama = document.getElementById("password_lama").value;
    var baru = document.getElementById("password_baru").value;
    var konfirmasi = document.getElementById("konfirmasi_password").value;

    if (lama == "" || baru == "" || konfirmasi == "") {
        alert("Semua kolom password wajib diisi!");
        return false;
    }
    if (baru.length < 4) {
        alert("Password baru minimal 4 karakter!");
        return false;
    }
    if (baru != konfirmasi) {
        alert("Konfirmasi password baru tidak sesuai!");
        return false;
    }
    return true;
}