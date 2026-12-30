<?php
session_start();
require_once "koneksi.php";

// Proteksi halaman dashboard
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Pencarian pengguna
$cari = isset($_GET["cari"]) ? trim($_GET["cari"]) : "";

if ($cari !== "") {
    $query = mysqli_prepare(
        $conn,
        "SELECT nama, email, tanggal_daftar
         FROM users
         WHERE nama LIKE ?
         ORDER BY id DESC"
    );

    $keyword = "%" . $cari . "%";
    mysqli_stmt_bind_param($query, "s", $keyword);
} else {
    $query = mysqli_prepare(
        $conn,
        "SELECT nama, email, tanggal_daftar
         FROM users
         ORDER BY id DESC"
    );
}

mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);

// Huruf awal nama untuk avatar
preg_match('/./u', $_SESSION["nama"], $huruf);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard">
    <aside class="sidebar">
        <span class="brand">UserSpace</span>
        <nav>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="#daftar">Pengguna</a>
        </nav>
        <a href="logout.php" class="logout">Logout</a>
    </aside>

    <main class="content">
        <header class="topbar">
            <div>
                <h1>Hello, <?= htmlspecialchars($_SESSION["nama"]); ?>.</h1>
                <p>Senang melihatmu kembali.</p>
            </div>
            <div class="account">
                <span class="avatar" aria-hidden="true"><?= htmlspecialchars(strtoupper($huruf[0] ?? "?")); ?></span>
                <div>
                    <strong><?= htmlspecialchars($_SESSION["nama"]); ?></strong>
                    <span><?= htmlspecialchars($_SESSION["email"]); ?></span>
                </div>
            </div>
        </header>

        <section class="summary">
            <strong><?= mysqli_num_rows($result); ?></strong>
            <p><?= $cari !== "" ? "pengguna cocok dengan pencarianmu" : "pengguna terdaftar"; ?></p>
        </section>

        <section class="card" id="daftar">
            <h2>Daftar Seluruh Pengguna</h2>

            <form action="dashboard.php" method="GET" class="search">
                <input type="text" name="cari" aria-label="Cari nama" placeholder="Cari berdasarkan nama..." value="<?= htmlspecialchars($cari); ?>">
                <button type="submit" class="btn">Cari</button>
                <a href="dashboard.php" class="btn btn-light">Reset</a>
            </form>

            <table>
                <thead>
                    <tr><th>No</th><th>Nama</th><th>Email</th><th>Tanggal Daftar</th></tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $no = 1; ?>
                        <?php while ($user = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td data-label="No"><?= $no++; ?></td>
                                <td data-label="Nama"><?= htmlspecialchars($user["nama"]); ?></td>
                                <td data-label="Email"><?= htmlspecialchars($user["email"]); ?></td>
                                <td data-label="Tanggal Daftar"><?= htmlspecialchars($user["tanggal_daftar"]); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="empty">Pengguna tidak ditemukan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>

<?php
mysqli_stmt_close($query);
?>