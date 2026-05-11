<?php
ob_start();
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Admin','Petugas'])) {
    header("Location: index.php");
    exit;
}
include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "DELETE FROM pegawai WHERE ID_Pegawai = '$id'");

header("location: pegawai.php");
?>