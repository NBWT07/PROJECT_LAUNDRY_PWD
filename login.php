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
    <div class="card login-box">
        <h2>Login Laundry</h2>

        <?php if (isset($_GET['pesan'])) { ?>
            <div class="pesan-error">Username atau password salah!</div>
        <?php } ?>

        <form action="proses_login.php" method="POST" onsubmit="return validasiLogin()">
            <label for="username">Username</label>
            <input type="text" id="username" name="username">

            <label for="password">Password</label>
            <input type="password" id="password" name="password">

            <button type="submit" class="btn">Masuk</button>
        </form>
    </div>

    <script src="js/script.js"></script>
</body>
</html>