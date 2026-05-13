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
    <title>Edit Pegawai</title>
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
            <li><a href="pegawai.php" class="aktif-pgwai">Pegawai</a></li>
            <li><a href="pengunjung.php">Pengunjung</a></li>
            <li><a href="peminjaman.php">Peminjaman</a></li>
            <li><a href="buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <?php 
        include "koneksi.php";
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

                <label for="edit-gender">Gender</label>
                <input type="text" id="edit-gender" name="gender" value="<?php echo $data['Gender'] ?>" required>

                <button class="btun" type="submit">Simpan Perubahan</button>
            </form>
            <a class="back-link" href="pegawai.php">← Kembali ke Semua Data</a>
        </div>

        <?php } ?>
    </main>
</div>
</body>
</html>