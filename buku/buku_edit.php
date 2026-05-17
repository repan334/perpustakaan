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
    <title>Edit Buku</title>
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
            <li><a href="buku.php" class="aktif-bku">Buku</a></li>
            <li><a href="../pegawai/pegawai.php">Pegawai</a></li>
            <li><a href="../pengunjung/pengunjung.php">Pengunjung</a></li>
            <li><a href="../peminjaman/peminjaman.php">Peminjaman</a></li>
            <li><a href="buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <?php 
        include "../config/koneksi.php";
        $id = $_GET['id'];

        $query = mysqli_query($koneksi, "SELECT * FROM buku WHERE ISBN ='$id'");
        while($data  = mysqli_fetch_assoc($query)){
        ?>

        <div class="card">
            <h3>Edit Data Buku</h3>
            <h5>Perbarui informasi buku di bawah ini</h5>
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

        <div class="input-box">
            <form class="adadeh" action="buku_edit_aksi.php" method="post">
                <input type="hidden" name="id" value="<?php echo $data['ISBN'] ?>">

                <label for="edit-judul">Judul</label>
                <input type="text" id="edit-judul" name="judul" value="<?php echo $data['JUDUL'] ?>" required>

                <label for="edit-penulis">Penulis</label>
                <input type="text" id="edit-penulis" name="penulis" value="<?php echo $data['PENULIS'] ?>" required>

                <label for="edit-penerbit">Penerbit</label>
                <input type="text" id="edit-penerbit" name="penerbit" value="<?php echo $data['PENERBIT'] ?>" required>

                <label for="edit-tahun">Tahun Terbit</label>
                <input type="number" id="edit-tahun" name="tahun_terbit" min="1000" max="2026" value="<?php echo isset($data['tahun_terbit']) ? $data['tahun_terbit'] : ''; ?>" required>
                <small style="display:block; color:#666; margin-top:5px; font-size:0.85rem;">
                    ⚠️ Tahun terbit tidak boleh melebihi tahun saat ini (2026)
                </small>

                <label for="edit-genre">Genre</label>
                <?php
                $genres = ['Financial','Dongeng','Masakan','Kisah Cinta','Horor','Psikologis','Matematika','Astronomi','Geografis','Dewasa','Kekeluargaan','Teknologi','Pendidikan','Nasionalisme','Other'];
                $currentGenre = $data['GENRE'];
                $isOther = !in_array($currentGenre, $genres) || $currentGenre === 'Other';
                $otherValue = ($isOther && $currentGenre !== 'Other') ? $currentGenre : '';
                ?>
                <select id="edit-genre" name="genre_select" required onchange="toggleOtherGenre(this)">
                    <option value="" disabled>-- Pilih Genre --</option>
                    <?php
                    foreach ($genres as $g) {
                        if ($isOther && $g === 'Other') {
                            echo "<option value=\"$g\" selected>$g</option>";
                        } elseif (!$isOther && $currentGenre == $g) {
                            echo "<option value=\"$g\" selected>$g</option>";
                        } else {
                            echo "<option value=\"$g\">$g</option>";
                        }
                    }
                    ?>
                </select>

                <div id="other-genre-container" style="display:<?php echo $isOther ? 'block' : 'none'; ?>;">
                    <label>Tulis Genre Lainnya</label>
                    <input type="text" id="genre-other-input" name="genre_other" placeholder="Masukkan genre..." value="<?php echo htmlspecialchars($otherValue); ?>" <?php echo $isOther ? 'required' : 'disabled'; ?>>
                </div>

                <input type="hidden" id="genre-final" name="genre" value="">

                <label for="edit-stock">Stock</label>
                <input type="text" id="edit-stock" name="stock" value="<?php echo $data['stock'] ?>" required>

                <button class="btun" type="submit">Simpan Perubahan</button>
            </form>
            <a class="back-link" href="buku.php">← Kembali ke Semua Data</a>
        </div>

        <?php } ?>
    </main>
</div>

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
    var selectEl = document.getElementById('edit-genre');
    var otherInput = document.getElementById('genre-other-input');
    var finalInput = document.getElementById('genre-final');
    
    // Validasi tahun terbit
    var tahunTerbit = document.getElementById('edit-tahun').value;
    var tahunSekarang = 2026;
    
    if (parseInt(tahunTerbit) > tahunSekarang) {
        e.preventDefault();
        alert('❌ Tahun terbit tidak boleh melebihi tahun saat ini (' + tahunSekarang + ')!\n\nAnda memasukkan: ' + tahunTerbit);
        document.getElementById('edit-tahun').focus();
        return false;
    }
    
    if (parseInt(tahunTerbit) < 1000) {
        e.preventDefault();
        alert('❌ Tahun terbit tidak valid! Minimal tahun 1000.\n\nAnda memasukkan: ' + tahunTerbit);
        document.getElementById('edit-tahun').focus();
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
document.getElementById('edit-tahun').addEventListener('input', function() {
    var tahun = parseInt(this.value);
    var tahunSekarang = 2026;
    var warningEl = this.nextElementSibling;
    
    if (tahun > tahunSekarang) {
        this.style.borderColor = '#dc3545';
        warningEl.style.color = '#dc3545';
        warningEl.innerHTML = '!!Tahun terbit tidak boleh melebihi ' + tahunSekarang + '!';
    } else if (tahun < 1000 && this.value !== '') {
        this.style.borderColor = '#dc3545';
        warningEl.style.color = '#dc3545';
        warningEl.innerHTML = '!!Tahun terbit minimal 1000!';
    } else {
        this.style.borderColor = '#28a745';
        warningEl.style.color = '#28a745';
        warningEl.innerHTML = 'Tahun terbit valid';
    }
});
</script>
</body>
</html>