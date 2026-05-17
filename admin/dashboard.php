<?php
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || $_SESSION['Level'] !== 'Admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
    <header>
        <h3>E-Library</h3>
        <li><a href="../auth/logout.php" class="out">Logout</a></li>
    </header>

<div class="double">
    <aside>
        <h1>Menu</h1>
        <ul class="sidebar">
            <li><a href="dashboard.php" class="aktif-dsh">Dashboard</a></li>
            <li><a href="../buku/buku.php">Buku</a></li>
            <li><a href="../pegawai/pegawai.php">Pegawai</a></li>
            <li><a href="../pengunjung/pengunjung.php">Pengunjung</a></li>
            <li><a href="../peminjaman/peminjaman.php">Peminjaman</a></li>
            <li><a href="../buku/buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>

    <main>
        <div class="card">
            <h3>Selamat Datang!!!</h3>
            <h5>Di aplikasi e-library SMK N 1 Bantul</h5>
        </div>
        <img class="smk" src="../uploads/smkbantul.png" alt="">
        <p>Selamat datang di e-library smk negeri 1 bantul dimana kamu bisa megetahui info buku peminjaman buku, daftar riwayat peminjaman dan lain lain dalam sebuah website multingfungsi yang bisa diakses dihandphone kapan pun dan dimana pun, info lebih lengkap silahkan mengeksplore halaman ini selamat menikmati!!</p>

        <table>
        <thead>
            <tr class="head">
                <th>ISBN</th>
                <th>JUDUL</th>
                <th>PENULIS</th>
                <th>PENERBIT</th>
                <th>GENRE</th>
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
    </tr>
<?php
    }
?>
        </tbody>
        </table>
    <main>
</div>

    <footer>
        &copy; 2025 reifan putra pratama<br>
    </footer>
</body>
</html>
