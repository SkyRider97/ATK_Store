# ATK_Store
# Sistem Informasi Penjualan Toko ATK

Aplikasi berbasis web untuk mengelola data dan proses penjualan pada toko alat tulis kantor (ATK). Aplikasi ini dikembangkan menggunakan PHP dan MySQL dengan antarmuka Bootstrap.

## 📌 Deskripsi Proyek

Sistem Informasi Penjualan Toko ATK dibuat untuk membantu pengelolaan operasional toko, mulai dari pencatatan data barang, kategori, pelanggan, transaksi penjualan, hingga pembuatan laporan penjualan.

Aplikasi ini juga dilengkapi dengan pengelolaan stok otomatis ketika transaksi penjualan dilakukan.

## ✨ Fitur Aplikasi

### 1. Login
- Autentikasi pengguna.
- Pengelolaan sesi login.
- Logout pengguna.

### 2. Dashboard
- Menampilkan ringkasan data barang.
- Menampilkan jumlah kategori.
- Menampilkan jumlah pelanggan.
- Menampilkan jumlah transaksi penjualan.
- Menampilkan transaksi terbaru.

### 3. Manajemen Data Master
- **Data Kategori:** tambah, tampil, cari, ubah, dan hapus kategori.
- **Data Barang:** tambah, tampil, cari, ubah, dan hapus barang.
- **Data Pelanggan:** tambah, tampil, cari, ubah, dan hapus pelanggan.

### 4. Transaksi Penjualan
- Memilih pelanggan.
- Memilih satu atau beberapa barang.
- Menginput jumlah barang.
- Menghitung subtotal dan total secara otomatis.
- Mengurangi stok barang secara otomatis setelah transaksi berhasil disimpan.

### 5. Riwayat dan Detail Penjualan
- Menampilkan riwayat transaksi.
- Melihat detail barang dalam transaksi.
- Menghapus transaksi penjualan.

### 6. Laporan Penjualan
- Menampilkan laporan penjualan.
- Memfilter laporan berdasarkan rentang tanggal.
- Menampilkan total penjualan.
- Menampilkan jumlah transaksi.
- Menghitung rata-rata penjualan.
- Mencetak laporan.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Backend aplikasi |
| MySQL | Database |
| HTML | Struktur halaman |
| CSS | Tampilan aplikasi |
| JavaScript | Interaksi dan perhitungan transaksi |
| Bootstrap | Framework antarmuka |
| XAMPP | Server lokal |
| Git & GitHub | Pengelolaan kode sumber |

## 📂 Struktur Folder

```text
ATK_Store/
│
├── assets/
│   ├── css/
│   └── js/
│
├── config/
│   └── koneksi.php
│
├── database/
│   └── db_toko_atk.sql
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── pages/
│   ├── kategori.php
│   ├── barang.php
│   ├── pelanggan.php
│   ├── penjualan.php
│   ├── riwayat_penjualan.php
│   ├── detail_penjualan.php
│   └── laporan.php
│
├── .gitignore
├── index.php
├── login.php
├── logout.php
└── README.md
```

## ⚙️ Cara Instalasi

### Persyaratan
- XAMPP
- PHP
- MySQL
- Web browser

### Langkah 1: Clone Repository

Buka terminal dan jalankan:

```bash
git clone https://github.com/SkyRider97/ATK_Store.git
```

### Langkah 2: Pindahkan ke Folder XAMPP

Letakkan folder proyek di:

```text
C:\xampp\htdocs\ATK_Store
```

### Langkah 3: Jalankan XAMPP

Aktifkan:
- Apache
- MySQL

### Langkah 4: Buat Database

1. Buka `http://localhost/phpmyadmin`.
2. Buat database dengan nama `db_toko_atk`.
3. Pilih database tersebut.
4. Buka menu **Import**.
5. Pilih file `database/db_toko_atk.sql`.
6. Klik **Import** atau **Go**.

### Langkah 5: Konfigurasi Database

Buka file:

```text
config/koneksi.php
```

Sesuaikan konfigurasi dengan pengaturan MySQL lokal:

```php
<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_toko_atk";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
```

Sesuaikan username, password, dan nama database jika konfigurasi lokal berbeda.

### Langkah 6: Jalankan Aplikasi

Buka browser dan akses:

```text
http://localhost/ATK_Store
```

Login menggunakan akun yang sudah tersedia atau akun administrator yang telah dibuat di database.

## 🗄️ Database

Database aplikasi bernama `db_toko_atk`, dengan tabel utama:

- `users`
- `kategori`
- `barang`
- `pelanggan`
- `penjualan`
- `detail_penjualan`

File database tersedia di folder `database/`.

## 👨‍💻 Pengembang

**ATK Store – Sistem Informasi Penjualan Toko ATK**

Dikembangkan sebagai proyek pembelajaran dan penerapan pemrograman web serta pengelolaan basis data.

Repository: [https://github.com/SkyRider97/ATK_Store](https://github.com/SkyRider97/ATK_Store)

---

*Catatan: Aplikasi ini dikembangkan dan dijalankan pada lingkungan server lokal menggunakan XAMPP.*
