<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['id_user'])) {
    header("Location: dashboard.php");
    exit;
}

// Pesan error dari proses_login.php (tampil sekali saja)
$error = $_SESSION['login_error'] ?? '';
$_SESSION['login_error'] = '';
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

        <?php if ($error !== '') { ?>
            <div class="pesan-error"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <form action="proses_login.php" method="post">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" maxlength="50" autofocus>

            <label for="password">Password</label>
            <input type="password" name="password" id="password" maxlength="100">

            <p id="pesan_login" class="teks-error"></p>

            <button type="submit" id="tombol_login" class="btn">Masuk</button>
        </form>
    </div>

    <script src="js/script.js"></script>
</body>
</html>