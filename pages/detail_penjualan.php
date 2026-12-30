<?php
include "config/koneksi.php";

$id = (int) ($_GET['id'] ?? 0);

// Mengambil informasi transaksi
$query = mysqli_prepare($conn,
    "SELECT penjualan.*, pelanggan.nama_pelanggan,
            pelanggan.no_telepon, pelanggan.alamat
     FROM penjualan
     JOIN pelanggan
     ON penjualan.id_pelanggan = pelanggan.id_pelanggan
     WHERE penjualan.id_penjualan = ?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$hasil = mysqli_stmt_get_result($query);
$transaksi = mysqli_fetch_assoc($hasil);

if (!$transaksi) {
    echo "<div class='alert alert-danger'>Transaksi tidak ditemukan.</div>";
    return;
}

// Mengambil detail barang yang dibeli
$query_detail = mysqli_prepare($conn,
    "SELECT detail_penjualan.*, barang.nama_barang
     FROM detail_penjualan
     JOIN barang
     ON detail_penjualan.id_barang = barang.id_barang
     WHERE detail_penjualan.id_penjualan = ?"
);

mysqli_stmt_bind_param($query_detail, "i", $id);
mysqli_stmt_execute($query_detail);

$detail = mysqli_stmt_get_result($query_detail);
?>

<h3 class="mb-2">Detail Penjualan</h3>

<p class="text-muted mb-4">
    Informasi lengkap transaksi penjualan.
</p>

<div class="card border-0 shadow-sm p-4 mb-4">

    <h5>Informasi Transaksi</h5>

    <table class="table table-borderless">
        <tr>
            <td width="180">ID Transaksi</td>
            <td>: <?= $transaksi['id_penjualan'] ?></td>
        </tr>

        <tr>
            <td>Tanggal</td>
            <td>: <?= date('d-m-Y H:i', strtotime($transaksi['tanggal'])) ?></td>
        </tr>

        <tr>
            <td>Nama Pelanggan</td>
            <td>: <?= htmlspecialchars($transaksi['nama_pelanggan']) ?></td>
        </tr>

        <tr>
            <td>No. Telepon</td>
            <td>: <?= htmlspecialchars($transaksi['no_telepon'] ?? '') ?></td>
        </tr>

        <tr>
            <td>Alamat</td>
            <td>: <?= htmlspecialchars($transaksi['alamat'] ?? '') ?></td>
        </tr>
    </table>

    <hr>

    <h5>Barang yang Dibeli</h5>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">

            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;

                while ($row = mysqli_fetch_assoc($detail)) {
                ?>
                    <tr>
                        <td><?= $no++ ?></td>

                        <td><?= htmlspecialchars($row['nama_barang']) ?></td>

                        <td>
                            Rp <?= number_format($row['harga'], 0, ',', '.') ?>
                        </td>

                        <td><?= $row['jumlah'] ?></td>

                        <td>
                            Rp <?= number_format($row['subtotal'], 0, ',', '.') ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>

        </table>
    </div>

    <div class="text-end">
        <h5>
            Total Penjualan:
            Rp <?= number_format($transaksi['total'], 0, ',', '.') ?>
        </h5>
    </div>

    <a href="index.php?page=riwayat_penjualan"
       class="btn btn-secondary mt-3">
        Kembali
    </a>

</div>