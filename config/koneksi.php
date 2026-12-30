
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_toko_atk";

// Membuat koneksi
$conn = mysqli_connect($host, $user, $pass, $db);

// Memeriksa koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
