<?php
ob_start();
session_start();

// Guard: harus login
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: ../auth/login.php");
    exit;
}

include '../config/koneksi.php';

// Tampilkan pesan sukses/gagal jika ada
$pesan = '';
if (isset($_SESSION['pesan'])) {
    $pesan = $_SESSION['pesan'];
    unset($_SESSION['pesan']);
}

// Ambil daftar peminjaman yang masih berstatus 'Dipinjam'
$query_pinjam = "
    SELECT
        p.ID_Peminjaman,
        p.ISBN,
        b.JUDUL,
        pg.Nama         AS Nama_Peminjam,
        p.Tanggal_pinjam,
        p.Tanggal_kembali,
        p.status,
        DATEDIFF(CURDATE(), p.Tanggal_kembali) AS hari_terlambat
    FROM peminjaman p
    JOIN buku b ON p.ISBN = b.ISBN
    JOIN pengunjung pg ON p.ID_Pengunjung = pg.ID_Anggota
    WHERE p.status = 'Dipinjam'
    ORDER BY p.Tanggal_kembali ASC
";
$result_pinjam = mysqli_query($koneksi, $query_pinjam);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengembalian</title>
    <meta name="description" content="Halaman pengembalian buku perpustakaan E-Library berbasis trigger MySQL">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/form-pengembalian.css">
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
                <li><a href="form_peminjaman.php">Form Peminjaman</a></li>
                <li><a href="form_pengembalian.php" class="aktif-dsh">Form Pengembalian</a></li>
            </ul>
        </aside>

        <main>
            <div class="page-wrapper">

                <!-- Page Header -->
                <div class="page-header">
                    <div class="icon-wrap">
                        <i class="fas fa-undo-alt"></i>
                    </div>
                    <div>
                        <h2>Form Pengembalian Buku</h2>
                        <p>Daftar buku yang sedang dipinjam</p>
                    </div>
                </div>

                <?php if ($pesan): ?>
                    <div class="alert <?= strpos($pesan, 'Berhasil') !== false ? 'alert-success' : 'alert-error' ?>">
                        <i class="fas <?= strpos($pesan, 'Berhasil') !== false ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
                        <?= htmlspecialchars($pesan) ?>
                    </div>
                <?php endif; ?>

                <div class="table-wrap">
                    <table id="tabel-pengembalian">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th><i class="fas fa-book" style="margin-right:5px;"></i>Judul Buku</th>
                                <th><i class="fas fa-user" style="margin-right:5px;"></i>Peminjam</th>
                                <th><i class="fas fa-calendar-plus" style="margin-right:5px;"></i>Tgl Pinjam</th>
                                <th><i class="fas fa-calendar-check" style="margin-right:5px;"></i>Tgl Kembali</th>
                                <th><i class="fas fa-info-circle" style="margin-right:5px;"></i>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $ada_data = false;
                            while ($row = mysqli_fetch_assoc($result_pinjam)):
                                $ada_data = true;
                                $terlambat = (int) $row['hari_terlambat'];
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="judul-col">
                                    <i style="color:#4f7cff;margin-right:6px;"></i>
                                    <?= htmlspecialchars($row['JUDUL']) ?>
                                    <div style="font-size:0.75rem;color:#8a94a6;margin-top:2px;">
                                        ISBN: <?= htmlspecialchars($row['ISBN']) ?>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($row['Nama_Peminjam']) ?></td>
                                <td class="date-col"><?= date('d M Y', strtotime($row['Tanggal_pinjam'])) ?></td>
                                <td class="date-col">
                                    <?php if (!empty($row['Tanggal_kembali'])): ?>
                                        <?= date('d M Y', strtotime($row['Tanggal_kembali'])) ?>
                                    <?php else: ?>
                                        <em style="color:#856404;">Belum</em>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($terlambat > 0): ?>
                                        <span class="badge badge-danger">
                                            <i class="fas fa-exclamation-triangle"></i> Terlambat
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">
                                            <i class="fas fa-clock"></i> Dipinjam
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <button
                                        class="btn-kembalikan"
                                        id="btn-kembalikan-<?= $row['ID_Peminjaman'] ?>"
                                        onclick="bukaModal(
                                            <?= (int)$row['ID_Peminjaman'] ?>,
                                            '<?= addslashes(htmlspecialchars($row['JUDUL'])) ?>',
                                            '<?= htmlspecialchars($row['Nama_Peminjam']) ?>'
                                        )"
                                    >
                                        <i class="fas fa-undo-alt"></i> Kembalikan
                                    </button>
                                </td>
                            </tr>
                            <?php endwhile; ?>

                            <?php if (!$ada_data): ?>
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="fas fa-check-double"></i>
                                        <p>Tidak ada buku yang sedang dipinjam saat ini.</p>
                                    </div>
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>

    <footer>
        &copy; 2025 reifan putra pratama<br>
    </footer>

    <!-- ── Modal Konfirmasi ───────────────────────────────────── -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal-box">
            <div class="modal-icon"></div>
            <h3>Konfirmasi Pengembalian</h3>
            <p>Anda yakin ingin mengembalikan buku berikut?</p>
            <div class="modal-book-title" id="modal-judul">—</div>
            <p style="font-size:0.82rem;color:#8a94a6;margin-bottom:18px;">
                Peminjam: <strong id="modal-peminjam">—</strong><br>
                Stok akan bertambah otomatis via
            </p>
            <form method="POST" action="proses_pengembalian.php" id="form-kembalikan">
                <input type="hidden" name="id_peminjaman" id="input-id-peminjaman" value="">
                <div class="modal-actions">
                    <button type="button" class="btn-batal" onclick="tutupModal()">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn-konfirmasi">
                        <i class="fas fa-check"></i> Ya, Kembalikan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaModal(id, judul, peminjam) {
            document.getElementById('modal-judul').textContent       = judul;
            document.getElementById('modal-peminjam').textContent    = peminjam;
            document.getElementById('input-id-peminjaman').value     = id;
            document.getElementById('modalOverlay').classList.add('active');
        }

        function tutupModal() {
            document.getElementById('modalOverlay').classList.remove('active');
        }

        // Tutup modal jika klik area luar
        document.getElementById('modalOverlay').addEventListener('click', function(e) {
            if (e.target === this) tutupModal();
        });
    </script>

</body>
</html>
<?php ob_end_flush(); ?>
