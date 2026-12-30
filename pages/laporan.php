
<?php
include "config/koneksi.php";

// Mengambil tanggal filter
$tanggal_awal = $_GET['tanggal_awal'] ?? date('Y-m-01');
$tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-d');

// Mengambil ringkasan penjualan
$query_ringkasan = mysqli_prepare($conn,
    "SELECT
        COUNT(*) AS jumlah_transaksi,
        COALESCE(SUM(total), 0) AS total_penjualan,
        COALESCE(AVG(total), 0) AS rata_rata
     FROM penjualan
     WHERE DATE(tanggal) BETWEEN ? AND ?"
);

mysqli_stmt_bind_param(
    $query_ringkasan, "ss",
    $tanggal_awal, $tanggal_akhir
);

mysqli_stmt_execute($query_ringkasan);
$hasil_ringkasan = mysqli_stmt_get_result($query_ringkasan);
$ringkasan = mysqli_fetch_assoc($hasil_ringkasan);

// Mengambil daftar transaksi
$query_laporan = mysqli_prepare($conn,
    "SELECT penjualan.*, pelanggan.nama_pelanggan
     FROM penjualan
     JOIN pelanggan
        ON penjualan.id_pelanggan = pelanggan.id_pelanggan
     WHERE DATE(penjualan.tanggal) BETWEEN ? AND ?
     ORDER BY penjualan.tanggal DESC"
);

mysqli_stmt_bind_param(
    $query_laporan, "ss",
    $tanggal_awal, $tanggal_akhir
);

mysqli_stmt_execute($query_laporan);
$data_laporan = mysqli_stmt_get_result($query_laporan);
?>

<h3 class="mb-2">Laporan Penjualan</h3>
<p class="text-muted mb-4">
    Rekapitulasi transaksi penjualan berdasarkan periode.
</p>

<!-- Filter tanggal -->
<div class="card border-0 shadow-sm p-4 mb-4">
    <h5 class="mb-3">Filter Periode</h5>

    <form method="GET" action="index.php">
        <input type="hidden" name="page" value="laporan">

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Tanggal Awal</label>
                <input type="date" name="tanggal_awal"
                       class="form-control"
                       value="<?= htmlspecialchars($tanggal_awal) ?>"
                       required>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir"
                       class="form-control"
                       value="<?= htmlspecialchars($tanggal_akhir) ?>"
                       required>
            </div>

            <div class="col-md-4 d-flex align-items-end mb-3">
                <button type="submit" class="btn btn-primary">
                    Tampilkan Laporan
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Ringkasan laporan -->
<div class="row mb-4">

    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm p-3">
            <p class="text-muted mb-1">Total Pendapatan</p>
            <h4>
                Rp <?= number_format($ringkasan['total_penjualan'], 0, ',', '.') ?>
            </h4>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm p-3">
            <p class="text-muted mb-1">Jumlah Transaksi</p>
            <h4><?= $ringkasan['jumlah_transaksi'] ?> Transaksi</h4>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card border-0 shadow-sm p-3">
            <p class="text-muted mb-1">Rata-rata Penjualan</p>
            <h4>
                Rp <?= number_format($ringkasan['rata_rata'], 0, ',', '.') ?>
            </h4>
        </div>
    </div>

</div>

<!-- Tabel laporan -->
<div class="card border-0 shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Daftar Transaksi</h5>

        <button onclick="window.print()" class="btn btn-success btn-sm">
            Cetak Laporan
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total Penjualan</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;

                if (mysqli_num_rows($data_laporan) > 0) {
                    while ($row = mysqli_fetch_assoc($data_laporan)) {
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
                    </tr>
                <?php
                    }
                } else {
                ?>
                    <tr>
                        <td colspan="5" class="text-center">
                            Tidak ada transaksi pada periode ini.
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
