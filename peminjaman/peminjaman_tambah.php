<?php
// ============================================================
// peminjaman_tambah.php — Form tambah peminjaman baru (Admin view)
// ============================================================
// Perbaikan yang dilakukan:
// 1. DITAMBAH: session_start() dan cek login + level
//    (sebelumnya TIDAK ADA session check)
// 2. DIHAPUS: Input ID_Peminjaman manual (sudah AUTO_INCREMENT)
// 3. DIGANTI: Input angka ID_Pengunjung → dropdown nama pengunjung
//    (sama seperti yang sudah dilakukan di form_peminjaman.php versi Petugas)
// 4. DIPERBAIKI: Logout link dari formlogin.html → index.php
// ============================================================
ob_start();
session_start();
// Cek login
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: ../auth/login.php");
    exit;
}
// Cek level — hanya Admin dan Pegawai yang boleh tambah peminjaman
if (!in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
include "../config/koneksi.php";

// Query data pengunjung untuk dropdown nama peminjam
$pengunjung = mysqli_query($koneksi, "SELECT ID_Anggota, Nama FROM pengunjung ORDER BY Nama ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Tambah</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/inputbox.css">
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
            <li><a href="../admin/dashboard.php">Dashboard</a></li>
            <li><a href="../buku/buku.php">Buku</a></li>
            <li><a href="../pegawai/pegawai.php">Pegawai</a></li>
            <li><a href="../pengunjung/pengunjung.php">Pengunjung</a></li>
            <li><a href="peminjaman.php" class="aktif-pmnjm">Peminjaman</a></li>
            <li><a href="../buku/buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3>Selamat Datang Di Peminjaman</h3>
            <h5>Silahkan Tambah Data Baru</h5>
        </div>

        <div class="input-box">
            <form class="adadeh" action="peminjaman_tambah_aksi.php" method="POST" enctype="multipart/form-data">

                <!-- ID_Peminjaman DIHAPUS — sudah AUTO_INCREMENT di database -->

                <!-- ID_Pengunjung DIGANTI dari input angka → dropdown nama -->
                <!-- Nilai yang dikirim tetap ID_Anggota (angka), tapi yang -->
                <!-- terlihat oleh pengguna adalah nama pengunjung -->
                <label>Nama Peminjam</label>
                <select id="id_pengunjung" name="id_pengunjung" required>
                    <option value="">Pilih Peminjam</option>
                    <?php while($p = mysqli_fetch_array($pengunjung)): ?>
                    <option value="<?php echo $p['ID_Anggota']; ?>"><?php echo $p['Nama']; ?></option>
                    <?php endwhile; ?>
                </select><br>

                <label>Judul Buku</label>
                <select id="isbn" name="isbn" required>
                    <option value=""> Pilih Judul Buku </option>
                    <?php
                    $query_buku = mysqli_query($koneksi, "SELECT ISBN, JUDUL, stock FROM buku");
                    while($buku = mysqli_fetch_array($query_buku)){
                        $disabled = ($buku['stock'] <= 0) ? 'disabled' : '';
                        echo "<option value='".$buku['ISBN']."' $disabled>".$buku['JUDUL']." (Sisa Stok: ".$buku['stock'].")</option>";
                    }
                    ?>
                </select><br>

                <label>Tanggal Pinjam</label>
                <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" required><br>

                <!-- Tanggal Kembali DIHAPUS — diisi otomatis saat klik Kembalikan -->

                <button class="btun" type="submit">Simpan</button><br>
            </form>
        </div>
    </main>
</div>
<?php ob_end_flush(); ?>
</body>
</html>