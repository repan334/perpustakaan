<?php
// ============================================================
// pengunjung_tambah.php — Form tambah pengunjung baru
// ============================================================
// Perbaikan yang dilakukan:
// 1. DITAMBAH: session_start() dan cek login + level
//    (sebelumnya TIDAK ADA session check — siapapun bisa buka form ini)
// 2. DIHAPUS: Input ID_Anggota manual (sudah AUTO_INCREMENT di database)
// 3. DIGANTI: Input text gender → dropdown <select>
// 4. DIPERBAIKI: Logout link dari formlogin.html → index.php
// ============================================================
session_start();
// Cek login — pastikan user sudah login
if (!isset($_SESSION['Login']) || $_SESSION['Login'] !== true) {
    header("Location: ../auth/login.php");
    exit;
}
// Cek level — hanya Admin dan Pegawai yang boleh tambah pengunjung
if (!in_array($_SESSION['Level'], ['Admin','Pegawai'])) {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengunjung Tambah</title>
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
        <div class="card">
            <h3>Selamat Datang Di Pengunjung</h3>
            <h5>Silahkan Tambah Data Pengunjung Baru</h5>
        </div>

        <div class="input-box">
            <form class="adadeh" action="pengunjung_tambah_aksi.php" method="POST" enctype="multipart/form-data">

                <!-- ID_Anggota DIHAPUS — sudah AUTO_INCREMENT di database -->
                <!-- Database akan mengisi ID secara otomatis -->

                <label>Nama</label>
                <input type="text" id="nama" name="nama" required><br>

                <label>NIS</label>
                <input type="text" id="nis" name="nis" placeholder="Masukkan NIS" required><br>

                <!-- Kelas DIGANTI dari input text → dropdown select -->
                <!-- Sesuai ENUM di database: 'XI RPL 2','XI RPL 1','XI AKL 1','XI MP 1','Other' -->
                <label>Kelas</label>
                <select id="kelas-select" name="kelas_select" required onchange="toggleOtherKelas(this)">
                    <option value="" disabled selected>Pilih Kelas</option>
                    <option value="XI RPL 2">XI RPL 2</option>
                    <option value="XI RPL 1">XI RPL 1</option>
                    <option value="XI AKL 1">XI AKL 1</option>
                    <option value="XI MP 1">XI MP 1</option>
                    <option value="Other">Other</option>
                </select><br>

                <div id="other-kelas-container" style="display:none;">
                    <label>Tulis Kelas Lainnya</label>
                    <input type="text" id="kelas-other-input" name="kelas_other" placeholder="Masukkan kelas..." disabled>
                </div>

                <input type="hidden" id="kelas-final" name="kelas" value="">

                <!-- Gender DIGANTI dari input text → dropdown select -->
                <label>Gender</label>
                <select id="gender" name="gender" required>
                    <option value="">Pilih Gender</option>
                    <option value="Laki laki">Laki laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select><br>

                <label>Alamat</label>
                <input type="text" id="alamat" name="alamat" required><br>

                <label>No.Telf</label>
                <input type="text" id="notelfon" name="notelfon" required><br>

                <label>Informasi Waktu</label>
                <input type="datetime-local" id="informasiwaktu" name="informasiwaktu" required><br>

                <label>Level</label>
                <select id="level" name="level" required>
                    <option value="Peminjam" selected>Peminjam</option>
                    <option value="Pegawai">Pegawai</option>
                    <option value="Admin">Admin</option>
                </select><br>

                <button class="btun" type="submit">Simpan</button><br>
            </form>
        </div>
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