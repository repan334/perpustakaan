<?php
include 'koneksi.php';

$id_anggota  = $_POST['id_anggota'];
$nama    = $_POST['nama'];
$kelas  = $_POST['kelas'];
$gender = $_POST['gender'];
$alamat    = $_POST['alamat'];
$notelfon  = $_POST['notelfon'];
$informasiwaktu = $_POST['informasiwaktu'];

mysqli_query($koneksi, "INSERT INTO pengunjung VALUES ('$id_anggota', '$nama', '$kelas', '$gender', '$alamat', '$notelfon', '$informasiwaktu')");

header("Location: pengunjung.php");
?>