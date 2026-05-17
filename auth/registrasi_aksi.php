<?php
ob_start();
session_start();
include '../config/koneksi.php';

// Ambil data dari form — Username TIDAK lagi dari input user
// Username = ID_Pengunjung (auto-generated setelah INSERT pengunjung)
// Password = NIS
$nis      = mysqli_real_escape_string($koneksi, $_POST['nis']);
$nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat   = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$gender   = mysqli_real_escape_string($koneksi, $_POST['gender']);

// LANGKAH 1: Insert ke tabel pengunjung DULU
// Karena kita butuh ID_Anggota (auto-increment) sebagai Username
$insert_pengunjung = mysqli_query($koneksi, "INSERT INTO pengunjung (Nama, NIS, Kelas, Gender, Alamat, `No.Telf`, Informasi_waktu, level) VALUES ('$nama', '$nis', '-', '$gender', '$alamat', '-', NOW(), 'Peminjam')");

if ($insert_pengunjung) {
    // LANGKAH 2: Ambil ID_Anggota yang baru saja di-generate
    $id_pengunjung = mysqli_insert_id($koneksi);

    // LANGKAH 3: Cek apakah ID_Pengunjung sudah ada di tabel user (seharusnya tidak)
    $cek = mysqli_query($koneksi, "SELECT * FROM user WHERE Username = '$id_pengunjung'");
    if (mysqli_num_rows($cek) > 0) {
        // Sangat jarang terjadi, tapi handle edge case
        $_SESSION['reg_error'] = "ID Pengunjung '$id_pengunjung' sudah terdaftar sebagai user!";
        // Rollback: hapus pengunjung yang baru diinsert
        mysqli_query($koneksi, "DELETE FROM pengunjung WHERE ID_Anggota = '$id_pengunjung'");
        header("Location: registrasi.php");
        exit;
    }

    // LANGKAH 4: Insert ke tabel user
    // Username = ID_Pengunjung, Password = NIS
    $insert_user = mysqli_query($koneksi, "INSERT INTO user (Nama, Username, Password, Level) VALUES ('$nama', '$id_pengunjung', '$nis', 'Peminjam')");

    if ($insert_user) {
        // Berhasil! Tampilkan ID_Pengunjung sebagai info login
        $_SESSION['reg_success'] = "Registrasi berhasil! Username Anda adalah: $id_pengunjung (Password: NIS Anda)";
        header("Location: registrasi.php");
        exit;
    } else {
        $_SESSION['reg_error'] = "Gagal menyimpan data user: " . mysqli_error($koneksi);
        header("Location: registrasi.php");
        exit;
    }
} else {
    $_SESSION['reg_error'] = "Gagal menyimpan data pengunjung: " . mysqli_error($koneksi);
    header("Location: registrasi.php");
    exit;
}

ob_end_flush();
?>
