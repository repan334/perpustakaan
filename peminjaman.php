<?php
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Admin','Petugas'])) {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, trim($_GET['search'])) : '';
if ($search !== '') {
    $query = "SELECT p.*, b.JUDUL, n.Nama FROM peminjaman p JOIN buku b ON p.ISBN = b.ISBN JOIN pengunjung n ON p.ID_Pengunjung = n.ID_Anggota WHERE b.JUDUL LIKE '%$search%' OR n.Nama LIKE '%$search%' OR p.status LIKE '%$search%' ORDER BY p.ID_Peminjaman DESC";
} else {
    $query = "SELECT p.*, b.JUDUL, n.Nama FROM peminjaman p JOIN buku b ON p.ISBN = b.ISBN JOIN pengunjung n ON p.ID_Pengunjung = n.ID_Anggota ORDER BY p.ID_Peminjaman DESC";
}

$data = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman</title>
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
                <th>Aksi</th>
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
        <td class="edit">
        <a href="peminjaman_edit.php?id=<?php echo $tampil['ID_Peminjaman']; ?>">Edit</a>
        <a href="peminjaman_hapus.php?id=<?php echo $tampil['ID_Peminjaman']?>">Hapus</a>
        </td>
    </tr>
<?php
    }
?>
        </table>

    <div class="tambah-universal">
        <a href="peminjaman_tambah.php" class="btun-tambah">Tambah Peminjam</a>
    </div>

    </main>
    </wrapper>
</div>
<footer>
        &copy; 2025 reifan putra pratama<br>
    </footer>
</body>
</html>
