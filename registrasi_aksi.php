<?php
ob_start();
session_start();
include 'koneksi.php';

// Ambil data dari form
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);
$nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
$alamat   = mysqli_real_escape_string($koneksi, $_POST['alamat']);
$gender   = mysqli_real_escape_string($koneksi, $_POST['gender']);

// Cek apakah username sudah ada
$cek = mysqli_query($koneksi, "SELECT * FROM user WHERE Username = '$username'");
if (mysqli_num_rows($cek) > 0) {
    $_SESSION['reg_error'] = "Username '$username' sudah terdaftar! Silakan gunakan username lain.";
    header("Location: registrasi.php");
    exit;
}

// Insert ke tabel user (Level default = Peminjam)
$insert_user = mysqli_query($koneksi, "INSERT INTO user (Nama, Username, Password, Level) VALUES ('$nama', '$username', '$password', 'Peminjam')");

if ($insert_user) {
    // Insert ke tabel pengunjung
    $insert_pengunjung = mysqli_query($koneksi, "INSERT INTO pengunjung (Nama, Kelas, Gender, Alamat, `No.Telf`, Informasi_waktu, level) VALUES ('$nama', '-', '$gender', '$alamat', '-', NOW(), 'Peminjam')");

    if ($insert_pengunjung) {
        $_SESSION['reg_success'] = "Registrasi berhasil! Silakan login dengan akun Anda.";
        header("Location: registrasi.php");
        exit;
    } else {
        $_SESSION['reg_error'] = "Gagal menyimpan data pengunjung: " . mysqli_error($koneksi);
        header("Location: registrasi.php");
        exit;
    }
} else {
    $_SESSION['reg_error'] = "Gagal menyimpan data user: " . mysqli_error($koneksi);
    header("Location: registrasi.php");
    exit;
}

ob_end_flush();
?>
