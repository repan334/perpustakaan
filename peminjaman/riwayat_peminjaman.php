<?php
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

// Tangkap keyword pencarian dan filter status
$search = isset($_GET['search']) ? mysqli_real_escape_string($koneksi, trim($_GET['search'])) : '';
$filter_status = isset($_GET['status']) ? mysqli_real_escape_string($koneksi, $_GET['status']) : '';

// Query riwayat peminjaman SEMUA user (untuk pegawai)
$query = "SELECT p.*, b.JUDUL, b.PENULIS, b.PENERBIT, n.Nama as NamaPeminjam, n.Kelas, n.`No.Telf`
          FROM peminjaman p 
          JOIN buku b ON p.ISBN = b.ISBN 
          JOIN pengunjung n ON p.ID_Pengunjung = n.ID_Anggota 
          WHERE 1=1";

// Filter berdasarkan pencarian (judul buku atau nama peminjam)
if ($search !== '') {
    $query .= " AND (b.JUDUL LIKE '%$search%' OR n.Nama LIKE '%$search%')";
}

// Filter berdasarkan status
if ($filter_status !== '' && $filter_status !== 'semua') {
    $query .= " AND p.status = '$filter_status'";
}

$query .= " ORDER BY p.Tanggal_pinjam DESC";

$data = mysqli_query($koneksi, $query);

// Error handling jika query gagal
if (!$data) {
    die("<div style='background:#f8d7da; color:#721c24; padding:20px; margin:20px; border-radius:8px; border-left:4px solid #dc3545;'>
        <h3>❌ Error Database</h3>
        <p><strong>Pesan Error:</strong> " . mysqli_error($koneksi) . "</p>
        <p><strong>Kemungkinan Penyebab:</strong></p>
        <ul>
            <li>Kolom <code>No_Telf</code> belum ada di tabel <code>pengunjung</code></li>
            <li>Nama kolom salah atau typo</li>
        </ul>
        <p><strong>Solusi:</strong></p>
        <ol>
            <li>Buka phpMyAdmin</li>
            <li>Pilih database <code>perpus.repan</code></li>
            <li>Jalankan query: <code>ALTER TABLE pengunjung ADD COLUMN No_Telf VARCHAR(20) NULL AFTER Alamat;</code></li>
            <li>Atau buka file: <code>fix_no_telf.sql</code> dan jalankan query di dalamnya</li>
        </ol>
        <p><a href='cek_struktur_pengunjung.php' style='color:#0056b3;'>🔍 Cek Struktur Tabel Pengunjung</a></p>
        <p><a href='dashboard_petugas.php' style='color:#0056b3;'>← Kembali ke Dashboard</a></p>
    </div>");
}

$total_peminjaman = mysqli_num_rows($data);

// Hitung statistik keseluruhan
$stat_dipinjam = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'Dipinjam'");
$stat_dikembalikan = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status = 'Dikembalikan'");
$count_dipinjam = mysqli_fetch_assoc($stat_dipinjam)['total'];
$count_dikembalikan = mysqli_fetch_assoc($stat_dikembalikan)['total'];
$count_total = $count_dipinjam + $count_dikembalikan;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - Pegawai</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/riwayat.css">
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
            <li><a href="../petugas/dashboard.php">Dashboard</a></li>
            <li><a href="riwayat_peminjaman.php" class="aktif-pmnjm">Riwayat Peminjaman</a></li>
            <li><a href="form_peminjaman.php">Form Peminjaman</a></li>
            <li><a href="form_pengembalian.php">Form Pengembalian</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3><i class="fas fa-history" style="margin-right:10px;"></i>Riwayat Peminjaman Semua User</h3>
            <h5>Halo <strong><?= htmlspecialchars($_SESSION['Nama']); ?></strong>, berikut adalah riwayat peminjaman buku dari semua anggota perpustakaan</h5>
        </div>

        <!-- Statistik -->
        <div class="stats-container">
            <div class="stat-card">
                <h3><?= $count_total; ?></h3>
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
        <form method="GET" action="riwayat_peminjaman.php" class="filter-container">
            <input 
                type="text" 
                name="search" 
                placeholder="Cari berdasarkan judul buku atau nama peminjam..." 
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
                <a href="riwayat_peminjaman.php" class="btn-reset">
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
                <th>Nama Peminjam</th>
                <th>Kelas</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Kontak</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while($tampil = mysqli_fetch_array($data)){
                $status_class = $tampil['status'] === 'Dipinjam' ? 'status-dipinjam' : 'status-dikembalikan';
                
                // Hitung keterlambatan jika masih dipinjam
                $terlambat = '';
                if ($tampil['status'] === 'Dipinjam') {
                    $tgl_kembali = strtotime($tampil['Tanggal_kembali']);
                    $hari_ini = strtotime(date('Y-m-d'));
                    $selisih_hari = floor(($hari_ini - $tgl_kembali) / (60 * 60 * 24));
                    
                    if ($selisih_hari > 0) {
                        $terlambat = " <span style='color:#e74c3c;font-weight:bold;' class='info-tooltip' data-info='Terlambat {$selisih_hari} hari'>⚠️</span>";
                    }
                }
?>
    <tr>
        <td><?= $no++; ?></td>
        <td><strong><?= htmlspecialchars($tampil['NamaPeminjam']); ?></strong></td>
        <td><?= htmlspecialchars($tampil['Kelas']); ?></td>
        <td><?= htmlspecialchars($tampil['JUDUL']); ?></td>
        <td><?= date('d/m/Y', strtotime($tampil['Tanggal_pinjam'])); ?></td>
        <td><?= !empty($tampil['Tanggal_kembali']) ? date('d/m/Y', strtotime($tampil['Tanggal_kembali'])) : '<em style="color:#856404;">Belum</em>'; ?><?= $terlambat; ?></td>
        <td>
            <span class="status-badge <?= $status_class; ?>">
                <?= $tampil['status'] === 'Dipinjam' ? '📖 Dipinjam' : '✅ Dikembalikan'; ?>
            </span>
        </td>
        <td>
            <?php if (!empty($tampil['No.Telf'])): ?>
                <a href="tel:<?= htmlspecialchars($tampil['No.Telf']); ?>" style="color:#667eea;text-decoration:none;">
                    <i class="fas fa-phone"></i> <?= htmlspecialchars($tampil['No.Telf']); ?>
                </a>
            <?php else: ?>
                <span style="color:#999;font-style:italic;">
                    <i class="fas fa-phone-slash"></i> Tidak ada
                </span>
            <?php endif; ?>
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
            <p>Belum ada transaksi peminjaman atau tidak ada data yang sesuai dengan filter.</p>
        </div>
        <?php endif; ?>

        <div class="tambah-universal" style="margin-top: 20px;">
            <a href="form_peminjaman.php" class="btun-tambah">
                <i class="fas fa-plus-circle"></i> Tambah Peminjaman Baru
            </a>
        </div>
    </main>
</div>
<footer>
    &copy; 2025 reifan putra pratama<br>
</footer>
</body>
</html>
