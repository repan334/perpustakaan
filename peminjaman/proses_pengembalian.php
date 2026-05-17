<?php
// ============================================================
// proses_pengembalian.php — Proses pengembalian buku
// ============================================================
// Perbaikan yang dilakukan:
// 1. DIBERSIHKAN: Komentar tentang trigger MySQL yang menyesatkan
// 2. DIPERTAHANKAN: Update stok dari PHP (asumsi trigger BELUM diinstall)
//
// CATATAN PENTING TENTANG DOUBLE UPDATE STOK:
// ─────────────────────────────────────────────
// File trigger_pengembalian.sql mendefinisikan trigger 'trg_kembalikan_buku'
// yang akan otomatis menambah stok buku saat status berubah dari 'Dipinjam'
// ke 'Dikembalikan'. JIKA trigger ini sudah diinstall di database, maka
// kode PHP update stok di bawah ini HARUS DIHAPUS, karena stok akan
// bertambah 2x lipat (trigger +1, PHP +1 = total +2).
//
// Cara mengecek apakah trigger aktif:
// 1. Buka phpMyAdmin → pilih database perpus.repan
// 2. Klik tab "More" → "Triggers" (atau jalankan: SHOW TRIGGERS)
// 3. Jika ada trigger 'trg_kembalikan_buku', HAPUS baris update stok di bawah
// 4. Jika TIDAK ada trigger, biarkan kode ini apa adanya
// ============================================================
ob_start();
session_start();

// Guard: harus login
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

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
// Tanggal kembali diisi otomatis dengan tanggal hari ini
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
    // ---------------------------------------------------------------------------
    // Langkah 3: Tambah stok buku +1 setelah pengembalian berhasil
    // 
    // PERHATIAN: Jika trigger 'trg_kembalikan_buku' AKTIF di database,
    // HAPUS blok kode ini untuk mencegah stok bertambah 2x lipat!
    // ---------------------------------------------------------------------------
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
// Redirect dinamis — kembali ke halaman pemanggil
// Jika dipanggil dari peminjaman.php (Admin), redirect ke sana
// Jika dari form_pengembalian.php (Petugas), redirect ke sana
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
if (strpos($referer, 'peminjaman.php') !== false) {
    header("Location: peminjaman.php");
} else {
    header("Location: form_pengembalian.php");
}
ob_end_flush();
exit;
?>
