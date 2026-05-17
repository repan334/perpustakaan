<?php
// ============================================================
// peminjaman_edit.php — Form edit data peminjaman
// ============================================================
// Perbaikan yang dilakukan:
// 1. Level check sudah benar ('Pegawai')
// 2. DIGANTI: Input text ID_Pengunjung → dropdown nama pengunjung
//    dengan pre-selected value berdasarkan data saat ini
// ============================================================
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman</title>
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
        <?php 
        include "../config/koneksi.php";
        $id = $_GET['id'];

        // Ambil data peminjaman yang akan diedit
        $query = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE ID_Peminjaman ='$id'");
        
        // Query semua pengunjung untuk dropdown
        $pengunjung_list = mysqli_query($koneksi, "SELECT ID_Anggota, Nama FROM pengunjung ORDER BY Nama ASC");
        
        while($data = mysqli_fetch_assoc($query)){
        ?>

        <div class="card">
            <h3>Edit Data Peminjaman</h3>
            <h5>Perbarui informasi peminjaman di bawah ini</h5>
        </div>

        <div class="input-box">
            <form class="adadeh" action="peminjaman_edit_aksi.php" method="post">
                <input type="hidden" name="id" value="<?php echo $data['ID_Peminjaman'] ?>">

                <!-- ID_Pengunjung DIGANTI dari input text → dropdown nama -->
                <!-- Nilai yang dikirim tetap ID_Anggota, yang tampil adalah nama -->
                <label for="edit-pengunjung">Nama Peminjam</label>
                <select id="edit-pengunjung" name="id_pengunjung" required>
                    <option value="">-- Pilih Peminjam --</option>
                    <?php 
                    // Loop semua pengunjung, tandai yang sesuai dengan data saat ini
                    while($p = mysqli_fetch_array($pengunjung_list)): 
                    ?>
                    <option value="<?php echo $p['ID_Anggota']; ?>" <?php echo ($p['ID_Anggota'] == $data['ID_Pengunjung']) ? 'selected' : ''; ?>>
                        <?php echo $p['Nama']; ?>
                    </option>
                    <?php endwhile; ?>
                </select>

                <label for="edit-isbn">ISBN</label>
                <input type="text" id="edit-isbn" name="isbn" value="<?php echo $data['ISBN'] ?>" required>

                <label for="edit-status">Status</label>
                <select id="edit-status" name="status">
                    <option value="Dipinjam" <?php if($data['status'] == 'Dipinjam') echo 'selected'; ?>>Dipinjam</option>
                    <option value="Dikembalikan" <?php if($data['status'] == 'Dikembalikan') echo 'selected'; ?>>Dikembalikan</option>
                </select>

                <label for="edit-tgl-pinjam">Tanggal Peminjaman</label>
                <input type="date" id="edit-tgl-pinjam" name="tgl_peminjaman" value="<?php echo $data['Tanggal_pinjam'] ?>" required>

                <!-- Tanggal Kembali — HANYA TAMPILAN, tidak bisa diedit -->
                <!-- Tanggal kembali diisi otomatis saat klik tombol Kembalikan -->
                <label>Tanggal Kembali</label>
                <?php if (!empty($data['Tanggal_kembali'])): ?>
                    <input type="text" value="<?php echo $data['Tanggal_kembali'] ?>" disabled style="background:#e9ecef; cursor:not-allowed;">
                    <small style="color:#666;">Tanggal kembali terisi otomatis saat dikembalikan</small>
                <?php else: ?>
                    <input type="text" value="Belum dikembalikan" disabled style="background:#fff3cd; color:#856404; cursor:not-allowed;">
                    <small style="color:#856404;">Akan terisi otomatis saat klik Kembalikan</small>
                <?php endif; ?>


                <button class="btun" type="submit">Simpan Perubahan</button>
            </form>
            <a class="back-link" href="peminjaman.php">← Kembali ke Semua Data</a>
        </div>

        <?php } ?>
    </main>
</div>
</body>
</html>