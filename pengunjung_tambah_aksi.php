<?php
include 'koneksi.php';

$id_anggota  = $_POST['id_anggota'];
$nama    = $_POST['nama'];
$kelas  = $_POST['kelas'];
$gender = $_POST['gender'];
$alamat    = $_POST['alamat'];
$notelfon  = $_POST['notelfon'];
$informasiwaktu = $_POST['informasiwaktu'];
$level = isset($_POST['level']) ? $_POST['level'] : 'Peminjam';

mysqli_query($koneksi, "INSERT INTO pengunjung (ID_Anggota, Nama, Kelas, Gender, Alamat, `No.Telf`, Informasi_waktu, level) VALUES ('$id_anggota', '$nama', '$kelas', '$gender', '$alamat', '$notelfon', '$informasiwaktu', '$level')");

header("Location: pengunjung.php");
?>