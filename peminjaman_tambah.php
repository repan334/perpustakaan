<?php 
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Tambah</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="inputbox.css">
</head>
<body>
    <header>
        E-Library
        <li><a href="formlogin.html" class="out">Logout</a></li>
    </header>

<div class="double">
    <aside>
        <h1>Menu</h1>
        <ul class="sidebar">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="buku.php">Buku</a></li>
            <li><a href="pegawai.php">Pegawai</a></li>
            <li><a href="pengunjung.php">Pengunjung</a></li>
            <li><a href="peminjaman.php" class="aktif-pmnjm">Peminjaman</a></li>
            <li><a href="buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3>Selamat Datang Di Peminjaman</h3>
            <h5>Silahkan Tambah Data Baru</h5>
        </div>
    <!-- <div> -->
        <div class="input-box">
            <form class="adadeh" action="peminjaman_tambah_aksi.php" method="POST" enctype="multipart/form-data">

                <label for="tambah">ID_Peminjaman</label>
                <input type="number" id="tambah" name="id_peminjaman" required><br>

                <label>ID_Pengunjung</label>
                <input type="number" id="tambah" name="id_pengunjung" required><br>

                <label>ISBN</label>
                <select id="isbn" name="isbn" required>
                    <option value=""> Pilih Judul Buku </option>
                    <?php
                    $query_buku = mysqli_query($koneksi, "SELECT ISBN, JUDUL, stock FROM buku");
                    while($buku = mysqli_fetch_array($query_buku)){
                        $disabled = ($buku['stock'] <= 0) ? 'disabled' : '';
                        echo "<option value='".$buku['ISBN']."' $disabled>".$buku['JUDUL']." (Sisa Stok: ".$buku['stock'].")</option>";
                    }
                    ?>
                </select><br>

                <label>Tanggal_pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required><br>

                <label>Tanggal_kembali</label>
                <input type="date" id="tanggal_kembali" name="tanggal_kembali" required><br>

                <button class="btun" type="submit">Simpan</button><br>
                </form>

            </form>
        </div>
        <!-- <a class="link" href="#">Login</a> -->
    <!-- </div> -->
    </main>
</body>
</html>