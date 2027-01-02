<?php
declare(strict_types=1);

// Pastikan session aktif sebelum membaca/menyimpan flash atau data login.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Simpan pesan flash ke session.
 * Flash message hanya akan ditampilkan sekali oleh tampilkan_flash().
 */
function set_flash(string $pesan, string $tipe = "danger"): void
{
    $_SESSION["flash"][] = [
        "pesan" => $pesan,
        "tipe" => $tipe,
    ];
}

/**
 * Ambil seluruh pesan flash lalu hapus dari session (sekali tampil).
 *
 * @return array<int, array{pesan: string, tipe: string}>|null
 */
function tampilkan_flash(): ?array
{
    if (empty($_SESSION["flash"])) {
        return null;
    }

    $daftar_pesan = $_SESSION["flash"];
    unset($_SESSION["flash"]);

    return $daftar_pesan;
}

/**
 * Catat aktivitas ke log_aktivitas.txt.
 * Format tiap baris: [Y-m-d H:i:s] | aksi | keterangan
 * Password asli tidak pernah dicatat.
 */
function catat_log(string $aksi, string $keterangan): void
{
    $path = __DIR__ . "/../log_aktivitas.txt";

    // Jaga agar pemisah " | " tidak rusak oleh isi teks.
    $aksi = str_replace(["|", "\r", "\n"], " ", $aksi);
    $keterangan = str_replace(["|", "\r", "\n"], " ", $keterangan);

    $baris = "[" . date("Y-m-d H:i:s") . "] | "
        . trim($aksi) . " | " . trim($keterangan) . PHP_EOL;

    $berkas = fopen($path, "a");
    if ($berkas === false) {
        return;
    }

    if (flock($berkas, LOCK_EX)) {
        fwrite($berkas, $baris);
        flock($berkas, LOCK_UN);
    }

    fclose($berkas);
}

/**
 * Proteksi halaman: jika belum login, arahkan ke login.php.
 */
function wajib_login(): void
{
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}
