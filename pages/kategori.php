
<?php
include "config/koneksi.php";

// PROSES TAMBAH KATEGORI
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

// PROSES UPDATE KATEGORI
if (isset($_POST['update'])) {

    $id = $_POST['id_kategori'];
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

// PROSES HAPUS KATEGORI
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

// PENCARIAN KATEGORI
$cari = $_GET['cari'] ?? '';

$query = mysqli_prepare($conn,
    "SELECT * FROM kategori
     WHERE nama_kategori LIKE ?
     ORDER BY id_kategori DESC"
);

$keyword = "%" . $cari . "%";
mysqli_stmt_bind_param($query, "s", $keyword);
mysqli_stmt_execute($query);

$data_kategori = mysqli_stmt_get_result($query);
?>

<h3 class="mb-4">Data Kategori</h3>

<div class="card border-0 shadow-sm p-4 mb-4">

    <h5>Tambah Kategori</h5>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="nama_kategori"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan"
                      class="form-control"></textarea>
        </div>

        <button type="submit" name="tambah"
                class="btn btn-primary">
            Tambah Kategori
        </button>

    </form>

</div>

<div class="card border-0 shadow-sm p-4">

    <div class="d-flex justify-content-between mb-3">

        <h5>Daftar Kategori</h5>

        <form method="GET" action="index.php">
            <input type="hidden" name="page" value="kategori">

            <div class="input-group">
                <input type="text" name="cari"
                       class="form-control"
                       placeholder="Cari kategori..."
                       value="<?= htmlspecialchars($cari) ?>">

                <button class="btn btn-primary">
                    Cari
                </button>
            </div>
        </form>

    </div>

    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Keterangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php
            $no = 1;

            while ($row = mysqli_fetch_assoc($data_kategori)) {
            ?>

                <tr>
                    <td><?= $no++ ?></td>

                    <td>
                        <?= htmlspecialchars($row['nama_kategori']) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars($row['keterangan'] ?? '') ?>
                    </td>

                    <td>
                        <a href="index.php?page=kategori&edit=<?= $row['id_kategori'] ?>"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <a href="index.php?page=kategori&hapus=<?= $row['id_kategori'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
                    </td>
                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<?php
// MENGAMBIL DATA UNTUK FORM EDIT
if (isset($_GET['edit'])) {

    $id = (int) $_GET['edit'];

    $query_edit = mysqli_prepare($conn,
        "SELECT * FROM kategori WHERE id_kategori = ?"
    );

    mysqli_stmt_bind_param($query_edit, "i", $id);
    mysqli_stmt_execute($query_edit);

    $hasil_edit = mysqli_stmt_get_result($query_edit);
    $edit = mysqli_fetch_assoc($hasil_edit);

    if ($edit) {
?>

<div class="card border-0 shadow-sm p-4 mt-4">

    <h5>Edit Kategori</h5>

    <form method="POST">

        <input type="hidden" name="id_kategori"
               value="<?= $edit['id_kategori'] ?>">

        <div class="mb-3">
            <label class="form-label">Nama Kategori</label>
            <input type="text" name="nama_kategori"
                   class="form-control"
                   value="<?= htmlspecialchars($edit['nama_kategori']) ?>"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan"
                      class="form-control"><?= htmlspecialchars($edit['keterangan'] ?? '') ?></textarea>
        </div>

        <button type="submit" name="update"
                class="btn btn-success">
            Simpan Perubahan
        </button>

        <a href="index.php?page=kategori"
           class="btn btn-secondary">
            Batal
        </a>

    </form>

</div>

<?php
    }
}
?>
