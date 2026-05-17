<?php
// ============================================================
// pengunjung_edit.php — Form edit data pengunjung
// ============================================================
// Perbaikan yang dilakukan:
// 1. DIGANTI: Input text gender → dropdown <select> dengan pre-selected value
// 2. Session check sudah ada dan level sudah benar ('Pegawai')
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
    <title>Edit Pengunjung</title>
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
            <li><a href="pengunjung.php" class="aktif-pngjung">Pengunjung</a></li>
            <li><a href="../peminjaman/peminjaman.php">Peminjaman</a></li>
            <li><a href="../buku/buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <?php 
        include "../config/koneksi.php";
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

                <label for="edit-nis">NIS</label>
                <input type="text" id="edit-nis" name="nis" value="<?php echo $data['NIS'] ?>" placeholder="Masukkan NIS" required>

                <!-- Kelas DIGANTI dari input text → dropdown select -->
                <!-- Sesuai ENUM: 'XI RPL 2','XI RPL 1','XI AKL 1','XI MP 1','Other' -->
                <?php 
                $kelas_enum = ['XI RPL 2', 'XI RPL 1', 'XI AKL 1', 'XI MP 1'];
                $kelas_saat_ini = $data['Kelas'];
                $is_other = !in_array($kelas_saat_ini, $kelas_enum) && $kelas_saat_ini !== '';
                ?>
                <label for="edit-kelas">Kelas</label>
                <select id="kelas-select" name="kelas_select" required onchange="toggleOtherKelas(this)">
                    <option value="" disabled>-- Pilih Kelas --</option>
                    <?php foreach ($kelas_enum as $k): ?>
                    <option value="<?= $k ?>" <?= ($kelas_saat_ini === $k) ? 'selected' : '' ?>><?= $k ?></option>
                    <?php endforeach; ?>
                    <option value="Other" <?= $is_other ? 'selected' : '' ?>>Other</option>
                </select>

                <div id="other-kelas-container" style="display:<?= $is_other ? 'block' : 'none' ?>;">
                    <label>Tulis Kelas Lainnya</label>
                    <input type="text" id="kelas-other-input" name="kelas_other" 
                           value="<?= $is_other ? htmlspecialchars($kelas_saat_ini) : '' ?>"
                           placeholder="Masukkan kelas..."
                           <?= $is_other ? 'required' : 'disabled' ?>>
                </div>

                <input type="hidden" id="kelas-final" name="kelas" value="">

                <!-- Gender DIGANTI dari input text → dropdown select -->
                <!-- Menggunakan selected untuk menampilkan nilai yang sudah ada -->
                <label for="edit-gender">Gender</label>
                <select id="edit-gender" name="gender" required>
                    <option value="Laki laki" <?php echo ($data['Gender'] == 'Laki laki' || $data['Gender'] == 'Laki Laki') ? 'selected' : ''; ?>>Laki laki</option>
                    <option value="Perempuan" <?php echo ($data['Gender'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                </select>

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

<script>
// Toggle tampilan input "Other" kelas
function toggleOtherKelas(selectEl) {
    var container = document.getElementById('other-kelas-container');
    var otherInput = document.getElementById('kelas-other-input');
    if (selectEl.value === 'Other') {
        container.style.display = 'block';
        otherInput.disabled = false;
        otherInput.required = true;
    } else {
        container.style.display = 'none';
        otherInput.disabled = true;
        otherInput.required = false;
        otherInput.value = '';
    }
}

// Set nilai kelas final saat form disubmit
document.querySelector('form.adadeh').addEventListener('submit', function(e) {
    var selectEl = document.getElementById('kelas-select');
    var otherInput = document.getElementById('kelas-other-input');
    var finalInput = document.getElementById('kelas-final');

    if (selectEl.value === 'Other') {
        finalInput.value = otherInput.value;
    } else {
        finalInput.value = selectEl.value;
    }
});
</script>
</body>
</html>