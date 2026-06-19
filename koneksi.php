<?php
// koneksi.php — Konfigurasi koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "manajemen_tugas";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>
