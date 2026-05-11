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

    $query = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE ID_Peminjaman ='$id'");
    while($data  = mysqli_fetch_assoc($query)){
    ?>

    <div class="wrapper">
    <h3>Edit Data</h3>
    <form action="peminjaman_edit_aksi.php" method="post">
        <table>
            <tr>
                <td class="input-box-judul">ID_Pengunjung</td>
                <td>
                    <input type="hidden" name="id" value="<?php echo $data['ID_Peminjaman'] ?>">
                    <input type="text" name="id_pengunjung" value="<?php echo $data['ID_Pengunjung'] ?>">   
                </td>
            </tr>
            <tr>
                <td class="input-box-penulis">ISBN</td>
                <td><input type="text" name="isbn" value="<?php echo $data['ISBN']?>"></td>
            </tr>
            <tr>
                <td class="check-dikembalikan">Status</td>
                <td>
                    <select name="status" id="status">
                        <option value="Dipinjam" <?php if($data['status'] == 'Dipinjam') echo 'selected'; ?>>Dipinjam</option>
                        <option value="Dikembalikan" <?php if($data['status'] == 'Dikembalikan') echo 'selected'; ?>>Dikembalikan</option>
                    </select>
            </tr>
            <tr>
                <td class="input-box-penerbit">Tanggal Peminjaman</td>
                <td><input type="date" name="tgl_peminjaman" value="<?php echo $data['Tanggal_pinjam']?>"></td>
            </tr>
            <tr>
                <td class="input-box-genre">Tanggal Kembali</td>
                <td><input type="date" name="tgl_kembali" value="<?php echo $data['Tanggal_kembali']?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="Simpan"></td>
            </tr>
        </table>
        <a href="peminjaman.php">Lihat Semua Data</a><br>
    </form>
    </div>
    <?php } ?>
</body>