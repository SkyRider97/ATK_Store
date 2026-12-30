
<?php
include "config/koneksi.php";
?>

<h3 class="mb-2">Data Pelanggan</h3>
<p class="text-muted mb-4">Kelola data pelanggan Toko ATK.</p>
<?php if (!isset($_GET['edit'])) { ?>
<div class="card border-0 shadow-sm p-4 mb-4">
    <h5 class="mb-3">Tambah Pelanggan</h5>

    <form method="POST">

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Pelanggan</label>
                <input type="text" name="nama_pelanggan"
                       class="form-control"
                       placeholder="Masukkan nama pelanggan"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="text" name="no_telepon"
                       class="form-control"
                       placeholder="Contoh: 081234567890">
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat"
                          class="form-control"
                          rows="3"
                          placeholder="Masukkan alamat pelanggan"></textarea>
            </div>

        </div>

        <button type="submit" name="tambah_pelanggan"
                class="btn btn-primary">
            Tambah Pelanggan
        </button>

    </form>
</div>
<?php } ?>


<?php
// Mengambil seluruh data pelanggan
$cari = $_GET['cari'] ?? '';
$keyword = "%" . $cari . "%";

$query_pelanggan = mysqli_prepare($conn,
    "SELECT * FROM pelanggan
     WHERE nama_pelanggan LIKE ?
     ORDER BY id_pelanggan DESC"
);

mysqli_stmt_bind_param($query_pelanggan, "s", $keyword);
mysqli_stmt_execute($query_pelanggan);

$data_pelanggan = mysqli_stmt_get_result($query_pelanggan);
?>

<div class="card border-0 shadow-sm p-4">

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

        <h5 class="mb-0">Daftar Pelanggan</h5>

        <form method="GET" action="index.php" class="d-flex gap-2">

            <input type="hidden" name="page" value="pelanggan">

            <input type="text"
                name="cari"
                class="form-control"
                placeholder="Cari nama pelanggan..."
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
                    <th>Nama Pelanggan</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;

                if (mysqli_num_rows($data_pelanggan) > 0) {
                    while ($row = mysqli_fetch_assoc($data_pelanggan)) {
                ?>

                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                        <td><?= htmlspecialchars($row['no_telepon'] ?? '') ?></td>
                        <td><?= htmlspecialchars($row['alamat'] ?? '') ?></td>

                        <td>
                            <a href="index.php?page=pelanggan&edit=<?= $row['id_pelanggan'] ?>"
                                class="btn btn-warning btn-sm">
                                    Edit
                            </a>

                            <a href="index.php?page=pelanggan&hapus=<?= $row['id_pelanggan'] ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')">
                                Hapus
                            </a>
                        </td>
                    </tr>

                <?php
                    }
                } else {
                ?>

                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Belum ada data pelanggan.
                        </td>
                    </tr>

                <?php } ?>
            </tbody>

        </table>
    </div>
    <?php
        if (isset($_GET['edit'])) {
            $id_edit = (int) $_GET['edit'];

            $query_edit = mysqli_prepare($conn,
                "SELECT * FROM pelanggan WHERE id_pelanggan = ?"
            );

            mysqli_stmt_bind_param($query_edit, "i", $id_edit);
            mysqli_stmt_execute($query_edit);

            $hasil_edit = mysqli_stmt_get_result($query_edit);
            $pelanggan_edit = mysqli_fetch_assoc($hasil_edit);

            if ($pelanggan_edit) {
        ?>

        <div class="card border-0 shadow-sm p-4 mt-4">
            <h5 class="mb-3">Edit Pelanggan</h5>

            <form method="POST" action="index.php?page=pelanggan">
                <input type="hidden" name="id_pelanggan"
                    value="<?= $pelanggan_edit['id_pelanggan'] ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Pelanggan</label>
                    <input type="text" name="nama_pelanggan"
                        class="form-control"
                        value="<?= htmlspecialchars($pelanggan_edit['nama_pelanggan']) ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="no_telepon"
                        class="form-control"
                        value="<?= htmlspecialchars($pelanggan_edit['no_telepon'] ?? '') ?>">
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control"
                            rows="3"><?= htmlspecialchars($pelanggan_edit['alamat'] ?? '') ?></textarea>
                </div>

                <button type="submit" name="update_pelanggan"
                        class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="index.php?page=pelanggan"
                class="btn btn-secondary">
                    Batal
                </a>
            </form>
        </div>

        <?php
            }
            mysqli_stmt_close($query_edit);
        }
    ?>
</div>
