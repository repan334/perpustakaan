<?php
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: index.php");
    exit;
}

$koneksi = mysqli_connect("localhost", "root", "", "perpus.repan");

// Query utama: ambil data peminjaman + judul buku + nama peminjam
$query = "SELECT p.ID_Peminjaman, p.ID_Pengunjung, p.ISBN, p.Tanggal_pinjam, p.Tanggal_kembali, p.status,
                 b.JUDUL, n.Nama
          FROM peminjaman p
          JOIN buku b ON p.ISBN = b.ISBN
          JOIN pengunjung n ON p.ID_Pengunjung = n.ID_Anggota
          ORDER BY p.ID_Peminjaman DESC";

$data = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
            <li><a href="dashboard_peminjam.php" >Dashboard</a></li>
            <li><a href="peminjam_riwayat.php" class="aktif-dsh" >Riwayat Peminjaman</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3>Riwayat Peminjaman Buku</h3>
            <h5>Berikut adalah riwayat peminjaman beserta informasi peminjam sebelumnya</h5>
        </div>
        <h3 class="pe">Tabel Riwayat Peminjaman</h3>
        <wrapper>
        <table>
        <thead>
            <tr class="head">
                <th>No</th>
                <th>Judul Buku</th>
                <th>Nama Peminjam</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Peminjam Sebelumnya</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while($tampil = mysqli_fetch_array($data)){
                // Cari peminjam sebelumnya dari buku yang sama (ISBN sama, ID_Peminjaman lebih kecil)
                $isbn = mysqli_real_escape_string($koneksi, $tampil['ISBN']);
                $id_current = (int)$tampil['ID_Peminjaman'];

                $query_prev = "SELECT prev_p.ID_Peminjaman, prev_n.Nama
                               FROM peminjaman prev_p
                               JOIN pengunjung prev_n ON prev_p.ID_Pengunjung = prev_n.ID_Anggota
                               WHERE prev_p.ISBN = '$isbn'
                                 AND prev_p.ID_Peminjaman < $id_current
                               ORDER BY prev_p.ID_Peminjaman DESC
                               LIMIT 1";
                $result_prev = mysqli_query($koneksi, $query_prev);
                $prev = mysqli_fetch_array($result_prev);
?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $tampil['JUDUL']; ?></td>
        <td><?= $tampil['Nama']; ?></td>
        <td><?= $tampil['Tanggal_pinjam']; ?></td>
        <td><?= $tampil['Tanggal_kembali']; ?></td>
        <td><?= ucfirst($tampil['status']); ?></td>
        <td>
            <?php if($prev): ?>
                ID: <?= $prev['ID_Peminjaman']; ?> - <?= $prev['Nama']; ?>
            <?php else: ?>
                <em>Belum ada</em>
            <?php endif; ?>
        </td>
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