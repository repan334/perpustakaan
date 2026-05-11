<?php
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Petugas'])) {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

$query = "SELECT p.*, b.JUDUL, n.Nama FROM peminjaman p JOIN buku b ON p.ISBN = b.ISBN JOIN pengunjung n ON p.ID_Pengunjung = n.ID_Anggota ORDER BY p.ID_Peminjaman DESC";

$data = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman</title>
    <link rel="stylesheet" href="dashboard.css">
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
            <li><a href="dashboard_petugas.php">Dashboard</a></li>
            <li><a href="riwayat_peminjaman.php" class="aktif-pmnjm">Riwayat Peminjaman</a></li>
            <li><a href="form_peminjaman.php">Form Peminjaman</a></li>
            <li><a href="form_pengembalian.php">Form Pengembalian</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3>Selamat Datang Di Riwayat peminjaman</h3>
            <h5>Berikut adalah informasi riwayat peminjaman buku</h5>
        </div>
        <h3 class="pe">Tabel Riwayat Peminjaman</h3>
    <wrapper>
        <table class="tabel">
            <tr class="head">
                <th>No</th> <th>Judul Buku</th>
                <th>Nama Peminjam</th>
                <th>Tanggal pinjam</th>
                <th>Tanggal kembali</th>
                <th>Status</th>
            </tr>
            <?php
            $no = 1;
            while($tampil = mysqli_fetch_array($data)){
?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $tampil['JUDUL']; ?></td>
        <td><?= $tampil['Nama']; ?></td> 
        <td><?= $tampil['Tanggal_pinjam']; ?></td>
        <td><?= $tampil['Tanggal_kembali']; ?></td>
        <td><?= ucfirst($tampil['status']); ?></td>
    </tr>
<?php
    }
?>
        </table>
    </main>
    </wrapper>
</div>
<footer>
        &copy; 2025 reifan putra pratama<br>
    </footer>
</body>
</html>
