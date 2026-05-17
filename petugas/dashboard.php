<?php
session_start();
// Cek login + level — hanya Pegawai yang boleh akses dashboard petugas
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || $_SESSION['Level'] !== 'Pegawai') {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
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
            <li><a href="dashboard.php" class="aktif-dsh">Dashboard</a></li>
            <li><a href="../peminjaman/riwayat_peminjaman.php">Riwayat Peminjaman</a></li>
            <li><a href="../peminjaman/form_peminjaman.php">Form Peminjaman</a></li>
            <li><a href="../peminjaman/form_pengembalian.php">Form Pengembalian</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3>Selamat Datang Di Menu Buku!!</h3>
            <h5>Berikut adalah informasi buku dan jumlah halaman buku tersebut</h5>
        </div>
        <h3 class="pe">Tabel Buku</h3>
        <wrapper>
        <table>
        <thead>
            <tr class="head">
                <th>ISBN</th>
                <th>JUDUL</th>
                <th>PENULIS</th>
                <th>PENERBIT</th>
                <th>GENRE</th>
                <th>STOCK</th>
            </tr>
        </thead>
        <tbody>
            <?php
                include '../config/koneksi.php';
                $data = mysqli_query($koneksi, "SELECT * FROM buku");

            while($tampil = mysqli_fetch_array($data)){
?>
    <tr>
        <td><?php echo $tampil['ISBN']; ?></td>
        <td><?php echo $tampil['JUDUL']; ?></td>
        <td><?php echo $tampil['PENULIS']; ?></td>
        <td><?php echo $tampil['PENERBIT']; ?></td>
        <td><?php echo $tampil['GENRE']; ?></td>
        <td><?php echo $tampil['stock']; ?></td>
    </tr>
<?php
    }
?>
        </tbody>
        </table>
    </wrapper>
    </main>
</div>
<footer>
        &copy; 2025 reifan putra pratama<br>
    </footer>
</body>
</html>