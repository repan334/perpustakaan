<?php
// ============================================================
// peminjaman_kembalikan.php — Proses kembalikan buku (GET-based)
// ============================================================
// Alur sama seperti peminjaman_hapus.php:
// 1. Cek login + level
// 2. Ambil ID dari GET
// 3. Proses pengembalian (update status + stok)
// 4. Redirect kembali ke peminjaman.php
// ============================================================
ob_start();
session_start();
// Cek login
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: ../auth/login.php");
    exit;
}
// Cek level — hanya Admin dan Pegawai yang boleh
if (!in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

// Ambil ID peminjaman dari parameter GET
$id = (int) $_GET['id'];

// Cek apakah data peminjaman ada dan masih berstatus 'Dipinjam'
$cek = mysqli_query($koneksi, "SELECT ID_Peminjaman, ISBN, status FROM peminjaman WHERE ID_Peminjaman = $id");

if (!$cek || mysqli_num_rows($cek) === 0) {
    header("Location: peminjaman.php");
    exit;
}

$data = mysqli_fetch_assoc($cek);

// Hanya proses jika status masih 'Dipinjam'
if ($data['status'] === 'Dipinjam') {
    // Update status → 'Dikembalikan' dan set tanggal kembali = hari ini
    $tgl_kembali = date('Y-m-d');
    mysqli_query($koneksi, "UPDATE peminjaman SET status = 'Dikembalikan', Tanggal_kembali = '$tgl_kembali' WHERE ID_Peminjaman = $id");

    // Tambah stok buku +1
    $isbn = $data['ISBN'];
    mysqli_query($koneksi, "UPDATE buku SET stock = stock + 1 WHERE ISBN = '$isbn'");
}

// Redirect kembali ke daftar peminjaman
header("Location: peminjaman.php");
exit;
?>
