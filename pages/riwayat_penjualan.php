<?php
include "config/koneksi.php";

$query = mysqli_query($conn,
    "SELECT penjualan.*, pelanggan.nama_pelanggan
     FROM penjualan
     JOIN pelanggan
     ON penjualan.id_pelanggan = pelanggan.id_pelanggan
     ORDER BY penjualan.id_penjualan DESC"
);
?>

<h3 class="mb-2">Riwayat Penjualan</h3>

<p class="text-muted mb-4">
    Daftar seluruh transaksi penjualan Toko ATK.
</p>

<div class="card border-0 shadow-sm p-4">

    <div class="table-responsive">
        <table class="table table-bordered table-striped">

            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total Penjualan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;

                if (mysqli_num_rows($query) > 0) {
                    while ($row = mysqli_fetch_assoc($query)) {
                ?>

                <tr>
                    <td><?= $no++ ?></td>

                    <td><?= $row['id_penjualan'] ?></td>

                    <td>
                        <?= date('d-m-Y H:i', strtotime($row['tanggal'])) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['nama_pelanggan']) ?>
                    </td>

                    <td>
                        Rp <?= number_format($row['total'], 0, ',', '.') ?>
                    </td>

                    <td>
                        <a href="index.php?page=detail_penjualan&id=<?= $row['id_penjualan'] ?>"
                           class="btn btn-info btn-sm">
                            Detail
                        </a>
                        <a href="index.php?page=riwayat_penjualan&hapus=<?= $row['id_penjualan'] ?>"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Apakah Anda yakin ingin menghapus transaksi ini? Stok barang akan dikembalikan.')">
                            Hapus
                        </a>
                    </td>
                </tr>

                <?php
                    }
                } else {
                ?>

                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Belum ada transaksi penjualan.
                    </td>
                </tr>

                <?php } ?>
            </tbody>

        </table>
    </div>

</div>