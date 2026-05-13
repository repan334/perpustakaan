<?php
ob_start();
session_start();

// Guard: harus login, dan levelnya bukan Admin/Pegawai
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: index.php");
    exit;
}

include 'koneksi.php';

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
    <link rel="stylesheet" href="dashboard.css">
    <style>
        .form-card {
            background: #fff;
            border-radius: 10px;
            padding: 30px 35px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.10);
            max-width: 520px;
            margin: 20px auto;
            /* Animasi kemunculan — sama seperti tabel */
            opacity: 0;
            animation: fade-out 1s ease-out forwards;
            animation-delay: .3s;
            filter: blur(5px);
            transform: scale(0.8) translateY(30px);
        }
        .form-card h2 {
            margin-bottom: 22px;
            color: #2d3a5e;
            font-size: 1.3rem;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-weight: 600;
            margin-bottom: 6px;
            color: #444;
            font-size: 0.95rem;
        }
        .form-group select,
        .form-group input[type="date"] {
            width: 100%;
            padding: 9px 12px;
            border: 1.5px solid #cdd5e0;
            border-radius: 6px;
            font-size: 0.97rem;
            background: #f8fafc;
            color: #333;
            transition: border 0.2s;
            box-sizing: border-box;
        }
        .form-group select:focus,
        .form-group input[type="date"]:focus {
            border-color: #4f7cff;
            outline: none;
            background: #fff;
        }
        .btn-simpan {
            width: 100%;
            padding: 11px;
            background: linear-gradient(90deg, #4f7cff, #36b0f7);
            color: #fff;
            border: none;
            border-radius: 7px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.2s;
            margin-top: 6px;
        }
        .btn-simpan:hover { opacity: 0.88; }
        .alert-success {
            background: #d4edda; color: #155724;
            border: 1px solid #c3e6cb;
            border-radius: 6px; padding: 10px 14px;
            margin-bottom: 16px; font-size: 0.95rem;
        }
        .alert-error {
            background: #f8d7da; color: #721c24;
            border: 1px solid #f5c6cb;
            border-radius: 6px; padding: 10px 14px;
            margin-bottom: 16px; font-size: 0.95rem;
        }
    </style>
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
            <li><a href="dashboard_petugas.php">Dashboard</a></li>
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

                <!-- Tanggal Pengembalian Buku -->
                <div class="form-group">
                    <label><i class="fas fa-calendar-check" style="margin-right:5px;"></i>Tanggal Pengembalian</label>
                    <input type="date" name="tgl_kembali" id="tgl_kembali" required
                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                           value="<?= date('Y-m-d', strtotime('+7 days')) ?>">
                </div>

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
<script>
// Sinkronisasi tanggal pengembalian saat tanggal pinjam berubah
document.getElementById('tgl_mulai').addEventListener('change', function() {
    var mulai = new Date(this.value);
    var kembaliInput = document.getElementById('tgl_kembali');

    // Min pengembalian = mulai + 1 hari
    var minKembali = new Date(mulai);
    minKembali.setDate(minKembali.getDate() + 1);

    // Default pengembalian = mulai + 7 hari
    var defaultKembali = new Date(mulai);
    defaultKembali.setDate(defaultKembali.getDate() + 7);

    var formatDate = function(d) {
        var mm = ('0' + (d.getMonth() + 1)).slice(-2);
        var dd = ('0' + d.getDate()).slice(-2);
        return d.getFullYear() + '-' + mm + '-' + dd;
    };

    kembaliInput.min = formatDate(minKembali);

    // Jika tanggal kembali saat ini lebih awal dari min baru, reset ke default
    if (!kembaliInput.value || kembaliInput.value < formatDate(minKembali)) {
        kembaliInput.value = formatDate(defaultKembali);
    }
});
</script>
</body>
</html>
<?php ob_end_flush(); ?>
