<?php 
include 'koneksi.php';

$id = $_GET['id'];

$query = mysqli_query($koneksi, "DELETE FROM pengunjung WHERE id_anggota = '$id'");

header("location: pengunjung.php");
?>