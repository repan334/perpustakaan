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
    <title>Document</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="inputbox.css">
</head>
<body>
    <header>
        E-Library
        <li><a href="index.php" class="out">Logout</a></li>
    </header>

<div class="double">
    <aside>
        <h1>Menu</h1>
        <ul class="sidebar">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="buku.php">Buku</a></li>
            <li><a href="pegawai.php">Pegawai</a></li>
            <li><a href="pengunjung.php">Pengunjung</a></li>
            <li><a href="peminjaman.php">Peminjaman</a></li>
            <li><a href="buku_tambah.php" class="aktif-bku">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3>Selamat Datang Di Tambah Buku</h3>
            <h5>Silahkan Tambah Buku Baru</h5>
        </div>
    <!-- <div> -->
        <div class="input-box">
            <form class="adadeh" action="buku_tambah_aksi.php" method="POST" enctype="multipart/form-data">

                <label for="tambah">ISBN</label>
                <input type="text" id="tambah" name="isbn" required><br>

                <label>Judul</label>
                <input type="text" id="tambah" name="judul" required><br>

                <label>Penulis</label>
                <input type="text" id="penulis" name="penulis" required><br>

                <label>Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" required><br>

                <label>Genre</label>
                <input type="text" id="genre" name="genre" required><br>

                <label>Stock</label>
                <input type="text" id="stock" name="stock" required><br>

                <button class="btun" type="submit">Simpan</button><br>
                </form>

            </form>
        </div>
        <!-- <a class="link" href="#">Login</a> -->
    <!-- </div> -->
    </main>
</body>
</html>