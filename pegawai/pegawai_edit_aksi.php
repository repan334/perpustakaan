<?php
// ============================================================
// pegawai_edit_aksi.php — Proses update data pegawai
// ============================================================
// Perbaikan yang dilakukan:
// 1. DITAMBAH: ob_start(), session_start(), cek login + level
//    (sebelumnya TIDAK ADA session check sama sekali — siapapun bisa
//     mengakses URL ini langsung dan mengubah data pegawai)
// 2. DITAMBAH: exit setelah header() redirect
// ============================================================
ob_start();
session_start();
// Cek login — tanpa ini, siapapun bisa POST ke URL ini dan mengubah data
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: ../auth/login.php");
    exit;
}
// Cek level — hanya Admin dan Pegawai yang boleh edit data pegawai
if (!in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

// Ambil data dari form POST
$id      = $_POST['id'];
$nip     = $_POST['nip'];
$nama    = $_POST['nama'];
$alamat  = $_POST['alamat'];
$gender  = $_POST['gender'];

// Update data pegawai berdasarkan ID_Pegawai
$query = mysqli_query($koneksi, "UPDATE pegawai SET nip ='$nip', nama='$nama', alamat='$alamat', gender='$gender' WHERE ID_Pegawai='$id'");

// Redirect kembali ke daftar pegawai
header("location: pegawai.php");
exit; // WAJIB exit agar redirect bekerja dengan benar
?>
