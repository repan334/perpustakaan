<?php
// ============================================================
// peminjaman_edit_aksi.php — Proses update data peminjaman
// ============================================================
// Perbaikan yang dilakukan:
// 1. DITAMBAH: ob_start(), session_start(), cek login + level
//    (sebelumnya TIDAK ADA session check)
// 2. DIHAPUS: Duplicate header("location: peminjaman.php") di baris terakhir
//    (sebelumnya ada 2 redirect — yang di dalam if dan yang di luar)
// 3. DITAMBAH: exit setelah setiap header()
// ============================================================
ob_start();
session_start();
// Cek login
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: ../auth/login.php");
    exit;
}
// Cek level — hanya Admin dan Pegawai yang boleh edit peminjaman
if (!in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

// Ambil data dari form POST
$id             = $_POST['id'];
$id_pengunjung  = $_POST['id_pengunjung'];
$isbn           = $_POST['isbn'];
$tgl_peminjaman = $_POST['tgl_peminjaman'];
// Tanggal_kembali TIDAK diambil dari form — diisi otomatis saat klik Kembalikan
$status         = strtolower($_POST['status']);

// Ambil status lama untuk membandingkan perubahan stok
$query_lama  = mysqli_query($koneksi, "SELECT status FROM peminjaman WHERE ID_Peminjaman = '$id'");
$data_lama   = mysqli_fetch_assoc($query_lama);
$status_lama = strtolower($data_lama['status']);

// Update data peminjaman — Tanggal_kembali TIDAK diupdate dari sini
$query = mysqli_query($koneksi, "UPDATE peminjaman SET ID_Pengunjung ='$id_pengunjung', ISBN ='$isbn', Tanggal_pinjam='$tgl_peminjaman', status='$status' WHERE ID_Peminjaman ='$id'");

if ($query) {
    // LOGIKA STOK BUKU:
    // Jika status berubah dari 'dipinjam' → 'dikembalikan', tambah stok +1
    if ($status_lama != 'dikembalikan' && $status == 'dikembalikan') {
        mysqli_query($koneksi, "UPDATE buku SET stock = stock + 1 WHERE ISBN = '$isbn'");
    } 
    // Jika admin salah klik (dikembalikan → dipinjam), kurangi stok -1
    else if ($status_lama == 'dikembalikan' && $status == 'dipinjam') {
        mysqli_query($koneksi, "UPDATE buku SET stock = stock - 1 WHERE ISBN = '$isbn'");
    }

    // Redirect kembali ke daftar peminjaman
    header("location: peminjaman.php");
    exit; // WAJIB exit
} else {
    echo "Error: " . mysqli_error($koneksi);
}
// DIHAPUS: duplicate header("location: peminjaman.php") yang sebelumnya ada di sini
// Duplicate redirect bisa menyebabkan "headers already sent" warning
?>
