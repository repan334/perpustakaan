<?php
// ============================================================
// peminjaman_hapus.php — Proses hapus data peminjaman
// ============================================================
// Perbaikan yang dilakukan:
// 1. DITAMBAH: ob_start(), session_start(), cek login + level
//    (sebelumnya TIDAK ADA session check — siapapun bisa hapus data)
// 2. DITAMBAH: exit setelah header()
// ============================================================
ob_start();
session_start();
// Cek login
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: ../auth/login.php");
    exit;
}
// Cek level — hanya Admin dan Pegawai yang boleh hapus peminjaman
if (!in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

// Ambil ID peminjaman dari parameter GET
$id = $_GET['id'];

// Hapus data peminjaman berdasarkan ID
$query = mysqli_query($koneksi, "DELETE FROM peminjaman WHERE id_peminjaman = '$id'");

// Redirect kembali ke daftar peminjaman
header("location: peminjaman.php");
exit; // WAJIB exit setelah header()
?>