<?php
include 'koneksi.php';

$id       = $_POST['id'];
$nama    = $_POST['nama'];
$kelas  = $_POST['kelas'];
$gender = $_POST['gender'];
$alamat   = $_POST['alamat'];
$notelf   = $_POST['notelf'];
$informasiwaktu = $_POST['informasiwaktu'];

$query = mysqli_query($koneksi, "UPDATE pengunjung SET Nama = '$nama', Kelas = '$kelas', Gender = '$gender', Alamat = '$alamat', `No.Telf` = '$notelf', Informasi_waktu = '$informasiwaktu' WHERE ID_Anggota = '$id'");

header("location: pengunjung.php");
?>
