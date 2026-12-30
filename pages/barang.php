
<?php
include "config/koneksi.php";

// Mengambil daftar kategori dari database
$kategori = mysqli_query($conn,
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
);
?>

<h3 class="mb-2">Data Barang</h3>
<p class="text-muted mb-4">Kelola data barang Toko ATK.</p>
<?php if (!isset($_GET['edit'])) { ?>
<div class="card border-0 shadow-sm p-4 mb-4">
    <h5 class="mb-3">Tambah Barang</h5>

    <form method="POST">
        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang"
                       class="form-control"
                       placeholder="Contoh: Buku Tulis"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Kategori</label>
                <select name="id_kategori" class="form-select" required>
                    <option value="">Pilih Kategori</option>

                    <?php while ($row = mysqli_fetch_assoc($kategori)) { ?>
                        <option value="<?= $row['id_kategori'] ?>">
                            <?= htmlspecialchars($row['nama_kategori']) ?>
                        </option>
                    <?php } ?>

                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga"
                       class="form-control"
                       min="0.01" step="0.01"
                       placeholder="Contoh: 5000"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok"
                       class="form-control"
                       min="0"
                       placeholder="Contoh: 20"
                       required>
            </div>
            <button type="submit" name="tambah"
                    class="btn btn-primary">
                Tambah Barang
            </button>

            </form>
            </div>
            <?php } ?>

        </div>

        <?php
        // Mengambil daftar barang beserta nama kategorinya
        $cari = $_GET['cari'] ?? '';
        $keyword = "%" . $cari . "%";

        $query_barang = mysqli_prepare($conn,
            "SELECT barang.*, kategori.nama_kategori
            FROM barang
            JOIN kategori
            ON barang.id_kategori = kategori.id_kategori
            WHERE barang.nama_barang LIKE ?
            ORDER BY barang.id_barang DESC"
        );

        mysqli_stmt_bind_param($query_barang, "s", $keyword);
        mysqli_stmt_execute($query_barang);

        $data_barang = mysqli_stmt_get_result($query_barang);
        ?>

        <div class="card border-0 shadow-sm p-4">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h5 class="mb-0">Daftar Barang</h5>

                <form method="GET" action="index.php" class="d-flex gap-2">
                    <input type="hidden" name="page" value="barang">

                    <input type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Cari nama barang..."
                        value="<?= htmlspecialchars($_GET['cari'] ?? '') ?>">

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;

                        if (mysqli_num_rows($data_barang) > 0) {
                            while ($row = mysqli_fetch_assoc($data_barang)) {
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama_barang']) ?></td>
                                <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                                <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                                <td><?= $row['stok'] ?></td>
                                <td>
                                    <a href="index.php?page=barang&edit=<?= $row['id_barang'] ?>"
                                        class="btn btn-warning btn-sm">
                                            Edit
                                    </a>
                                    <a href="index.php?page=barang&hapus=<?= $row['id_barang'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus barang ini?')">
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
                                    Belum ada data barang.
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php
        if (isset($_GET['edit'])) {

            $id = (int) $_GET['edit'];

            $query_edit = mysqli_prepare($conn,
                "SELECT * FROM barang WHERE id_barang = ?"
            );

            mysqli_stmt_bind_param($query_edit, "i", $id);
            mysqli_stmt_execute($query_edit);

            $hasil_edit = mysqli_stmt_get_result($query_edit);
            $edit = mysqli_fetch_assoc($hasil_edit);

            if ($edit) {

                $daftar_kategori = mysqli_query($conn,
                    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
                );
        ?>

        <div class="card border-0 shadow-sm p-4 mt-4">
            <h5 class="mb-3">Edit Barang</h5>

            <form method="POST">

                <input type="hidden" name="id_barang"
                    value="<?= $edit['id_barang'] ?>">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama_barang"
                            class="form-control"
                            value="<?= htmlspecialchars($edit['nama_barang']) ?>"
                            required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="id_kategori" class="form-select" required>

                            <?php while ($kat = mysqli_fetch_assoc($daftar_kategori)) { ?>
                                <option value="<?= $kat['id_kategori'] ?>"
                                    <?= $kat['id_kategori'] == $edit['id_kategori'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($kat['nama_kategori']) ?>
                                </option>
                            <?php } ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga"
                            class="form-control"
                            min="0.01" step="0.01"
                            value="<?= $edit['harga'] ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok"
                            class="form-control"
                            min="0"
                            value="<?= $edit['stok'] ?>" required>
                    </div>

                </div>

                <button type="submit" name="update_barang"
                        class="btn btn-success">
                    Simpan Perubahan
                </button>

                <a href="index.php?page=barang"
                class="btn btn-secondary">
                    Batal
                </a>

            </form>
        </div>

        <?php
            }
        }
        ?>

        

