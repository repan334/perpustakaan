<?php
ob_start();
session_start();
include 'koneksi.php';

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

$sql = "SELECT * FROM user WHERE Username = '$username' AND Password = '$password'";

$result = mysqli_query($koneksi, $sql);

if ($result && mysqli_num_rows($result) == 1) {

    $user = mysqli_fetch_assoc($result);
    $_SESSION['Login'] = true;
    $_SESSION['ID_user'] = $user['ID_user'];
    $_SESSION['Nama'] = $user['Nama'];
    $_SESSION['Level'] = $user['Level'];

    // redirect berdasarkan level
    if ($user['Level'] == 'Admin') {
        header("Location: dashboard.php");
    } elseif ($user['Level'] == 'Petugas') {
        header("Location: dashboard_petugas.php");
    } else {
        header("Location: dashboard_peminjam.php");
    }
    exit;
} else {
    $_SESSION['error'] = "Username atau Password salah!";
    header("Location: index.php");
    exit;
}
ob_end_flush();
?>