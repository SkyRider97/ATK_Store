
<?php
include "config/koneksi.php";

$username = "admin";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$nama = "Administrator";

$query = mysqli_prepare($conn,
    "INSERT INTO users (username, password, nama_lengkap)
     VALUES (?, ?, ?)"
);

mysqli_stmt_bind_param($query, "sss", $username, $password, $nama);

if (mysqli_stmt_execute($query)) {
    echo "Akun administrator berhasil dibuat!";
} else {
    echo "Gagal membuat akun: " . mysqli_error($conn);
}

mysqli_stmt_close($query);
?>
