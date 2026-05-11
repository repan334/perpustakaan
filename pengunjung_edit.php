<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="inputbox.css">
</head>
<body>
    <?php 
    include "koneksi.php";
    $id = $_GET['id'];

    $query = mysqli_query($koneksi, "SELECT * FROM pengunjung WHERE ID_Anggota ='$id'");
    while($data  = mysqli_fetch_assoc($query)){
    ?>

    <div class="wrapper">
    <h3>Edit Data</h3>
    <form action="pengunjung_edit_aksi.php" method="post">
        <table>
            <tr>
                <td class="input-box-judul">Nama</td>
                <td>
                    <input type="hidden" name="id" value="<?php echo $data['ID_Anggota'] ?>">
                    <input type="text" name="nama" value="<?php echo $data['Nama'] ?>">   
                </td>
            </tr>
            <tr>
                <td class="input-box-penulis">Kelas</td>
                <td><input type="text" name="kelas" value="<?php echo $data['Kelas']?>"></td>
            </tr>
            <tr>
                <td class="input-box-penerbit">Gender</td>
                <td><input type="text" name="gender" value="<?php echo $data['Gender']?>"></td>
            </tr>
            <tr>
                <td class="input-box-genre">Alamat</td>
                <td><input type="text" name="alamat" value="<?php echo $data['Alamat']?>"></td>
            </tr>
            <tr>
                <td class="input-box-genre">No.Telf</td>
                <td><input type="tel" name="notelf" value="<?php echo $data['No.Telf']?>"></td>
            </tr>
            <tr>
                <td class="input-box-genre">Informasi Waktu</td>
                <td><input type="datetime-local" name="informasiwaktu" value="<?php echo $data['Informasi_waktu']?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
        <a href="pengunjung.php">Lihat Semua Data</a><br>
    </form>
    </div>
    <?php } ?>
</body>