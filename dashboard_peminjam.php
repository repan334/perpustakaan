<?php
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: index.php");
    exit;
}

// Koneksi database
$koneksi = mysqli_connect("localhost", "root", "", "perpus.repan");

// Tangkap keyword pencarian dari URL (method GET)
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, trim($_GET['search'])) : '';

// Query SQL: filter berdasarkan judul jika ada keyword
if ($search !== '') {
    $data = mysqli_query($koneksi, "SELECT * FROM buku WHERE JUDUL LIKE '%$search%'");
} else {
    $data = mysqli_query($koneksi, "SELECT * FROM buku");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peminjam</title>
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
            <li><a href="dashboard_peminjam.php" class="aktif-dsh">Dashboard</a></li>
            <li><a href="peminjam_riwayat.php">Riwayat Peminjaman</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3>Selamat Datang Di Menu Buku!!</h3>
            <h5>Berikut adalah informasi buku dan jumlah halaman buku tersebut</h5>
        </div>

        <!-- Form Pencarian -->
        <form method="GET" action="dashboard_peminjam.php" style="margin: 15px 0; display: flex; gap: 10px; align-items: center;">
            <input 
                type="text" 
                name="search" 
                placeholder="Cari buku berdasarkan judul..." 
                value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                style="padding: 10px 15px; border: 2px solid #ddd; border-radius: 8px; font-size: 14px; width: 300px; outline: none; transition: border-color 0.3s;"
            >
            <button type="submit" style="padding: 10px 20px; background: linear-gradient(135deg, #667eea, #764ba2); color: white; border: none; border-radius: 8px; cursor: pointer; font-size: 14px; transition: transform 0.2s;">
                <i class="fas fa-search"></i> Cari
            </button>
            <?php if ($search !== ''): ?>
                <a href="dashboard_peminjam.php" style="padding: 10px 15px; background: #e74c3c; color: white; border-radius: 8px; text-decoration: none; font-size: 14px;">
                    <i class="fas fa-times"></i> Reset
                </a>
            <?php endif; ?>
        </form>

        <?php if ($search !== ''): ?>
            <p style="margin: 10px 0; color: #666; font-style: italic;">
                Menampilkan hasil pencarian untuk: <strong>"<?= htmlspecialchars($search); ?>"</strong>
                (<?= mysqli_num_rows($data); ?> buku ditemukan)
            </p>
        <?php endif; ?>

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