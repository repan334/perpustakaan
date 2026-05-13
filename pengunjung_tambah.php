<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengunjung Tambah</title>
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
            <li><a href="pengunjung.php" class="aktif-pngjung">Pengunjung</a></li>
            <li><a href="peminjaman.php">Peminjaman</a></li>
            <li><a href="buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3>Selamat Datang Di Pengunjung</h3>
            <h5>Silahkan Tambah Data Pengunjung Baru</h5>
        </div>
    <!-- <div> -->
        <div class="input-box">
            <form class="adadeh" action="pengunjung_tambah_aksi.php" method="POST" enctype="multipart/form-data">

                <label for="tambah">ID_Anggota</label>
                <input type="number" id="tambah" name="id_anggota" required><br>

                <label>Nama</label>
                <input type="text" id="tambah" name="nama" required><br>

                <label>Kelas</label>
                <input type="text" id="kelas" name="kelas" required><br>

                <label>Gender</label>
                <input type="text" id="gender" name="gender" required><br>

                <label>Alamat</label>
                <input type="text" id="alamat" name="alamat" required><br>

                <label>No.Telf</label>
                <input type="number" id="notelfon" name="notelfon" required><br>

                <label>Informasi Waktu</label>
                <input type="datetime-local" id="informasiwaktu" name="informasiwaktu" required><br>

                <label>Level</label>
                <select id="level" name="level" required>
                    <option value="Peminjam" selected>Peminjam</option>
                    <option value="Pegawai">Pegawai</option>
                    <option value="Admin">Admin</option>
                </select><br>

                <button class="btun" type="submit">Simpan</button><br>
                </form>

            </form>
        </div>
        <!-- <a class="link" href="#">Login</a> -->
    <!-- </div> -->
    </main>
</body>
</html>