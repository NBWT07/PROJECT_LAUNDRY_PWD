<?php
session_start();
if (isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Laundry</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-page">
        <div class="login-box">
            <div class="login-header">
                <div class="login-logo" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="2" width="18" height="20" rx="3"></rect>
                        <circle cx="12" cy="13" r="5"></circle>
                        <circle cx="12" cy="13" r="2"></circle>
                        <line x1="7" y1="6" x2="8" y2="6"></line>
                        <line x1="11" y1="6" x2="12" y2="6"></line>
                    </svg>
                </div>
                <h2>Sistem Informasi Laundry</h2>
                <p>Silakan masuk untuk mengelola transaksi laundry</p>
            </div>

            <?php if (isset($_GET['pesan'])) { ?>
                <div class="pesan-error">Username atau password salah!</div>
            <?php } ?>

            <div id="pesan-validasi" class="pesan-error" style="display: none;"></div>

            <form action="proses_login.php" method="POST" onsubmit="return validasiLogin()">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Masukkan username" autocomplete="username">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password">
                </div>

                <button type="submit" class="btn btn-full">Masuk</button>
            </form>
        </div>
    </div>

    <script src="js/script.js"></script>
</body>
</html>