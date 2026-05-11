<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <header>
        <h3>E-Library</h3>
        <li><a href="index.php" class="out">Logout</a></li>
    </header>

<div class="double">
    <aside>
        <h1>Menu</h1>
        <ul class="sidebar">
            <li><a href="dashboard.php" class="aktif-dsh">Dashboard</a></li>
            <li><a href="buku.php">Buku</a></li>
            <li><a href="pegawai.php">Pegawai</a></li>
            <li><a href="pengunjung.php">Pengunjung</a></li>
            <li><a href="peminjaman.php">Peminjaman</a></li>
            <li><a href="buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>

    <main>
        <div class="card">
            <h3>Selamat Datang!!!</h3>
            <h5>Di aplikasi e-library SMK N 1 Bantul</h5>
        </div>
        <img class="smk" src="uploads/smkbantul.png" alt="">
        <p>Selamat datang di e-library smk negeri 1 bantul dimana kamu bisa megetahui info buku peminjaman buku, daftar riwayat peminjaman dan lain lain dalam sebuah website multingfungsi yang bisa diakses dihandphone kapan pun dan dimana pun, info lebih lengkap silahkan mengeksplore halaman ini selamat menikmati!!</p>
        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Enim laborum eligendi impedit adipisci omnis sed laudantium recusandae vitae deleniti beatae?Lorem ipsum dolor sit amet consectetur, adipisicing elit. A, quaerat corporis aut sapiente nostrum velit exercitationem ab beatae voluptate harum, illo accusantium doloremque repellendus explicabo mollitia blanditiis soluta unde eum facilis amet aspernatur. Omnis nisi beatae nemo inventore sunt earum.</p>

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
                $koneksi = mysqli_connect("localhost", "root", "", "perpus.repan");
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
