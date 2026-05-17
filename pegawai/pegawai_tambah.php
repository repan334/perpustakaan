<?php
// ============================================================
// pegawai_tambah.php — Form tambah pegawai baru
// ============================================================
// Perbaikan yang dilakukan:
// 1. Level check sudah benar ('Pegawai')
// 2. DIHAPUS: Input ID_Pegawai manual (sudah AUTO_INCREMENT di database)
// 3. DIGANTI: Input text gender → dropdown <select> sesuai ENUM('Laki laki','Perempuan')
// 4. DIPERBAIKI: Logout link dari formlogin.html → index.php
// ============================================================
session_start();
// Cek login — pastikan user sudah login
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pegawai</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/inputbox.css">
</head>
<body>
    <header>
        E-Library
        <li><a href="../auth/logout.php" class="out">Logout</a></li>
    </header>

<div class="double">
    <aside>
        <h1>Menu</h1>
        <ul class="sidebar">
            <li><a href="../admin/dashboard.php">Dashboard</a></li>
            <li><a href="../buku/buku.php">Buku</a></li>
            <li><a href="pegawai.php" class="aktif-pgwai">Pegawai</a></li>
            <li><a href="../pengunjung/pengunjung.php">Pengunjung</a></li>
            <li><a href="../peminjaman/peminjaman.php">Peminjaman</a></li>
            <li><a href="../buku/buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3>Selamat Datang Di Tambah Pegawai</h3>
            <h5>Silahkan Tambah Pegawai Baru</h5>
        </div>

        <div class="input-box">
            <form class="adadeh" action="pegawai_tambah_aksi.php" method="POST" enctype="multipart/form-data">

                <!-- ID_Pegawai DIHAPUS — sudah AUTO_INCREMENT di database, -->
                <!-- tidak perlu diisi manual oleh pengguna -->

                <label>NIP</label>
                <input type="number" id="nip" name="nip" required><br>

                <label>Nama</label>
                <input type="text" id="nama" name="nama" required><br>

                <label>Alamat</label>
                <input type="text" id="alamat" name="alamat" required><br>

                <!-- Gender DIGANTI dari input text → dropdown select -->
                <!-- Karena kolom Gender di tabel pegawai adalah ENUM('Laki laki','Perempuan') -->
                <!-- Input text bebas bisa mengisi nilai yang tidak valid -->
                <label>Gender</label>
                <select id="gender" name="gender" required>
                    <option value="">Pilih Gender</option>
                    <option value="Laki laki">Laki laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select><br>

                <button class="btun" type="submit">Simpan</button><br>
            </form>
        </div>
    </main>
</div>
</body>
</html>