<?php
session_start();
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true || !in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman</title>
    <link rel="stylesheet" href="dashboard.css">
    <link rel="stylesheet" href="inputbox.css">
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
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="buku.php">Buku</a></li>
            <li><a href="pegawai.php">Pegawai</a></li>
            <li><a href="pengunjung.php">Pengunjung</a></li>
            <li><a href="peminjaman.php" class="aktif-pmnjm">Peminjaman</a></li>
            <li><a href="buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <?php 
        include "koneksi.php";
        $id = $_GET['id'];

        $query = mysqli_query($koneksi, "SELECT * FROM peminjaman WHERE ID_Peminjaman ='$id'");
        while($data  = mysqli_fetch_assoc($query)){
        ?>

        <div class="card">
            <h3>Edit Data Peminjaman</h3>
            <h5>Perbarui informasi peminjaman di bawah ini</h5>
        </div>

        <div class="input-box">
            <form class="adadeh" action="peminjaman_edit_aksi.php" method="post">
                <input type="hidden" name="id" value="<?php echo $data['ID_Peminjaman'] ?>">

                <label for="edit-pengunjung">ID Pengunjung</label>
                <input type="text" id="edit-pengunjung" name="id_pengunjung" value="<?php echo $data['ID_Pengunjung'] ?>" required>

                <label for="edit-isbn">ISBN</label>
                <input type="text" id="edit-isbn" name="isbn" value="<?php echo $data['ISBN'] ?>" required>

                <label for="edit-status">Status</label>
                <select id="edit-status" name="status">
                    <option value="Dipinjam" <?php if($data['status'] == 'Dipinjam') echo 'selected'; ?>>Dipinjam</option>
                    <option value="Dikembalikan" <?php if($data['status'] == 'Dikembalikan') echo 'selected'; ?>>Dikembalikan</option>
                </select>

                <label for="edit-tgl-pinjam">Tanggal Peminjaman</label>
                <input type="date" id="edit-tgl-pinjam" name="tgl_peminjaman" value="<?php echo $data['Tanggal_pinjam'] ?>" required>

                <label for="edit-tgl-kembali">Tanggal Kembali</label>
                <input type="date" id="edit-tgl-kembali" name="tgl_kembali" value="<?php echo $data['Tanggal_kembali'] ?>" required>

                <button class="btun" type="submit">Simpan Perubahan</button>
            </form>
            <a class="back-link" href="peminjaman.php">← Kembali ke Semua Data</a>
        </div>

        <?php } ?>
    </main>
</div>
</body>
</html>