<?php
ob_start();
session_start();

// Guard: harus login, dan levelnya bukan Admin/Pegawai
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

$buku      = mysqli_query($koneksi, "SELECT ISBN, JUDUL, stock FROM buku ORDER BY JUDUL ASC");
$pengunjung = mysqli_query($koneksi, "SELECT ID_Anggota, Nama FROM pengunjung ORDER BY Nama ASC");

$id_user = isset($_SESSION['ID_user']) ? $_SESSION['ID_user'] : 'Peminjam';

// Tampilkan pesan sukses/gagal jika ada
$pesan = '';
if (isset($_SESSION['pesan'])) {
    $pesan = $_SESSION['pesan'];
    unset($_SESSION['pesan']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Peminjaman - E-Library</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/form-peminjaman.css">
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
            <li><a href="riwayat_peminjaman.php">Riwayat Peminjaman</a></li>
            <li><a href="form_peminjaman.php" class="aktif-dsh">Form Peminjaman</a></li>
            <li><a href="form_pengembalian.php">Form Pengembalian</a></li>
        </ul>
    </aside>

    <main>
        <div class="form-card">
            <h2><i class="fas fa-book-open" style="margin-right:8px;color:#4f7cff;"></i>Form Transaksi Peminjaman Buku</h2>

            <?php if ($pesan): ?>
                <div class="<?= strpos($pesan, 'Berhasil') !== false ? 'alert-success' : 'alert-error' ?>">
                    <?= htmlspecialchars($pesan) ?>
                </div>
            <?php endif; ?>

            <form action="simpan_peminjaman.php" method="POST">

                <!-- Pilih Buku berdasarkan Judul -->
                <div class="form-group">
                    <label><i class="fas fa-book" style="margin-right:5px;"></i>Judul Buku</label>
                    <select name="isbn" required>
                        <option value="">Pilih Buku</option>
                        <?php while ($cek_buku = mysqli_fetch_assoc($buku)) : ?>
                            <?php $stok_habis = ($cek_buku['stock'] <= 0); ?>
                            <option value="<?= htmlspecialchars($cek_buku['ISBN']) ?>"
                                <?= $stok_habis ? 'disabled style="color:#aaa;"' : '' ?>>
                                <?= htmlspecialchars($cek_buku['JUDUL']) ?>
                                (Stok: <?= (int)$cek_buku['stock'] ?>)
                                <?= $stok_habis ? '- HABIS' : '' ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Pilih Nama Peminjam -->
                <div class="form-group">
                    <label><i class="fas fa-user" style="margin-right:5px;"></i>Nama Peminjam</label>
                    <select name="id_peminjam" required>
                        <option value="">Peminjam</option>
                        <?php while ($cek_peminjam = mysqli_fetch_assoc($pengunjung)) : ?>
                            <option value="<?= htmlspecialchars($cek_peminjam['ID_Anggota']) ?>">
                                <?= htmlspecialchars($cek_peminjam['Nama']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Tanggal Mulai Pinjam -->
                <div class="form-group">
                    <label><i class="fas fa-calendar-alt" style="margin-right:5px;"></i>Tanggal Mulai Pinjam</label>
                    <input type="date" name="tgl_mulai" id="tgl_mulai" required
                           min="<?= date('Y-m-d') ?>"
                           value="<?= date('Y-m-d') ?>">
                </div>

                <!-- Tanggal Pengembalian DIHAPUS — diisi otomatis saat klik Kembalikan -->


                <!-- ID user dari session (hidden) -->
                <input type="hidden" name="id_user" value="<?= htmlspecialchars($_SESSION['ID_user']) ?>">

                <button type="submit" class="btn-simpan">
                    <i class="fas fa-save" style="margin-right:6px;"></i>Simpan Peminjaman
                </button>
            </form>
        </div>
    </main>
</div>

<footer>
    &copy; 2025 reifan putra pratama<br>
</footer>

</body>
</html>
<?php ob_end_flush(); ?>

