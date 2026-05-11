<?php
ob_start();
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Admin','Petugas'])) {
    header("Location: index.php");
    exit;
}
include 'koneksi.php';

$id_pegawai = $_POST['id_pegawai'];
$nip = $_POST['nip'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$gender = $_POST['gender'];

mysqli_query($koneksi, "INSERT INTO pegawai VALUES ('$id_pegawai','$nip','$nama','$alamat','$gender')");

header("Location: pegawai.php");
?>