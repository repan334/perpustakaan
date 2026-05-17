<?php
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || $_SESSION['Level'] !== 'Peminjam') {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

// Ambil ID_Anggota dari session
$id_anggota = isset($_SESSION['ID_Anggota']) ? $_SESSION['ID_Anggota'] : 0;

// Tangkap keyword pencarian dan filter status
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, trim($_GET['search'])) : '';
$filter_status = isset($_GET['status']) ? mysqli_real_escape_string($koneksi, $_GET['status']) : '';

// Query riwayat peminjaman user yang login
$query = "SELECT p.*, b.JUDUL, b.PENULIS, b.PENERBIT 
          FROM peminjaman p 
          JOIN buku b ON p.ISBN = b.ISBN 
          WHERE p.ID_Pengunjung = '$id_anggota'";

// Filter berdasarkan pencarian judul buku
if ($search !== '') {
    $query .= " AND b.JUDUL LIKE '%$search%'";
}

// Filter berdasarkan status
if ($filter_status !== '' && $filter_status !== 'semua') {
    $query .= " AND p.status = '$filter_status'";
}

$query .= " ORDER BY p.Tanggal_pinjam DESC";

$data = mysqli_query($koneksi, $query);
$total_peminjaman = mysqli_num_rows($data);

// Hitung statistik
$stat_dipinjam = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE ID_Pengunjung = '$id_anggota' AND status = 'Dipinjam'");
$stat_dikembalikan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE ID_Pengunjung = '$id_anggota' AND status = 'Dikembalikan'");
$count_dipinjam = mysqli_fetch_assoc($stat_dipinjam)['total'];
$count_dikembalikan = mysqli_fetch_assoc($stat_dikembalikan)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman Saya</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/riwayat.css">
</head>
<body>
    <header>
        E-Library
        <li><a href="../logout.php" class="out">Logout</a></li>
    </header>

<div class="double">
    <aside>
        <h1>Menu</h1>
        <ul class="sidebar">
            <li><a href="../peminjam/dashboard.php">Dashboard</a></li>
            <li><a href="peminjam_riwayat.php" class="aktif-pmnjm">Riwayat Peminjaman</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3><i class="fas fa-history" style="margin-right:10px;"></i>Riwayat Peminjaman Saya</h3>
            <h5>Halo <strong><?= htmlspecialchars($_SESSION['Nama']); ?></strong>, berikut adalah riwayat peminjaman buku Anda</h5>
        </div>

        <!-- Statistik -->
        <div class="stats-container">
            <div class="stat-card">
                <h3><?= $total_peminjaman; ?></h3>
                <p><i class="fas fa-book"></i> Total Peminjaman</p>
            </div>
            <div class="stat-card dipinjam">
                <h3><?= $count_dipinjam; ?></h3>
                <p><i class="fas fa-book-reader"></i> Sedang Dipinjam</p>
            </div>
            <div class="stat-card dikembalikan">
                <h3><?= $count_dikembalikan; ?></h3>
                <p><i class="fas fa-check-circle"></i> Sudah Dikembalikan</p>
            </div>
        </div>

        <!-- Filter & Pencarian -->
        <form method="GET" action="peminjam_riwayat.php" class="filter-container">
            <input 
                type="text" 
                name="search" 
                placeholder="Cari berdasarkan judul buku..." 
                value="<?= htmlspecialchars($search); ?>"
            >
            <select name="status">
                <option value="semua" <?= $filter_status === 'semua' ? 'selected' : ''; ?>>Semua Status</option>
                <option value="Dipinjam" <?= $filter_status === 'Dipinjam' ? 'selected' : ''; ?>>Sedang Dipinjam</option>
                <option value="Dikembalikan" <?= $filter_status === 'Dikembalikan' ? 'selected' : ''; ?>>Sudah Dikembalikan</option>
            </select>
            <button type="submit" class="btn-filter">
                <i class="fas fa-search"></i> Cari
            </button>
            <?php if ($search !== '' || $filter_status !== ''): ?>
                <a href="peminjam_riwayat.php" class="btn-reset">
                    <i class="fas fa-times"></i> Reset
                </a>
            <?php endif; ?>
        </form>

        <?php if ($search !== '' || $filter_status !== ''): ?>
            <p style="margin: 10px 0; color: #666; font-style: italic;">
                <i class="fas fa-filter"></i> Menampilkan hasil filter 
                <?php if ($search !== ''): ?>
                    untuk: <strong>"<?= htmlspecialchars($search); ?>"</strong>
                <?php endif; ?>
                <?php if ($filter_status !== '' && $filter_status !== 'semua'): ?>
                    dengan status: <strong><?= htmlspecialchars($filter_status); ?></strong>
                <?php endif; ?>
                (<?= $total_peminjaman; ?> data ditemukan)
            </p>
        <?php endif; ?>

        <h3 class="pe">Tabel Riwayat Peminjaman</h3>
        
        <?php if ($total_peminjaman > 0): ?>
        <wrapper>
        <table>
        <thead>
            <tr class="head">
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while($tampil = mysqli_fetch_array($data)){
                $status_class = $tampil['status'] === 'Dipinjam' ? 'status-dipinjam' : 'status-dikembalikan';
?>
    <tr>
        <td><?= $no++; ?></td>
        <td><strong><?= htmlspecialchars($tampil['JUDUL']); ?></strong></td>
        <td><?= htmlspecialchars($tampil['PENULIS']); ?></td>
        <td><?= htmlspecialchars($tampil['PENERBIT']); ?></td>
        <td><?= date('d/m/Y', strtotime($tampil['Tanggal_pinjam'])); ?></td>
        <td><?= !empty($tampil['Tanggal_kembali']) ? date('d/m/Y', strtotime($tampil['Tanggal_kembali'])) : '<em style="color:#856404;">Belum</em>'; ?></td>
        <td>
            <span class="status-badge <?= $status_class; ?>">
                <?= $tampil['status'] === 'Dipinjam' ? '📖 Dipinjam' : '✅ Dikembalikan'; ?>
            </span>
        </td>
    </tr>
<?php
    }
?>
        </tbody>
        </table>
        </wrapper>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>Belum Ada Riwayat Peminjaman</h3>
            <p>Anda belum pernah meminjam buku atau tidak ada data yang sesuai dengan filter.</p>
        </div>
        <?php endif; ?>
    </main>
</div>
<footer>
    &copy; 2025 reifan putra pratama<br>
</footer>
</body>
</html>
