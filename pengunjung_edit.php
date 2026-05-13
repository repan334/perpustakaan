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
    <title>Edit Pengunjung</title>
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
            <li><a href="pengunjung.php" class="aktif-pngjung">Pengunjung</a></li>
            <li><a href="peminjaman.php">Peminjaman</a></li>
            <li><a href="buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <?php 
        include "koneksi.php";
        $id = $_GET['id'];

        $query = mysqli_query($koneksi, "SELECT * FROM pengunjung WHERE ID_Anggota ='$id'");
        while($data  = mysqli_fetch_assoc($query)){
        ?>

        <div class="card">
            <h3>Edit Data Pengunjung</h3>
            <h5>Perbarui informasi pengunjung di bawah ini</h5>
        </div>

        <div class="input-box">
            <form class="adadeh" action="pengunjung_edit_aksi.php" method="post">
                <input type="hidden" name="id" value="<?php echo $data['ID_Anggota'] ?>">

                <label for="edit-nama">Nama</label>
                <input type="text" id="edit-nama" name="nama" value="<?php echo $data['Nama'] ?>" required>

                <label for="edit-kelas">Kelas</label>
                <input type="text" id="edit-kelas" name="kelas" value="<?php echo $data['Kelas'] ?>" required>

                <label for="edit-gender">Gender</label>
                <input type="text" id="edit-gender" name="gender" value="<?php echo $data['Gender'] ?>" required>

                <label for="edit-alamat">Alamat</label>
                <input type="text" id="edit-alamat" name="alamat" value="<?php echo $data['Alamat'] ?>" required>

                <label for="edit-notelf">No. Telf</label>
                <input type="tel" id="edit-notelf" name="notelf" value="<?php echo $data['No.Telf'] ?>" required>

                <label for="edit-waktu">Informasi Waktu</label>
                <input type="datetime-local" id="edit-waktu" name="informasiwaktu" value="<?php echo $data['Informasi_waktu'] ?>" required>

                <label for="edit-level">Level</label>
                <select id="edit-level" name="level" required>
                    <option value="Peminjam" <?php echo ($data['level'] == 'Peminjam') ? 'selected' : ''; ?>>Peminjam</option>
                    <option value="Pegawai" <?php echo ($data['level'] == 'Pegawai') ? 'selected' : ''; ?>>Pegawai</option>
                    <option value="Admin" <?php echo ($data['level'] == 'Admin') ? 'selected' : ''; ?>>Admin</option>
                </select>

                <button class="btun" type="submit">Simpan Perubahan</button>
            </form>
            <a class="back-link" href="pengunjung.php">← Kembali ke Semua Data</a>
        </div>

        <?php } ?>
    </main>
</div>
</body>
</html>