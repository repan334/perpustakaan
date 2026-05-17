<?php
ob_start();
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

$id           = mysqli_real_escape_string($koneksi, $_POST['id']);
$judul        = mysqli_real_escape_string($koneksi, $_POST['judul']);
$penulis      = mysqli_real_escape_string($koneksi, $_POST['penulis']);
$penerbit     = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
$tahun_terbit = mysqli_real_escape_string($koneksi, $_POST['tahun_terbit']);
$genre        = mysqli_real_escape_string($koneksi, $_POST['genre']);
$stock        = mysqli_real_escape_string($koneksi, $_POST['stock']);

// Validasi tahun terbit
$tahun_sekarang = 2026; // Tahun saat ini
if ($tahun_terbit > $tahun_sekarang) {
    $_SESSION['error_message'] = "❌ Gagal mengupdate buku! Tahun terbit ($tahun_terbit) tidak boleh melebihi tahun saat ini ($tahun_sekarang).";
    header("Location: buku_edit.php?id=$id");
    exit;
}

if ($tahun_terbit < 1000) {
    $_SESSION['error_message'] = "❌ Gagal mengupdate buku! Tahun terbit tidak valid (minimal tahun 1000).";
    header("Location: buku_edit.php?id=$id");
    exit;
}

// Update data ke database
$query = "UPDATE buku SET 
          JUDUL = '$judul', 
          PENULIS = '$penulis', 
          PENERBIT = '$penerbit', 
          tahun_terbit = '$tahun_terbit',
          GENRE = '$genre', 
          stock = '$stock' 
          WHERE ISBN = '$id'";

if (mysqli_query($koneksi, $query)) {
    $_SESSION['success_message'] = "✅ Data buku berhasil diperbarui!";
} else {
    $_SESSION['error_message'] = "❌ Gagal mengupdate buku: " . mysqli_error($koneksi);
}

header("location: buku.php");
exit;
?>
