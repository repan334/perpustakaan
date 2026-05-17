<?php
// ============================================================
// pengunjung_tambah_aksi.php — Proses simpan pengunjung baru
// ============================================================
// Perbaikan yang dilakukan:
// 1. DITAMBAH: ob_start(), session_start(), cek login + level
//    (sebelumnya TIDAK ADA session check)
// 2. DIHAPUS: $id_anggota dari POST (ID sudah AUTO_INCREMENT)
// 3. DIPERBAIKI: INSERT query — hapus ID_Anggota dari daftar kolom
//    (biarkan database mengisi otomatis)
// 4. Kolom `level` di INSERT sudah benar (kolom sudah ada di tabel)
// 5. DITAMBAH: exit setelah header()
// ============================================================
ob_start();
session_start();
// Cek login — tanpa ini, siapapun bisa POST ke URL ini
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: ../auth/login.php");
    exit;
}
// Cek level — hanya Admin dan Pegawai yang boleh tambah pengunjung
if (!in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

// Ambil data dari form POST — ID_Anggota TIDAK diambil (auto-increment)
$nama           = $_POST['nama'];
$nis            = $_POST['nis'];
$kelas          = $_POST['kelas'];
$gender         = $_POST['gender'];
$alamat         = $_POST['alamat'];
$notelfon       = $_POST['notelfon'];
$informasiwaktu = $_POST['informasiwaktu'];
$level          = isset($_POST['level']) ? $_POST['level'] : 'Peminjam';

// INSERT tanpa menyertakan ID_Anggota — database mengisi otomatis via AUTO_INCREMENT
// NIS ditambahkan setelah Nama
mysqli_query($koneksi, "INSERT INTO pengunjung (Nama, NIS, Kelas, Gender, Alamat, `No.Telf`, Informasi_waktu, level) VALUES ('$nama', '$nis', '$kelas', '$gender', '$alamat', '$notelfon', '$informasiwaktu', '$level')");

// Redirect kembali ke daftar pengunjung
header("Location: pengunjung.php");
exit; // WAJIB exit setelah header()
?>