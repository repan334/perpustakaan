<?php
ob_start();
session_start();

// Guard: harus login
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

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
    <link rel="stylesheet" href="dashboard.css">
    <style>
        /* ── Tabel Pengembalian ─────────────────────────────────── */
        .page-wrapper {
            padding: 24px 28px;
        }

        .page-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
        }

        .page-header .icon-wrap {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: linear-gradient(135deg, #4f7cff, #36b0f7);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.2rem;
            box-shadow: 0 4px 12px rgba(79,124,255,.35);
        }

        .page-header h2 {
            margin: 0;
            font-size: 1.25rem;
            color: #2d3a5e;
            font-weight: 700;
        }

        .page-header p {
            margin: 2px 0 0;
            font-size: 0.82rem;
            color: #8a94a6;
        }

        /* Badge status */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }

        .badge-danger {
            background: #ffe0e0;
            color: #b91c1c;
        }

        /* Trigger info card */
        .trigger-info {
            background: linear-gradient(135deg, #f0f4ff 0%, #e8f8ff 100%);
            border: 1px solid #c7d9ff;
            border-left: 4px solid #4f7cff;
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 22px;
            font-size: 0.875rem;
            color: #2d3a5e;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .trigger-info i {
            color: #4f7cff;
            font-size: 1.1rem;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .trigger-info strong {
            display: block;
            margin-bottom: 4px;
            color: #1e2d5e;
        }

        /* Tabel */
        .table-wrap {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 14px rgba(0,0,0,.08);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background: linear-gradient(90deg, #4f7cff, #36b0f7);
            color: #fff;
        }

        thead th {
            padding: 13px 16px;
            text-align: left;
            font-size: 0.85rem;
            font-weight: 600;
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid #f0f4f8;
            transition: background 0.18s;
        }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f5f8ff; }

        tbody td {
            padding: 12px 16px;
            font-size: 0.88rem;
            color: #3a4a60;
            vertical-align: middle;
        }

        .judul-col {
            font-weight: 600;
            color: #2d3a5e;
        }

        .date-col {
            white-space: nowrap;
        }

        .terlambat-tag {
            display: inline-block;
            margin-left: 6px;
            background: #ffe0e0;
            color: #b91c1c;
            border-radius: 10px;
            padding: 2px 8px;
            font-size: 0.73rem;
            font-weight: 600;
        }

        /* Tombol kembalikan */
        .btn-kembalikan {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 16px;
            background: linear-gradient(90deg, #10b981, #059669);
            color: #fff;
            border: none;
            border-radius: 7px;
            font-size: 0.83rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.15s;
            text-decoration: none;
        }

        .btn-kembalikan:hover {
            opacity: 0.88;
            transform: translateY(-1px);
        }

        /* Alert pesan */
        .alert {
            border-radius: 8px;
            padding: 11px 16px;
            margin-bottom: 18px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 52px 20px;
            color: #8a94a6;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 14px;
            color: #c7d9ff;
        }

        .empty-state p {
            font-size: 0.95rem;
            margin: 0;
        }

        /* Konfirmasi modal */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(30,45,94,.45);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(3px);
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-box {
            background: #fff;
            border-radius: 16px;
            padding: 30px 32px;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0,0,0,.18);
            animation: modalIn 0.22s ease;
        }

        @keyframes modalIn {
            from { transform: scale(0.88); opacity: 0; }
            to   { transform: scale(1);    opacity: 1; }
        }

        .modal-box .modal-icon {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 14px;
        }

        .modal-box h3 {
            text-align: center;
            margin: 0 0 8px;
            color: #2d3a5e;
            font-size: 1.1rem;
        }

        .modal-box p {
            text-align: center;
            color: #6b7a99;
            font-size: 0.88rem;
            margin: 0 0 22px;
        }

        .modal-book-title {
            text-align: center;
            font-weight: 700;
            color: #2d3a5e;
            font-size: 1rem;
            background: #f0f4ff;
            border-radius: 8px;
            padding: 8px 14px;
            margin-bottom: 22px;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
        }

        .btn-batal {
            flex: 1;
            padding: 10px;
            background: #f0f4f8;
            color: #6b7a99;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-batal:hover { background: #e2e8f0; }

        .btn-konfirmasi {
            flex: 1;
            padding: 10px;
            background: linear-gradient(90deg, #10b981, #059669);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .btn-konfirmasi:hover { opacity: 0.88; }
    </style>
</head>
<body>

    <header>
        E-Library
        <li><a href="logout.php" class="out">Logout</a></li>
    </header>

    <div class="double">
        <aside>
            <h1>Menu</h1>
            <ul class="sidebar">
                <li><a href="dashboard_petugas.php">Dashboard</a></li>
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
                                    <?= date('d M Y', strtotime($row['Tanggal_kembali'])) ?>
                                    <?php if ($terlambat > 0): ?>
                                        <span class="terlambat-tag">
                                            +<?= $terlambat ?> hari
                                        </span>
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
