<?php
// ============================================================
// pegawai_hapus.php — Proses hapus data pegawai
// ============================================================
// Perbaikan: Ditambah exit setelah header() redirect
// Session check dan level check sudah benar ('Pegawai')
// ============================================================
ob_start();
session_start();
// Cek login dan level akses
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

// Ambil ID pegawai dari parameter GET
$id = $_GET['id'];

// Hapus data pegawai berdasarkan ID
$query = mysqli_query($koneksi, "DELETE FROM pegawai WHERE ID_Pegawai = '$id'");

// Redirect kembali ke daftar pegawai
header("location: pegawai.php");
exit; // WAJIB exit setelah header()
?>