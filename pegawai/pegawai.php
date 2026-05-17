<?php
session_start();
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
    <title>Document</title>
    <link rel="stylesheet" href="../css/dashboard.css">
<body>

<div class="container">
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
            <h3>Selamat Datang Di Tabel Pegawai</h3>
            <h5>Berikut adalah informasi seputar pegawai perpustakaan</h5>
        </div>
        <h3 class="pe">Informasi pegawai / pustakawan</h3>
        <wrapper>
        <table>
        <thead>
            <tr class="head">
                <th>ID Pegawai</th>
                <th>NIP</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Gender</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $connect = mysqli_connect("localhost", "root", "", "perpus.repan");
            if(!$connect) {
                die("Koneksi gagal: " . mysqli_connect_error());
            }
                $search = isset($_GET['search']) ? mysqli_real_escape_string($connect, trim($_GET['search'])) : '';
                if ($search !== '') {
                    $data = mysqli_query($connect, "SELECT * FROM pegawai WHERE ID_Pegawai LIKE '%$search%' OR NIP LIKE '%$search%' OR Nama LIKE '%$search%' OR Alamat LIKE '%$search%' OR Gender LIKE '%$search%'");
                } else {
                    $data = mysqli_query($connect, "SELECT * FROM pegawai");
                }
                
            while($tampilkan = mysqli_fetch_array($data)){
?>
    <tr>
        <td><?php echo $tampilkan['ID_Pegawai']; ?></td>
        <td><?php echo $tampilkan['NIP']; ?></td>
        <td><?php echo $tampilkan['Nama']; ?></td>
        <td><?php echo $tampilkan['Alamat']; ?></td>
        <td><?php echo $tampilkan['Gender']; ?></td>
        <td class="edit">
        <a href="pegawai_edit.php?id=<?php echo $tampilkan['ID_Pegawai']; ?>">Edit</a>
        <a href="pegawai_hapus.php?id=<?php echo $tampilkan['ID_Pegawai']?>">Hapus</a>
        </td>
    </tr>
<?php 
    }
?>
        </tbody>
        </table>
    </wrapper>
    <div class="tambah-universal">
        <a href="pegawai_tambah.php" class="btun-tambah">Tambah Pegawai</a>
    </div>
</div>
    <footer>
        &copy; 2025 reifan putra pratama<br>
    </footer>
</body>
</div>
</html>