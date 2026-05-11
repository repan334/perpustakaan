<?php
ob_start();
session_start();

// Guard: harus login
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

// Validasi: id_peminjaman harus dikirim via POST
if (empty($_POST['id_peminjaman'])) {
    $_SESSION['pesan'] = "Gagal: ID peminjaman tidak valid.";
    header("Location: form_pengembalian.php");
    exit;
}

$id_peminjaman = (int) $_POST['id_peminjaman'];

// ---------------------------------------------------------------------------
// Langkah 1: Cek apakah data peminjaman ada dan masih berstatus 'Dipinjam'
// ---------------------------------------------------------------------------
$cek = mysqli_query(
    $koneksi,
    "SELECT ID_Peminjaman, ISBN, status FROM peminjaman
     WHERE ID_Peminjaman = $id_peminjaman"
);

if (!$cek || mysqli_num_rows($cek) === 0) {
    $_SESSION['pesan'] = "Gagal: Data peminjaman tidak ditemukan.";
    header("Location: form_pengembalian.php");
    exit;
}

$data = mysqli_fetch_assoc($cek);

if ($data['status'] !== 'Dipinjam') {
    $_SESSION['pesan'] = "Gagal: Buku ini sudah dikembalikan sebelumnya.";
    header("Location: form_pengembalian.php");
    exit;
}

// ---------------------------------------------------------------------------
// Langkah 2: UPDATE status peminjaman → 'Dikembalikan'
//
// ★ HANYA satu query ini yang dijalankan PHP.
//   MySQL Trigger 'trg_kembalikan_buku' akan otomatis menambah stock buku.
// ---------------------------------------------------------------------------
$tgl_kembali_aktual = date('Y-m-d');

$update = mysqli_query(
    $koneksi,
    "UPDATE peminjaman
     SET status = 'Dikembalikan',
         Tanggal_kembali = '$tgl_kembali_aktual'
     WHERE ID_Peminjaman = $id_peminjaman
       AND status = 'Dipinjam'"
);

if ($update && mysqli_affected_rows($koneksi) > 0) {
    // Tambah stok buku setelah pengembalian berhasil
    $isbn = $data['ISBN'];
    $update_stok = mysqli_query($koneksi, "UPDATE buku SET stock = stock + 1 WHERE ISBN = '$isbn'");

    if ($update_stok && mysqli_affected_rows($koneksi) > 0) {
        $_SESSION['pesan'] = "Berhasil! Buku telah dikembalikan dan stok diperbarui.";
    } else {
        $_SESSION['pesan'] = "Pengembalian berhasil, tapi gagal update stok: " . mysqli_error($koneksi);
    }
} else {
    $_SESSION['pesan'] = "Gagal memproses pengembalian: " . mysqli_error($koneksi);
}

header("Location: form_pengembalian.php");
ob_end_flush();
exit;
?>
