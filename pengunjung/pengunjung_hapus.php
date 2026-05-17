<?php
// ============================================================
// pengunjung_hapus.php — Proses hapus data pengunjung
// ============================================================
// Perbaikan yang dilakukan:
// 1. DITAMBAH: ob_start(), session_start(), cek login + level
//    (sebelumnya TIDAK ADA session check SAMA SEKALI —
//     siapapun bisa mengakses URL ini langsung dan menghapus data)
// 2. DITAMBAH: exit setelah header()
// ============================================================
ob_start();
session_start();
// Cek login — tanpa ini, siapapun bisa akses URL dan hapus data
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: ../auth/login.php");
    exit;
}
// Cek level — hanya Admin dan Pegawai yang boleh hapus pengunjung
if (!in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

// Ambil ID pengunjung dari parameter GET
$id = $_GET['id'];

// Hapus data pengunjung berdasarkan ID_Anggota
$query = mysqli_query($koneksi, "DELETE FROM pengunjung WHERE id_anggota = '$id'");

// Redirect kembali ke daftar pengunjung
header("location: pengunjung.php");
exit; // WAJIB exit setelah header()
?>