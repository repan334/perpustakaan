<?php
include 'koneksi.php';

// Menangkap data dari form
$id_peminjaman   = $_POST['id_peminjaman'];
$id_pengunjung   = $_POST['id_pengunjung'];
$isbn            = $_POST['isbn'];
$tanggal_pinjam  = $_POST['tanggal_pinjam'];
$tanggal_kembali = $_POST['tanggal_kembali'];

// Default untuk kolom yang belum ada di form
$status   = 'dipinjam';
$peminjam = '-';

// Cek apakah stock masih ada
$cek_stock  = mysqli_query($koneksi, "SELECT stock FROM buku WHERE ISBN = '$isbn'");
$data_stock = mysqli_fetch_assoc($cek_stock);

if ($data_stock && $data_stock['stock'] > 0) {

    $query = "INSERT INTO peminjaman (ID_Peminjaman, ID_Pengunjung, ISBN, Tanggal_pinjam, Tanggal_kembali, status, peminjam) 
              VALUES ('$id_peminjaman', '$id_pengunjung', '$isbn', '$tanggal_pinjam', '$tanggal_kembali', '$status', '$peminjam')";

    if (mysqli_query($koneksi, $query)) {
        // Kurangi stok buku setelah peminjaman berhasil disimpan
        mysqli_query($koneksi, "UPDATE buku SET stock = stock - 1 WHERE ISBN = '$isbn'");
        header("Location: peminjaman.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }

} else {
    echo "<script>alert('Gagal! Stok buku sudah habis.'); window.location='peminjaman_tambah.php';</script>";
}
?>