<?php
// ============================================================
// peminjaman_tambah_aksi.php — Proses simpan peminjaman baru
// ============================================================
// Perbaikan yang dilakukan:
// 1. DITAMBAH: ob_start(), session_start(), cek login + level
//    (sebelumnya TIDAK ADA session check)
// 2. DIHAPUS: $id_peminjaman dari POST dan INSERT
//    (ID_Peminjaman sudah AUTO_INCREMENT, biarkan database mengisi)
// 3. DITAMBAH: exit setelah header()
// ============================================================
ob_start();
session_start();
// Cek login
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: ../auth/login.php");
    exit;
}
// Cek level — hanya Admin dan Pegawai yang boleh tambah peminjaman
if (!in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
include '../config/koneksi.php';

// Menangkap data dari form — ID_Peminjaman TIDAK diambil (auto-increment)
$id_pengunjung   = $_POST['id_pengunjung'];
$isbn            = $_POST['isbn'];
$tanggal_pinjam  = $_POST['tanggal_pinjam'];
// Tanggal_kembali TIDAK diambil dari form — akan diisi otomatis saat klik Kembalikan

// Default untuk kolom status dan peminjam
$status   = 'Dipinjam';  // Status awal selalu 'Dipinjam'
$peminjam = '-';          // Kolom peminjam diisi '-' sebagai default

// Cek apakah stock buku masih ada sebelum menyimpan
$cek_stock  = mysqli_query($koneksi, "SELECT stock FROM buku WHERE ISBN = '$isbn'");
$data_stock = mysqli_fetch_assoc($cek_stock);

if ($data_stock && $data_stock['stock'] > 0) {
    // Stok tersedia — INSERT peminjaman TANPA ID_Peminjaman (auto-increment)
    // Tanggal_kembali = NULL karena buku belum dikembalikan
    $query = "INSERT INTO peminjaman (ID_Pengunjung, ISBN, Tanggal_pinjam, Tanggal_kembali, status, peminjam) 
              VALUES ('$id_pengunjung', '$isbn', '$tanggal_pinjam', NULL, '$status', '$peminjam')";

    if (mysqli_query($koneksi, $query)) {
        // Kurangi stok buku setelah peminjaman berhasil disimpan
        mysqli_query($koneksi, "UPDATE buku SET stock = stock - 1 WHERE ISBN = '$isbn'");
        header("Location: peminjaman.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }

} else {
    // Stok habis — tampilkan peringatan dan redirect kembali
    echo "<script>alert('Gagal! Stok buku sudah habis.'); window.location='peminjaman_tambah.php';</script>";
}
?>