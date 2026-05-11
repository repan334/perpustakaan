<?php
ob_start();
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Admin','Petugas'])) {
    header("Location: index.php");
    exit;
}
include 'koneksi.php';

$isbn     = $_POST['isbn'];
$judul    = $_POST['judul'];
$penulis  = $_POST['penulis'];
$penerbit = $_POST['penerbit'];
$genre    = $_POST['genre'];
$stock    = $_POST['stock'];

mysqli_query($koneksi, "INSERT INTO buku VALUES ('$isbn','$judul','$penulis','$penerbit','$genre', '$stock')");

header("Location: buku.php");
?>