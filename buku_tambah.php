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
    <title>Document</title>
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
            <li><a href="peminjaman.php">Peminjaman</a></li>
            <li><a href="buku_tambah.php" class="aktif-bku">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <div class="card">
            <h3>Selamat Datang Di Tambah Buku</h3>
            <h5>Silahkan Tambah Buku Baru</h5>
        </div>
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
    if (selectEl.value === 'Other') {
        finalInput.value = otherInput.value;
    } else {
        finalInput.value = selectEl.value;
    }
});
</script>
</body>
</html>