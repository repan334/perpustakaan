<?php
// ============================================================
// pegawai_tambah_aksi.php — Proses simpan pegawai baru
// ============================================================
// Perbaikan yang dilakukan:
// 1. Session check sudah ada dan level 'Pegawai' sudah benar
// 2. DIHAPUS: $id_pegawai dari POST (ID sudah AUTO_INCREMENT)
// 3. DIPERBAIKI: INSERT query — tidak menyertakan ID_Pegawai
//    (biarkan database mengisi otomatis lewat AUTO_INCREMENT)
// 4. DITAMBAH: exit setelah header() redirect
// ============================================================
ob_start();
session_start();
// Cek login dan level akses
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

// Ambil data dari form POST — ID_Pegawai TIDAK diambil (auto-increment)
$nip    = $_POST['nip'];
$nama   = $_POST['nama'];
$alamat = $_POST['alamat'];
$gender = $_POST['gender'];

// INSERT tanpa menyertakan ID_Pegawai — database akan mengisi otomatis
// Format: INSERT INTO pegawai (kolom1, kolom2, ...) VALUES (nilai1, nilai2, ...)
mysqli_query($koneksi, "INSERT INTO pegawai (NIP, Nama, Alamat, Gender) VALUES ('$nip','$nama','$alamat','$gender')");

// Redirect kembali ke daftar pegawai
header("Location: pegawai.php");
exit; // WAJIB exit agar kode setelah header() tidak dieksekusi
?>