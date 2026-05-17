<?php
ob_start();
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

$isbn         = mysqli_real_escape_string($koneksi, $_POST['isbn']);
$judul        = mysqli_real_escape_string($koneksi, $_POST['judul']);
$penulis      = mysqli_real_escape_string($koneksi, $_POST['penulis']);
$penerbit     = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
$tahun_terbit = mysqli_real_escape_string($koneksi, $_POST['tahun_terbit']);
$genre        = mysqli_real_escape_string($koneksi, $_POST['genre']);
$stock        = mysqli_real_escape_string($koneksi, $_POST['stock']);

// Validasi tahun terbit
$tahun_sekarang = 2026; // Tahun saat ini
if ($tahun_terbit > $tahun_sekarang) {
    $_SESSION['error_message'] = "❌ Gagal menambahkan buku! Tahun terbit ($tahun_terbit) tidak boleh melebihi tahun saat ini ($tahun_sekarang).";
    header("Location: buku_tambah.php");
    exit;
}

if ($tahun_terbit < 1000) {
    $_SESSION['error_message'] = "❌ Gagal menambahkan buku! Tahun terbit tidak valid (minimal tahun 1000).";
    header("Location: buku_tambah.php");
    exit;
}

// Insert data ke database
$query = "INSERT INTO buku (ISBN, JUDUL, PENULIS, PENERBIT, tahun_terbit, GENRE, stock) 
          VALUES ('$isbn', '$judul', '$penulis', '$penerbit', '$tahun_terbit', '$genre', '$stock')";

if (mysqli_query($koneksi, $query)) {
    $_SESSION['success_message'] = "✅ Buku berhasil ditambahkan!";
} else {
    $_SESSION['error_message'] = "❌ Gagal menambahkan buku: " . mysqli_error($koneksi);
}

header("Location: buku.php");
exit;
?>