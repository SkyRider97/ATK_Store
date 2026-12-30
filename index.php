
<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$page = $_GET['page'] ?? 'dashboard';

// Proses khusus untuk halaman kategori
if ($page == 'kategori') {
    include "config/koneksi.php";

    // Tambah kategori
    if (isset($_POST['tambah'])) {
        $nama = trim($_POST['nama_kategori']);
        $keterangan = trim($_POST['keterangan']);

        $query = mysqli_prepare($conn,
            "INSERT INTO kategori (nama_kategori, keterangan)
             VALUES (?, ?)"
        );
        mysqli_stmt_bind_param($query, "ss", $nama, $keterangan);
        mysqli_stmt_execute($query);

        header("Location: index.php?page=kategori");
        exit;
    }

    // Update kategori
    if (isset($_POST['update'])) {
        $id = (int) $_POST['id_kategori'];
        $nama = trim($_POST['nama_kategori']);
        $keterangan = trim($_POST['keterangan']);

        $query = mysqli_prepare($conn,
            "UPDATE kategori
             SET nama_kategori = ?, keterangan = ?
             WHERE id_kategori = ?"
        );
        mysqli_stmt_bind_param($query, "ssi", $nama, $keterangan, $id);
        mysqli_stmt_execute($query);

        header("Location: index.php?page=kategori");
        exit;
    }

    // Hapus kategori
    if (isset($_GET['hapus'])) {
        $id = (int) $_GET['hapus'];

        $query = mysqli_prepare($conn,
            "DELETE FROM kategori WHERE id_kategori = ?"
        );
        mysqli_stmt_bind_param($query, "i", $id);
        mysqli_stmt_execute($query);

        header("Location: index.php?page=kategori");
        exit;
    }
}

