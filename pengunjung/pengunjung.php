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
    <title>Table pegawai</title>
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
            <li><a href="../admin/dashboard.php">Dashboard</a></li>
            <li><a href="../buku/buku.php">Buku</a></li>
            <li><a href="../pegawai/pegawai.php">Pegawai</a></li>
            <li><a href="pengunjung.php" class="aktif-pngjung">Pengunjung</a></li>
            <li><a href="../peminjaman/peminjaman.php">Peminjaman</a></li>
            <li><a href="../buku/buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3>Selamat Datang Di Tabel Pengunjung</h3>
            <h5>Berikut adalah informasi seputar pengunjung</h5>
        </div>
        <h3 class="pe">Riwayat Pengunjung</h3>
        <wrapper>
        <table>
        <thead>
            <tr class="head">
                <th>ID Pengunjung</th>
                <th>Nama</th>
                <th>NIS</th>
                <th>Kelas</th>
                <th>Gender</th>
                <th>Alamat</th>
                <th>No.Telf</th>
                <th>Informasi Waktu</th>
                <th>Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $connect = mysqli_connect("localhost", "root", "", "perpus.repan");
                $search = isset($_GET['search']) ? mysqli_real_escape_string($connect, trim($_GET['search'])) : '';
                if ($search !== '') {
                    $data = mysqli_query($connect, "SELECT * FROM pengunjung WHERE ID_Anggota LIKE '%$search%' OR Nama LIKE '%$search%' OR Kelas LIKE '%$search%' OR Gender LIKE '%$search%' OR Alamat LIKE '%$search%'");
                } else {
                    $data = mysqli_query($connect, "SELECT * FROM pengunjung");
                }
                
            while($tampilkan = mysqli_fetch_array($data)){
?>
    <tr>
        <td><?php echo $tampilkan['ID_Anggota']; ?></td>
        <td><?php echo $tampilkan['Nama']; ?></td>
        <td><?php echo $tampilkan['NIS']; ?></td>
        <td><?php echo $tampilkan['Kelas']; ?></td>
        <td><?php echo $tampilkan['Gender']; ?></td>
        <td><?php echo $tampilkan['Alamat']; ?></td>
        <td><?php echo $tampilkan['No.Telf']; ?></td>
        <td><?php echo $tampilkan['Informasi_waktu']; ?></td>
        <td><?php echo $tampilkan['level']; ?></td>
        <td class="edit">
        <a href="pengunjung_edit.php?id=<?php echo $tampilkan['ID_Anggota']; ?>">Edit</a>
        <a href="pengunjung_hapus.php?id=<?php echo $tampilkan['ID_Anggota']?>">Hapus</a>
        </td>
    </tr>
<?php 
    }
?>
        </tbody>
        </table>
    </wrapper>
    <div class="tambah-universal">
        <a href="pengunjung_tambah.php" class="btun-tambah">Tambah Pengunjung</a>
    </div>
</div>
    <footer>
        &copy; 2025 reifan putra pratama<br>
    </footer>
</body>
</html>
