<?php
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
    <title>Document</title>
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
            <li><a href="buku.php">Buku</a></li>
            <li><a href="../pegawai/pegawai.php">Pegawai</a></li>
            <li><a href="../pengunjung/pengunjung.php">Pengunjung</a></li>
            <li><a href="../peminjaman/peminjaman.php">Peminjaman</a></li>
            <li><a href="buku_tambah.php" class="aktif-bku">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3>Selamat Datang Di Tambah Buku</h3>
            <h5>Silahkan Tambah Buku Baru</h5>
        </div>

        <?php
        // Tampilkan pesan error jika ada
        if (isset($_SESSION['error_message'])) {
            echo '<div style="background:#f8d7da; color:#721c24; padding:15px; border-radius:8px; margin:15px 0; border-left:4px solid #dc3545;">';
            echo $_SESSION['error_message'];
            echo '</div>';
            unset($_SESSION['error_message']);
        }
        
        // Tampilkan pesan success jika ada
        if (isset($_SESSION['success_message'])) {
            echo '<div style="background:#d4edda; color:#155724; padding:15px; border-radius:8px; margin:15px 0; border-left:4px solid #28a745;">';
            echo $_SESSION['success_message'];
            echo '</div>';
            unset($_SESSION['success_message']);
        }
        ?>

    <!-- <div> -->
        <div class="input-box">
            <form class="adadeh" action="buku_tambah_aksi.php" method="POST" enctype="multipart/form-data">

                <label for="tambah">ISBN</label>
                <input type="text" id="tambah" name="isbn" required><br>

                <label>Judul</label>
                <input type="text" id="tambah" name="judul" required><br>

                <label>Penulis</label>
                <input type="text" id="penulis" name="penulis" required><br>

                <label>Penerbit</label>
                <input type="text" id="penerbit" name="penerbit" required><br>

                <label>Tahun Terbit</label>
                <input type="number" id="tahun_terbit" name="tahun_terbit" min="1000" max="2026" placeholder="Contoh: 2024" required>
                <small style="display:block; color:#666; margin-top:5px; font-size:0.85rem;">
                    ⚠️ Tahun terbit tidak boleh melebihi tahun saat ini (2026)
                </small><br>

                <label>Genre</label>
                <select id="genre-select" name="genre_select" required onchange="toggleOtherGenre(this)">
                    <option value="" disabled selected>Pilih Genre</option>
                    <option value="Financial">Financial</option>
                    <option value="Dongeng">Dongeng</option>
                    <option value="Masakan">Masakan</option>
                    <option value="Kisah Cinta">Kisah Cinta</option>
                    <option value="Horor">Horor</option>
                    <option value="Psikologis">Psikologis</option>
                    <option value="Matematika">Matematika</option>
                    <option value="Astronomi">Astronomi</option>
                    <option value="Geografis">Geografis</option>
                    <option value="Dewasa">Dewasa</option>
                    <option value="Kekeluargaan">Kekeluargaan</option>
                    <option value="Teknologi">Teknologi</option>
                    <option value="Pendidikan">Pendidikan</option>
                    <option value="Nasionalisme">Nasionalisme</option>
                    <option value="Other">Other</option>
                </select><br>

                <div id="other-genre-container" style="display:none;">
                    <label>Tulis Genre Lainnya</label>
                    <input type="text" id="genre-other-input" name="genre_other" placeholder="Masukkan genre..." disabled>
                </div>

                <input type="hidden" id="genre-final" name="genre" value="">

                <label>Stock</label>
                <input type="text" id="stock" name="stock" required><br>

                <button class="btun" type="submit">Simpan</button><br>
                </form>

            </form>
        </div>
        <!-- <a class="link" href="#">Login</a> -->
    <!-- </div> -->
    </main>

<script>
function toggleOtherGenre(selectEl) {
    var container = document.getElementById('other-genre-container');
    var otherInput = document.getElementById('genre-other-input');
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

document.querySelector('form.adadeh').addEventListener('submit', function(e) {
    var selectEl = document.getElementById('genre-select');
    var otherInput = document.getElementById('genre-other-input');
    var finalInput = document.getElementById('genre-final');
    
    // Validasi tahun terbit
    var tahunTerbit = document.getElementById('tahun_terbit').value;
    var tahunSekarang = 2026;
    
    if (parseInt(tahunTerbit) > tahunSekarang) {
        e.preventDefault();
        alert('❌ Tahun terbit tidak boleh melebihi tahun saat ini (' + tahunSekarang + ')!\n\nAnda memasukkan: ' + tahunTerbit);
        document.getElementById('tahun_terbit').focus();
        return false;
    }
    
    if (parseInt(tahunTerbit) < 1000) {
        e.preventDefault();
        alert('❌ Tahun terbit tidak valid! Minimal tahun 1000.\n\nAnda memasukkan: ' + tahunTerbit);
        document.getElementById('tahun_terbit').focus();
        return false;
    }
    
    // Set genre final
    if (selectEl.value === 'Other') {
        finalInput.value = otherInput.value;
    } else {
        finalInput.value = selectEl.value;
    }
});

// Real-time validation saat user mengetik tahun
document.getElementById('tahun_terbit').addEventListener('input', function() {
    var tahun = parseInt(this.value);
    var tahunSekarang = 2026;
    var warningEl = this.nextElementSibling;
    
    if (tahun > tahunSekarang) {
        this.style.borderColor = '#dc3545';
        warningEl.style.color = '#dc3545';
        warningEl.innerHTML = '❌ Tahun terbit tidak boleh melebihi ' + tahunSekarang + '!';
    } else if (tahun < 1000 && this.value !== '') {
        this.style.borderColor = '#dc3545';
        warningEl.style.color = '#dc3545';
        warningEl.innerHTML = '❌ Tahun terbit minimal 1000!';
    } else {
        this.style.borderColor = '#28a745';
        warningEl.style.color = '#28a745';
        warningEl.innerHTML = '✅ Tahun terbit valid';
    }
});
</script>
</body>
</html>