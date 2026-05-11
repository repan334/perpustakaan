<?php
include 'koneksi.php';

$id       = $_POST['id'];
$id_pengunjung    = $_POST['id_pengunjung'];
$isbn  = $_POST['isbn'];
$tgl_peminjaman = $_POST['tgl_peminjaman'];
$tgl_kembali   = $_POST['tgl_kembali'];
$status = strtolower($_POST['status']);

$query_lama = mysqli_query($koneksi, "SELECT status FROM peminjaman WHERE ID_Peminjaman = '$id'");
$data_lama = mysqli_fetch_assoc($query_lama);
$status_lama = strtolower($data_lama['status']);

$query = mysqli_query($koneksi, "UPDATE peminjaman SET ID_Pengunjung ='$id_pengunjung', ISBN ='$isbn', Tanggal_pinjam='$tgl_peminjaman', Tanggal_kembali='$tgl_kembali', status='$status' WHERE ID_Peminjaman ='$id'");

if ($query) {
    // 3. LOGIKA STOK BUKU
    // Jika awalnya 'dipinjam' lalu diubah jadi 'dikembalikan', tambah stok +1
    if ($status_lama != 'dikembalikan' && $status == 'dikembalikan') {
        mysqli_query($koneksi, "UPDATE buku SET stock = stock + 1 WHERE ISBN = '$isbn'");
    } 
    // Jika admin salah klik (awalnya udah dikembalikan, malah diedit jadi dipinjam lagi), kurangi stok -1
    else if ($status_lama == 'dikembalikan' && $status == 'dipinjam') {
        mysqli_query($koneksi, "UPDATE buku SET stock = stock - 1 WHERE ISBN = '$isbn'");
    }

    header("location: peminjaman.php");
} else {
    echo "Error: " . mysqli_error($koneksi);
}

header("location: peminjaman.php");
?>