// Proses tambah barang
if ($page == 'barang' && isset($_POST['tambah'])) {

    include "config/koneksi.php";

    $nama = trim($_POST['nama_barang']);
    $id_kategori = (int) $_POST['id_kategori'];
    $harga = (float) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    if ($nama != "" && $id_kategori > 0 && $harga > 0 && $stok >= 0) {

        $query = mysqli_prepare($conn,
            "INSERT INTO barang (nama_barang, id_kategori, harga, stok)
             VALUES (?, ?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $query, "sidi",
            $nama, $id_kategori, $harga, $stok
        );

        mysqli_stmt_execute($query);
        mysqli_stmt_close($query);

        header("Location: index.php?page=barang");
        exit;

    }
}

// Proses update barang
if ($page == 'barang' && isset($_POST['update_barang'])) {

    include "config/koneksi.php";

    $id = (int) $_POST['id_barang'];
    $nama = trim($_POST['nama_barang']);
    $id_kategori = (int) $_POST['id_kategori'];
    $harga = (float) $_POST['harga'];
    $stok = (int) $_POST['stok'];

    if ($id > 0 && $nama != "" && $id_kategori > 0 && $harga > 0 && $stok >= 0) {

        $query = mysqli_prepare($conn,
            "UPDATE barang
             SET nama_barang = ?, id_kategori = ?, harga = ?, stok = ?
             WHERE id_barang = ?"
        );

        mysqli_stmt_bind_param(
            $query, "sidii",
            $nama, $id_kategori, $harga, $stok, $id
        );

        mysqli_stmt_execute($query);
        mysqli_stmt_close($query);

        header("Location: index.php?page=barang");
        exit;
    }
}


 // Proses hapus barang
if ($page == 'barang' && isset($_GET['hapus'])) {

    include "config/koneksi.php";

    $id = (int) $_GET['hapus'];

    if ($id > 0) {
        $query = mysqli_prepare($conn,
            "DELETE FROM barang WHERE id_barang = ?"
        );

        mysqli_stmt_bind_param($query, "i", $id);
        mysqli_stmt_execute($query);
        mysqli_stmt_close($query);
    }

    header("Location: index.php?page=barang");
    exit;
}


 // Proses tambah pelanggan
if ($page == 'pelanggan' && isset($_POST['tambah_pelanggan'])) {

    include "config/koneksi.php";

    $nama = trim($_POST['nama_pelanggan']);
    $telepon = trim($_POST['no_telepon']);
    $alamat = trim($_POST['alamat']);

    if ($nama != "") {

        $query = mysqli_prepare($conn,
            "INSERT INTO pelanggan (nama_pelanggan, no_telepon, alamat)
             VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $query, "sss",
            $nama, $telepon, $alamat
        );

        mysqli_stmt_execute($query);
        mysqli_stmt_close($query);

        header("Location: index.php?page=pelanggan");
        exit;
    }
}


// Tampilkan layout setelah proses selesai

if ($page == 'pelanggan' && isset($_POST['update_pelanggan'])) {
    include "config/koneksi.php";

    $id = (int) $_POST['id_pelanggan'];
    $nama = trim($_POST['nama_pelanggan']);
    $telepon = trim($_POST['no_telepon']);
    $alamat = trim($_POST['alamat']);

    if ($id > 0 && $nama != "") {
        $query = mysqli_prepare($conn,
            "UPDATE pelanggan
             SET nama_pelanggan = ?,
                 no_telepon = ?,
                 alamat = ?
             WHERE id_pelanggan = ?"
        );

        mysqli_stmt_bind_param(
            $query,
            "sssi",
            $nama,
            $telepon,
            $alamat,
            $id
        );

        mysqli_stmt_execute($query);
        mysqli_stmt_close($query);

        header("Location: index.php?page=pelanggan");
        exit;
    }
}
if ($page == 'pelanggan' && isset($_GET['hapus'])) {
    include "config/koneksi.php";

    $id = (int) $_GET['hapus'];

    if ($id > 0) {
        $query = mysqli_prepare($conn,
            "DELETE FROM pelanggan WHERE id_pelanggan = ?"
        );

        mysqli_stmt_bind_param($query, "i", $id);
        mysqli_stmt_execute($query);
        mysqli_stmt_close($query);
    }

    header("Location: index.php?page=pelanggan");
    exit;
}
// Proses simpan transaksi penjualan
if ($page == 'penjualan' && isset($_POST['simpan_penjualan'])) {

    include "config/koneksi.php";

    $id_pelanggan = (int) $_POST['id_pelanggan'];
    $daftar_id = $_POST['id_barang'] ?? [];
    $daftar_jumlah = $_POST['jumlah'] ?? [];

    // Validasi awal
    if (
        $id_pelanggan <= 0 ||
        empty($daftar_id) ||
        count($daftar_id) != count($daftar_jumlah)
    ) {
        $_SESSION['pesan_transaksi'] = "Data transaksi tidak lengkap.";
        header("Location: index.php?page=penjualan");
        exit;
    }

    // Gabungkan barang yang sama jika dipilih lebih dari sekali
    $barang_dibeli = [];

    foreach ($daftar_id as $i => $id_barang) {
        $id_barang = (int) $id_barang;
        $jumlah = (int) $daftar_jumlah[$i];

        if ($id_barang <= 0 || $jumlah <= 0) {
            $_SESSION['pesan_transaksi'] = "Barang dan jumlah harus valid.";
            header("Location: index.php?page=penjualan");
            exit;
        }

        if (!isset($barang_dibeli[$id_barang])) {
            $barang_dibeli[$id_barang] = 0;
        }

        $barang_dibeli[$id_barang] += $jumlah;
    }

    mysqli_begin_transaction($conn);

    try {

        // Buat transaksi utama
        $query = mysqli_prepare($conn,
            "INSERT INTO penjualan (id_pelanggan, tanggal, total)
             VALUES (?, NOW(), 0)"
        );

        mysqli_stmt_bind_param($query, "i", $id_pelanggan);
        mysqli_stmt_execute($query);

        $id_penjualan = mysqli_insert_id($conn);
        mysqli_stmt_close($query);

        $total = 0;

        foreach ($barang_dibeli as $id_barang => $jumlah) {

            // Ambil harga dan stok barang
            $query = mysqli_prepare($conn,
                "SELECT harga, stok FROM barang
                 WHERE id_barang = ? FOR UPDATE"
            );

            mysqli_stmt_bind_param($query, "i", $id_barang);
            mysqli_stmt_execute($query);

            $hasil = mysqli_stmt_get_result($query);
            $barang = mysqli_fetch_assoc($hasil);

            mysqli_stmt_close($query);

            if (!$barang) {
                throw new Exception("Barang tidak ditemukan.");
            }

            if ($jumlah > $barang['stok']) {
                throw new Exception(
                    "Stok barang tidak mencukupi."
                );
            }

            $harga = $barang['harga'];
            $subtotal = $harga * $jumlah;

            // Simpan detail penjualan
            $query = mysqli_prepare($conn,
                "INSERT INTO detail_penjualan
                 (id_penjualan, id_barang, jumlah, harga, subtotal)
                 VALUES (?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $query,
                "iiidd",
                $id_penjualan,
                $id_barang,
                $jumlah,
                $harga,
                $subtotal
            );

            mysqli_stmt_execute($query);
            mysqli_stmt_close($query);

            // Kurangi stok barang
            $query = mysqli_prepare($conn,
                "UPDATE barang
                 SET stok = stok - ?
                 WHERE id_barang = ?"
            );

            mysqli_stmt_bind_param($query, "ii", $jumlah, $id_barang);
            mysqli_stmt_execute($query);
            mysqli_stmt_close($query);

            $total += $subtotal;
        }

        // Perbarui total transaksi
        $query = mysqli_prepare($conn,
            "UPDATE penjualan SET total = ?
             WHERE id_penjualan = ?"
        );

        mysqli_stmt_bind_param($query, "di", $total, $id_penjualan);
        mysqli_stmt_execute($query);
        mysqli_stmt_close($query);

        // Simpan seluruh perubahan
        mysqli_commit($conn);

        $_SESSION['pesan_transaksi'] = "Transaksi berhasil disimpan.";

    } catch (Throwable $e) {

        // Batalkan seluruh perubahan jika terjadi kesalahan
        mysqli_rollback($conn);

        $_SESSION['pesan_transaksi'] = "Transaksi gagal: " . $e->getMessage();
    }

    header("Location: index.php?page=penjualan");
    exit;
}
include "includes/header.php";

if ($page == 'kategori') {
    include "pages/kategori.php";
}   elseif ($page == 'barang') {
    include "pages/barang.php";
}   elseif ($page == 'pelanggan') {
    include "pages/pelanggan.php";
}   elseif ($page == 'penjualan') {
    include "pages/penjualan.php";
}   elseif ($page == 'riwayat_penjualan') {
    include "pages/riwayat_penjualan.php";
}   elseif ($page == 'detail_penjualan') {
    include "pages/detail_penjualan.php";
}   elseif ($page == 'laporan') {
    include "pages/laporan.php";
}
    elseif ($page == 'dashboard') {

    include "config/koneksi.php";

    // Menghitung jumlah barang
    $barang = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang")
    );

    // Menghitung jumlah kategori
    $kategori = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) AS total FROM kategori")
    );

    // Menghitung jumlah pelanggan
    $pelanggan = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) AS total FROM pelanggan")
    );

    // Menghitung jumlah transaksi
    $penjualan = mysqli_fetch_assoc(
        mysqli_query($conn, "SELECT COUNT(*) AS total FROM penjualan")
    );
    ?>

    <h3 class="mb-2">Dashboard</h3>
    <p class="text-muted mb-4">
        Selamat datang di Sistem Penjualan Toko ATK.
    </p>

    <div class="row g-4">

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Total Barang</h6>
                <h2 class="fw-bold text-primary">
                    <?= $barang['total'] ?>
                </h2>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Total Kategori</h6>
                <h2 class="fw-bold text-success">
                    <?= $kategori['total'] ?>
                </h2>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Total Pelanggan</h6>
                <h2 class="fw-bold text-warning">
                    <?= $pelanggan['total'] ?>
                </h2>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Total Transaksi</h6>
                <h2 class="fw-bold text-danger">
                    <?= $penjualan['total'] ?>
                </h2>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm p-4 mt-4">
        <h5 class="mb-3">Transaksi Terbaru</h5>

        <?php
        $transaksi = mysqli_query($conn,
            "SELECT penjualan.*, pelanggan.nama_pelanggan
             FROM penjualan
             JOIN pelanggan
             ON penjualan.id_pelanggan = pelanggan.id_pelanggan
             ORDER BY penjualan.tanggal DESC
             LIMIT 5"
        );
        ?>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Total Penjualan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if (mysqli_num_rows($transaksi) > 0) {
                        while ($row = mysqli_fetch_assoc($transaksi)) {
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= date('d-m-Y H:i', strtotime($row['tanggal'])) ?></td>
                            <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                            <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                        </tr>
                    <?php
                        }
                    } else {
                    ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Belum ada transaksi penjualan.
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php
}
 else {
    echo "<div class='alert alert-warning'>Halaman belum tersedia.</div>";
}

include "includes/footer.php";
?>
