<?php
ob_start();
session_start();

// Guard: harus login
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

// Ambil data dari form
$isbn        = mysqli_real_escape_string($koneksi, $_POST['isbn']);
$id_peminjam = mysqli_real_escape_string($koneksi, $_POST['id_peminjam']);
$tgl_mulai   = mysqli_real_escape_string($koneksi, $_POST['tgl_mulai']);

// 🔑 FIX 1: Kolom di database adalah 'ID_User' (U kapital), bukan 'ID_user'
// Jika session null, default ke '-' agar tidak crash
$nama_peminjam = mysqli_real_escape_string($koneksi, $_SESSION['Nama'] ?? '-');

// Status HARUS sesuai nilai ENUM di database: 'Dipinjam' atau 'Dikembalikan'
$status      = 'Dipinjam'; // 🔑 FIX 2: Huruf kapital D sesuai definisi ENUM di DB

// Tanggal_kembali TIDAK dihitung — akan diisi otomatis saat klik Kembalikan
// Kolom Tanggal_kembali sekarang sudah NULL-able (setelah ALTER TABLE)

// Validasi sederhana
if (empty($isbn) || empty($id_peminjam) || empty($tgl_mulai)) {
    $_SESSION['pesan'] = "Gagal: Semua field harus diisi!";
    header("Location: form_peminjaman.php");
    exit;
}

// Cek stok buku sebelum menyimpan
$cek_stock  = mysqli_query($koneksi, "SELECT stock, JUDUL FROM buku WHERE ISBN = '$isbn'");
$data_stock = mysqli_fetch_assoc($cek_stock);

if (!$data_stock || $data_stock['stock'] <= 0) {
    $_SESSION['pesan'] = "Gagal: Stok buku \"" . htmlspecialchars($data_stock['JUDUL'] ?? '') . "\" sudah habis!";
    header("Location: form_peminjaman.php");
    exit;
}

// INSERT ke tabel peminjaman
// 🔑 FIX 4: Hapus 'id_user' dari INSERT — kolom itu TIDAK ADA di tabel peminjaman!
// Kolom yang tersedia: ID_Peminjaman, ID_Pengunjung, ISBN, Tanggal_pinjam,
//                      Tanggal_kembali, status, peminjam
// Tanggal_kembali = NULL karena buku belum dikembalikan
$query = "INSERT INTO peminjaman (ID_Pengunjung, ISBN, Tanggal_pinjam, Tanggal_kembali, status, peminjam)
          VALUES ('$id_peminjam', '$isbn', '$tgl_mulai', NULL, '$status', '$nama_peminjam')";

if (mysqli_query($koneksi, $query)) {
    // Kurangi stok buku setelah peminjaman berhasil disimpan
    mysqli_query($koneksi, "UPDATE buku SET stock = stock - 1 WHERE ISBN = '$isbn'");

    $_SESSION['pesan'] = "Berhasil menyimpan peminjaman!";
    header("Location: form_peminjaman.php");
    exit;
} else {
    $_SESSION['pesan'] = "Gagal menyimpan peminjaman: " . mysqli_error($koneksi);
    header("Location: form_peminjaman.php");
    exit;
}

ob_end_flush();
?>