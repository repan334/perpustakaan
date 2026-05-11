<?php
ob_start();
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Admin','Petugas'])) {
    header("Location: index.php");
    exit;
}
include 'koneksi.php';

$id       = $_POST['id'];
$judul    = $_POST['judul'];
$penulis  = $_POST['penulis'];
$penerbit = $_POST['penerbit'];
$genre    = $_POST['genre'];
$stock    = $_POST['stock'];

$query = mysqli_query($koneksi, "UPDATE buku SET judul ='$judul', penulis ='$penulis', penerbit='$penerbit', genre ='$genre', stock ='$stock' WHERE isbn ='$id'");

header("location: buku.php");
?>
