<?php
session_start();
include_once "lib/fungsi.php";

$email = $_SESSION["email"] ?? "(anonim)";

catat_log("Logout", "Pengguna logout: " . $email);

// Hapus seluruh data session
$_SESSION = [];
session_destroy();

// Mulai session baru dengan ID baru agar flash message logout tersimpan
session_start();
session_regenerate_id(true);
set_flash("Anda berhasil logout.", "success");

header("Location: login.php");
exit;
