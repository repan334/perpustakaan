<?php
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Admin','Petugas'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pegawai Edit</title>
    <link rel="stylesheet" href="inputbox.css">
</head>
<body>
    <?php 
    include "koneksi.php";
    $id = $_GET['id'];

    $query = mysqli_query($koneksi, "SELECT * FROM pegawai WHERE ID_Pegawai =  '$id'");
    while($data  = mysqli_fetch_assoc($query)){
    ?>

    <div class="wrapper">
    <h3>Edit Data</h3>
    <form action="pegawai_edit_aksi.php" method="post">
        <table>
            <tr>
                <td class="input-box-judul">NIP</td>
                <td>
                    <input type="hidden" name="id" value="<?php echo $data['ID_Pegawai'] ?>">
                    <input type="text" name="nip" value="<?php echo $data['NIP'] ?>">   
                </td>
            </tr>
            <tr>
                <td class="input-box-penulis">Nama</td>
                <td><input type="text" name="nama" value="<?php echo $data['Nama']?>"></td>
            </tr>
            <tr>
                <td class="input-box-penerbit">Alamat</td>
                <td><input type="text" name="alamat" value="<?php echo $data['Alamat']?>"></td>
            </tr>
            <tr>
                <td class="input-box-genre">Gender</td>
                <td><input type="text" name="gender" value="<?php echo $data['Gender']?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
        <a href="pegawai.php">Lihat Semua Data</a><br>
    </form>
    </div>
    <?php } ?>
</body>