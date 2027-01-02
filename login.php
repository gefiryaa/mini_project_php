<?php
session_start();
include_once "lib/fungsi.php";

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$flash = tampilkan_flash();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pengguna</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth">
    <main class="auth-card">
        <h1>Selamat datang</h1>
        <p class="subtitle">Masuk untuk melihat daftar pengguna.</p>

        <?php if ($flash !== null): ?>
            <?php foreach ($flash as $item): ?>
                <div class="flash flash-<?= htmlspecialchars($item["tipe"]); ?>" role="alert">
                    <?= htmlspecialchars($item["pesan"]); ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <form action="login_proses.php" method="POST">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" autocomplete="email" required>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
            <button type="submit" class="btn btn-block">Login</button>
        </form>

        <p class="auth-foot">Belum punya akun? <a href="registrasi.php">Daftar di sini</a></p>
    </main>
</body>
</html>