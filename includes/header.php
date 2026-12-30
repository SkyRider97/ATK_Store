
<?php
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko ATK</title>

    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #212529;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px 15px;
        }

        .sidebar a {
            display: block;
            color: #ddd;
            text-decoration: none;
            padding: 11px 15px;
            border-radius: 6px;
            margin-bottom: 5px;
        }

        .sidebar a:hover {
            background-color: #343a40;
            color: white;
        }

        .content {
            margin-left: 250px;
            padding: 25px;
        }

        .brand {
            color: white;
            font-size: 22px;
            font-weight: bold;
            padding: 10px 15px 25px;
        }
    </style>
</head>

<body>

<div class="sidebar">

    <div class="brand">
        TOKO ATK
    </div>

    <a href="index.php">Dashboard</a>

    <hr class="text-secondary">

    <small class="text-secondary px-3">MASTER DATA</small>

    <a href="index.php?page=barang">Data Barang</a>
    <a href="index.php?page=kategori">Data Kategori</a>
    <a href="index.php?page=pelanggan">Data Pelanggan</a>

    <hr class="text-secondary">

    <small class="text-secondary px-3">TRANSAKSI</small>

    <a href="index.php?page=penjualan">Penjualan</a>

    <hr class="text-secondary">

    <small class="text-secondary px-3">LAPORAN</small>

    <a href="index.php?page=laporan">Laporan Penjualan</a>

    <hr class="text-secondary">

    <a href="logout.php" class="text-danger">Logout</a>

</div>

<div class="content">

    <div class="bg-white rounded shadow-sm p-3 mb-4">
        <div class="d-flex justify-content-between align-items-center">

            <h5 class="mb-0">Sistem Penjualan Toko ATK</h5>

            <span class="text-muted">
                <?= htmlspecialchars($_SESSION['nama_lengkap']) ?>
            </span>

        </div>
    </div>
