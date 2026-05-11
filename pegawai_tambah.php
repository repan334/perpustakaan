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
        <li><a href="formlogin.html" class="out">Logout</a></li>
    </header>

<div class="double">
    <aside>
        <h1>Menu</h1>
        <ul class="sidebar">
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="buku.php">Buku</a></li>
            <li><a href="pegawai.php" class="aktif-pgwai">Pegawai</a></li>
            <li><a href="pengunjung.php">Pengunjung</a></li>
            <li><a href="peminjaman.php">Peminjaman</a></li>
            <li><a href="buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3>Selamat Datang Di Tambah Pegawai</h3>
            <h5>Silahkan Tambah Pegawai Baru</h5>
        </div>

    <!-- <div> -->
        <div class="input-box">
            <form class="adadeh" action="pegawai_tambah_aksi.php" method="POST" enctype="multipart/form-data">

                <label for="tambah">ID_Pegawai</label>
                <input type="text" id="tambah" name="id_pegawai" required><br>

                <label>NIP</label>
                <input type="number" id="tambah" name="nip" required><br>

                <label>Nama</label>
                <input type="text" id="nama" name="nama" required><br>

                <label>Alamat</label>
                <input type="text" id="alamat" name="alamat" required><br>

                <label>Gender</label>
                <input type="text" id="gender" name="gender" required><br>

                <button class="btun" type="submit">Simpan</button><br>
                </form>
                
            </form>
        </div>
        <!-- <a class="link" href="#">Login</a> -->
    <!-- </div> -->
    </main>
</body>
</html>