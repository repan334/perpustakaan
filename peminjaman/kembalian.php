<?php 
include '../config/koneksi.php';

$id_peminjaman = $_POST['ID_Peminjaman'];
$tgl_selesai   = date('Y-m-d');

// Ambil ISBN dari data peminjaman yang akan dikembalikan
$cek_pinjam = mysqli_query($koneksi, "SELECT ISBN, status FROM peminjaman WHERE ID_Peminjaman = '$id_peminjaman'");
$data_pinjam = mysqli_fetch_assoc($cek_pinjam);

if ($data_pinjam) {
    $isbn        = $data_pinjam['ISBN'];
    $status_lama = strtolower($data_pinjam['status']);

    // Update status peminjaman menjadi Dikembalikan
    mysqli_query($koneksi, "UPDATE peminjaman SET status = 'Dikembalikan', tgl_selesai = '$tgl_selesai' WHERE ID_Peminjaman = '$id_peminjaman'");

    // Kembalikan stok buku hanya jika status sebelumnya bukan sudah dikembalikan
    if ($status_lama !== 'dikembalikan') {
        mysqli_query($koneksi, "UPDATE buku SET stock = stock + 1 WHERE ISBN = '$isbn'");
    }
}

header("Location: peminjaman.php");
?>