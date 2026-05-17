<?php
// ============================================================
// pegawai_edit.php — Form edit data pegawai
// ============================================================
// Perbaikan yang dilakukan:
// 1. Level check sudah benar ('Pegawai')
// 2. DIGANTI: Input text gender → dropdown <select> dengan pre-selected value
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
    <title>Edit Pegawai</title>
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
            <li><a href="pegawai.php" class="aktif-pgwai">Pegawai</a></li>
            <li><a href="../pengunjung/pengunjung.php">Pengunjung</a></li>
            <li><a href="../peminjaman/peminjaman.php">Peminjaman</a></li>
            <li><a href="../buku/buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <?php 
        include "../config/koneksi.php";
        $id = $_GET['id'];

        $query = mysqli_query($koneksi, "SELECT * FROM pegawai WHERE ID_Pegawai = '$id'");
        while($data  = mysqli_fetch_assoc($query)){
        ?>

        <div class="card">
            <h3>Edit Data Pegawai</h3>
            <h5>Perbarui informasi pegawai di bawah ini</h5>
        </div>

        <div class="input-box">
            <form class="adadeh" action="pegawai_edit_aksi.php" method="post">
                <input type="hidden" name="id" value="<?php echo $data['ID_Pegawai'] ?>">

                <label for="edit-nip">NIP</label>
                <input type="text" id="edit-nip" name="nip" value="<?php echo $data['NIP'] ?>" required>

                <label for="edit-nama">Nama</label>
                <input type="text" id="edit-nama" name="nama" value="<?php echo $data['Nama'] ?>" required>

                <label for="edit-alamat">Alamat</label>
                <input type="text" id="edit-alamat" name="alamat" value="<?php echo $data['Alamat'] ?>" required>

                <!-- Gender DIGANTI dari input text → dropdown select -->
                <!-- Menggunakan selected untuk menampilkan nilai yang sudah ada di database -->
                <label for="edit-gender">Gender</label>
                <select id="edit-gender" name="gender" required>
                    <option value="Laki laki" <?php echo ($data['Gender'] == 'Laki laki') ? 'selected' : ''; ?>>Laki laki</option>
                    <option value="Perempuan" <?php echo ($data['Gender'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                </select>

                <button class="btun" type="submit">Simpan Perubahan</button>
            </form>
            <a class="back-link" href="pegawai.php">← Kembali ke Semua Data</a>
        </div>

        <?php } ?>
    </main>
</div>
</body>
</html>