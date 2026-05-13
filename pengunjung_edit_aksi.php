<?php
ob_start();
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: index.php");
    exit;
}
include 'koneksi.php';

$id       = $_POST['id'];
$nama     = $_POST['nama'];
$kelas    = $_POST['kelas'];
$gender   = $_POST['gender'];
$alamat   = $_POST['alamat'];
$notelf   = $_POST['notelf'];
$informasiwaktu = $_POST['informasiwaktu'];
$level    = $_POST['level'];

// Ambil level lama untuk menentukan apakah ada perubahan level
$query_lama = mysqli_query($koneksi, "SELECT * FROM pengunjung WHERE ID_Anggota = '$id'");
$data_lama = mysqli_fetch_assoc($query_lama);
$level_lama = $data_lama['level'];

if ($level == 'Pegawai' && $level_lama != 'Pegawai') {
    // ============================================
    // MIGRASI: Pengunjung → Pegawai
    // ============================================
    
    // 1. Generate NIP otomatis (MAX NIP + 1)
    $query_nip = mysqli_query($koneksi, "SELECT MAX(CAST(NIP AS UNSIGNED)) AS max_nip FROM pegawai");
    $row_nip = mysqli_fetch_assoc($query_nip);
    $nip_baru = ($row_nip['max_nip'] !== null) ? (int)$row_nip['max_nip'] + 1 : 1001;
    
    // 2. Insert ke tabel pegawai (ID_Pegawai auto-increment)
    $insert_pegawai = mysqli_query($koneksi, "INSERT INTO pegawai (NIP, Nama, Alamat, Gender) VALUES ('$nip_baru', '$nama', '$alamat', '$gender')");
    
    if ($insert_pegawai) {
        // 3. Update level di tabel user
        mysqli_query($koneksi, "UPDATE user SET Level = 'Pegawai' WHERE Nama = '$nama'");
        
        // 4. Hapus dari tabel pengunjung
        mysqli_query($koneksi, "DELETE FROM pengunjung WHERE ID_Anggota = '$id'");
        
        // Redirect ke halaman pegawai
        header("Location: pegawai.php");
        exit;
    } else {
        // Gagal insert, redirect kembali dengan error
        header("Location: pengunjung_edit.php?id=$id&error=gagal_migrasi");
        exit;
    }
    
} elseif ($level == 'Admin' && $level_lama != 'Admin') {
    // ============================================
    // UPDATE LEVEL: Pengunjung → Admin
    // ============================================
    
    // Update data pengunjung termasuk level
    mysqli_query($koneksi, "UPDATE pengunjung SET Nama = '$nama', Kelas = '$kelas', Gender = '$gender', Alamat = '$alamat', `No.Telf` = '$notelf', Informasi_waktu = '$informasiwaktu', level = '$level' WHERE ID_Anggota = '$id'");
    
    // Update level di tabel user
    mysqli_query($koneksi, "UPDATE user SET Level = 'Admin' WHERE Nama = '$nama'");
    
    header("Location: pengunjung.php");
    exit;
    
} else {
    // ============================================
    // UPDATE BIASA: Tetap di pengunjung
    // ============================================
    
    mysqli_query($koneksi, "UPDATE pengunjung SET Nama = '$nama', Kelas = '$kelas', Gender = '$gender', Alamat = '$alamat', `No.Telf` = '$notelf', Informasi_waktu = '$informasiwaktu', level = '$level' WHERE ID_Anggota = '$id'");
    
    // Sync level ke tabel user juga
    mysqli_query($koneksi, "UPDATE user SET Level = '$level' WHERE Nama = '$nama'");
    
    header("Location: pengunjung.php");
    exit;
}

ob_end_flush();
?>
