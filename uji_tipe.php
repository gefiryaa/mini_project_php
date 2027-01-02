<?php
declare(strict_types=1);

include_once "lib/fungsi.php";

/*
 * CATATAN TENTANG declare(strict_types=1):
 *
 * Di file ini kita sengaja memanggil set_flash(123), yaitu int untuk parameter
 * string. Karena uji_tipe.php memakai declare(strict_types=1), PHP menolak
 * konversi otomatis dan melempar TypeError yang kita tangkap di bawah.
 *
 * Jika declare(strict_types=1) DIHAPUS dari file ini, PHP menggunakan mode
 * coercive (longgar): int 123 akan otomatis diubah menjadi string "123",
 * set_flash() tetap berjalan normal, dan TypeError TIDAK akan muncul.
 *
 * Penting: declare(strict_types=1) yang ada di lib/fungsi.php hanya mengatur
 * pemanggilan fungsi yang dilakukan DI DALAM file lib/fungsi.php itu sendiri,
 * bukan pemanggilan dari file lain. Maka file pemanggil inilah yang menentukan
 * apakah pemeriksaan tipe ketat aktif atau tidak.
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uji Strict Typing</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth">
    <main class="auth-card">
        <h1>Uji Strict Typing</h1>
        <p class="subtitle">Memanggil <code>set_flash(123)</code> dengan argumen int, padahal parameter wajib bertipe string.</p>

        <?php
        try {
            set_flash(123); // Sengaja salah tipe untuk memicu TypeError
            echo '<div class="flash flash-success" role="alert">Tidak ada TypeError (mode longgar).</div>';
        } catch (TypeError $e) {
            echo '<div class="flash flash-danger" role="alert">';
            echo '<strong>TypeError berhasil ditangkap:</strong><br>';
            echo htmlspecialchars($e->getMessage());
            echo '</div>';
        }
        ?>

        <p class="auth-foot"><a href="login.php">Kembali ke login</a></p>
    </main>
</body>
</html>
