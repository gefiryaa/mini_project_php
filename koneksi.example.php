<?php
// Salin file ini menjadi koneksi.php lalu isi dengan kredensial database lokalmu.
$host = "localhost";
$user = "root";
$pass = "";
$db   = "mini_project_php";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>
