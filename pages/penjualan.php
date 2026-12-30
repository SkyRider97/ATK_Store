<?php
include "config/koneksi.php";

// Menampilkan pesan transaksi
if (isset($_SESSION['pesan_transaksi'])) {
    $pesan = $_SESSION['pesan_transaksi'];
    unset($_SESSION['pesan_transaksi']);
?>

    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($pesan) ?>

        <button type="button" class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>

<?php
}

// Mengambil data pelanggan
$data_pelanggan = mysqli_query($conn,
    "SELECT * FROM pelanggan ORDER BY nama_pelanggan ASC"
);

// Mengambil data barang
$data_barang = mysqli_query($conn,
    "SELECT * FROM barang ORDER BY nama_barang ASC"
);
?>
<h3 class="mb-2">Transaksi Penjualan</h3>

<p class="text-muted mb-4">
    Buat transaksi penjualan barang Toko ATK.
</p>

<div class="card border-0 shadow-sm p-4">
    <form method="POST" action="index.php?page=penjualan">

    <h5 class="mb-3">Informasi Penjualan</h5>

    <div class="mb-3">
        <label class="form-label">Pilih Pelanggan</label>

        <select class="form-select" id="pelanggan" name="id_pelanggan" required>
            <option value="">-- Pilih Pelanggan --</option>

            <?php while ($p = mysqli_fetch_assoc($data_pelanggan)) { ?>
                <option value="<?= $p['id_pelanggan'] ?>">
                    <?= htmlspecialchars($p['nama_pelanggan']) ?>
                </option>
            <?php } ?>

        </select>
    </div>

    <hr>

    <h5 class="mb-3">Daftar Barang</h5>

    <div class="table-responsive">
        <table class="table table-bordered" id="tabelBarang">

            <thead class="table-dark">
                <tr>
                    <th>Barang</th>
                    <th width="150">Jumlah</th>
                    <th width="180">Harga</th>
                    <th width="180">Subtotal</th>
                    <th width="80">Aksi</th>
                </tr>
            </thead>

            <tbody id="daftarBarang">
            </tbody>

        </table>
    </div>

    <button type="button" class="btn btn-success mb-4" onclick="tambahBarang()">
        + Tambah Barang
    </button>

    <div class="text-end">
        <h5>Total: Rp 0</h5>
    </div>
        <button type="submit" name="simpan_penjualan"
            class="btn btn-primary mt-3">
        Simpan Transaksi
    </button>
    </form>

</div>
<script>
const daftarBarang = [
    <?php
    $data_barang_js = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");

    while ($b = mysqli_fetch_assoc($data_barang_js)) {
    ?>
    {
        id: <?= $b['id_barang'] ?>,
        nama: <?= json_encode($b['nama_barang']) ?>,
        harga: <?= $b['harga'] ?>,
        stok: <?= $b['stok'] ?>
    },
    <?php } ?>
];

function tambahBarang() {
    const tbody = document.getElementById('daftarBarang');

    const baris = document.createElement('tr');

    let pilihan = '<option value="">-- Pilih Barang --</option>';

    daftarBarang.forEach(function(barang) {
        pilihan += `
            <option value="${barang.id}"
                    data-harga="${barang.harga}"
                    data-stok="${barang.stok}">
                ${barang.nama} (Stok: ${barang.stok})
            </option>
        `;
    });

    baris.innerHTML = `
        <td>
            <select class="form-select" name="id_barang[]" onchange="hitungSubtotal(this)" required>
                ${pilihan}
            </select>
        </td>

        <td>
            <input type="number" class="form-control jumlah"
                name="jumlah[]" value="1" min="1" required
                oninput="hitungSubtotal(this)">
        </td>

        <td class="harga">Rp 0</td>

        <td class="subtotal">Rp 0</td>

        <td>
            <button type="button" class="btn btn-danger btn-sm"
                    onclick="hapusBarang(this)">
                Hapus
            </button>
        </td>
    `;

    tbody.appendChild(baris);
}

function hapusBarang(tombol) {
    tombol.closest('tr').remove();
}
function hitungSubtotal(input) {
    const baris = input.closest('tr');

    const select = baris.querySelector('select');
    const jumlahInput = baris.querySelector('.jumlah');

    const hargaCell = baris.querySelector('.harga');
    const subtotalCell = baris.querySelector('.subtotal');

    const pilihan = select.options[select.selectedIndex];

    const harga = Number(pilihan.dataset.harga) || 0;
    const stok = Number(pilihan.dataset.stok) || 0;
    const jumlah = Number(jumlahInput.value) || 0;

    hargaCell.textContent = 'Rp ' + harga.toLocaleString('id-ID');

    if (jumlah > stok) {
        jumlahInput.setCustomValidity('Jumlah melebihi stok tersedia.');
    } else {
        jumlahInput.setCustomValidity('');
    }

    const subtotal = harga * jumlah;

    subtotalCell.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');

    hitungTotal();
}

function hitungTotal() {
    let total = 0;

    document.querySelectorAll('#daftarBarang tr').forEach(function(baris) {
        const subtotalText = baris.querySelector('.subtotal').textContent;

        const subtotal = Number(
            subtotalText.replace(/[^0-9]/g, '')
        );

        total += subtotal;
    });

    document.querySelector('.text-end h5').textContent =
        'Total: Rp ' + total.toLocaleString('id-ID');
}
</script>
