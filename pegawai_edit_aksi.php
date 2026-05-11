<?php
include 'koneksi.php';

$id       = $_POST['id'];
$nip    = $_POST['nip'];
$nama  = $_POST['nama'];
$alamat = $_POST['alamat'];
$gender  = $_POST['gender'];

$query = mysqli_query($koneksi, "UPDATE pegawai SET nip ='$nip', nama='$nama', alamat='$alamat', gender='$gender' WHERE ID_Pegawai='$id'");

header("location: pegawai.php");
?>
