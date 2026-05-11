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

    $query = mysqli_query($koneksi, "SELECT * FROM buku WHERE ISBN ='$id'");
    while($data  = mysqli_fetch_assoc($query)){
    ?>

    <div class="wrapper">
    <h3>Edit Data</h3>
    <form action="buku_edit_aksi.php" method="post">
        <table>
            <tr>
                <td class="input-box-judul">Judul</td>
                <td>
                    <input type="hidden" name="id" value="<?php echo $data['ISBN'] ?>">
                    <input type="text" name="judul" value="<?php echo $data['JUDUL'] ?>">   
                </td>
            </tr>
            <tr>
                <td class="input-box-penulis">Penulis</td>
                <td><input type="text" name="penulis" value="<?php echo $data['PENULIS']?>"></td>
            </tr>
            <tr>
                <td class="input-box-penerbit">Penerbit</td>
                <td><input type="text" name="penerbit" value="<?php echo $data['PENERBIT']?>"></td>
            </tr>
            <tr>
                <td class="input-box-genre">Genre</td>
                <td><input type="text" name="genre" value="<?php echo $data['GENRE']?>"></td>
            </tr>
            <tr>
                <td class="input-box-stock">Stock</td>
                <td><input type="text" name="stock" value="<?php echo $data['stock']?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
        <a href="buku.php">Lihat Semua Data</a><br>
    </form>
    </div>
    <?php } ?>
</body>