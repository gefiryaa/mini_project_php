<?php
include_once "lib/fungsi.php";
require_once "koneksi.php";

$flash = tampilkan_flash();
$old = $_SESSION["old_input"] ?? ["nama" => "", "email" => ""];
unset($_SESSION["old_input"]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Pengguna</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth">
    <main class="auth-card">
        <h1>Buat akun baru</h1>
        <p class="subtitle">Isi data berikut. Password minimal 8 karakter.</p>

        <?php if ($flash !== null && count($flash) > 0): ?>
            <div class="flash flash-danger" role="alert">
                <strong>Terdapat <?= count($flash); ?> kesalahan:</strong>
                <ul class="flash-list">
                    <?php foreach ($flash as $item): ?>
                        <li><?= htmlspecialchars($item["pesan"]); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- novalidate: agar seluruh validasi server tampil sekaligus sebagai daftar -->
        <form action="proses_registrasi.php" method="POST" novalidate>
            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" autocomplete="name" required value="<?= htmlspecialchars($old["nama"]); ?>">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" autocomplete="email" required value="<?= htmlspecialchars($old["email"]); ?>">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password" required>
            <label for="konfirmasi_password">Konfirmasi Password</label>
            <input type="password" id="konfirmasi_password" name="konfirmasi_password" autocomplete="new-password" required>
            <button type="submit" class="btn btn-block">Daftar</button>
        </form>

        <p class="auth-foot">Sudah punya akun? <a href="login.php">Login di sini</a></p>
    </main>
</body>
</html>
