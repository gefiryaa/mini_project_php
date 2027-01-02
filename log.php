<?php
session_start();
include_once "lib/fungsi.php";

// Halaman log hanya boleh diakses pengguna yang sudah login.
wajib_login();

$path = __DIR__ . "/log_aktivitas.txt";
$baris = is_file($path)
    ? file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)
    : [];

// Array associative untuk menghitung jumlah kejadian berdasarkan jenis aksi.
$rekap = [
    "Registrasi berhasil" => 0,
    "Login berhasil" => 0,
    "Login gagal" => 0,
    "Logout" => 0,
];

$aktivitas = [];

if ($baris !== false) {
    foreach ($baris as $baris_log) {
        // Format: [waktu] | aksi | keterangan
        $bagian = explode(" | ", $baris_log);
        if (count($bagian) < 3) {
            continue;
        }

        $waktu = trim($bagian[0]);
        $aksi = trim($bagian[1]);
        $keterangan = trim($bagian[2]);

        $aktivitas[] = [
            "waktu" => $waktu,
            "aksi" => $aksi,
            "keterangan" => $keterangan,
        ];

        if (!array_key_exists($aksi, $rekap)) {
            $rekap[$aksi] = 0;
        }
        $rekap[$aksi]++;
    }
}

// Tampilkan aktivitas terbaru di paling atas.
$aktivitas = array_reverse($aktivitas);

$label_rekap = [
    "Registrasi berhasil" => "Registrasi",
    "Login berhasil" => "Login Berhasil",
    "Login gagal" => "Login Gagal",
    "Logout" => "Logout",
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Aktivitas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard">
    <aside class="sidebar">
        <span class="brand">UserSpace</span>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="dashboard.php#daftar">Pengguna</a>
            <a href="log.php" class="active">Log Aktivitas</a>
        </nav>
        <a href="logout.php" class="logout">Logout</a>
    </aside>

    <main class="content">
        <header class="topbar">
            <div>
                <h1>Log Aktivitas</h1>
                <p>Riwayat registrasi, login, dan logout pengguna.</p>
            </div>
        </header>

        <section class="rekap" aria-label="Rekap aktivitas">
            <?php foreach ($rekap as $aksi => $jumlah): ?>
                <div class="card rekap-item">
                    <strong><?= (int) $jumlah; ?></strong>
                    <p><?= htmlspecialchars($label_rekap[$aksi]); ?></p>
                </div>
            <?php endforeach; ?>
        </section>

        <section class="card">
            <h2>Riwayat Aktivitas (<?= count($aktivitas); ?> kejadian)</h2>

            <table>
                <thead>
                    <tr><th>No</th><th>Waktu</th><th>Aksi</th><th>Keterangan</th></tr>
                </thead>
                <tbody>
                    <?php if (count($aktivitas) > 0): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($aktivitas as $item): ?>
                            <tr>
                                <td data-label="No"><?= $no++; ?></td>
                                <td data-label="Waktu"><?= htmlspecialchars($item["waktu"]); ?></td>
                                <td data-label="Aksi"><?= htmlspecialchars($item["aksi"]); ?></td>
                                <td data-label="Keterangan"><?= htmlspecialchars($item["keterangan"]); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="empty">Belum ada aktivitas tercatat.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
