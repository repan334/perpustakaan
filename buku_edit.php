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
    <title>Edit Buku</title>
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
            <li><a href="buku.php" class="aktif-bku">Buku</a></li>
            <li><a href="pegawai.php">Pegawai</a></li>
            <li><a href="pengunjung.php">Pengunjung</a></li>
            <li><a href="peminjaman.php">Peminjaman</a></li>
            <li><a href="buku_tambah.php">Tambah Buku</a></li>
        </ul>
    </aside>
    <main>
        <?php 
        include "koneksi.php";
        $id = $_GET['id'];

        $query = mysqli_query($koneksi, "SELECT * FROM buku WHERE ISBN ='$id'");
        while($data  = mysqli_fetch_assoc($query)){
        ?>

        <div class="card">
            <h3>Edit Data Buku</h3>
            <h5>Perbarui informasi buku di bawah ini</h5>
        </div>

        <div class="input-box">
            <form class="adadeh" action="buku_edit_aksi.php" method="post">
                <input type="hidden" name="id" value="<?php echo $data['ISBN'] ?>">

                <label for="edit-judul">Judul</label>
                <input type="text" id="edit-judul" name="judul" value="<?php echo $data['JUDUL'] ?>" required>

                <label for="edit-penulis">Penulis</label>
                <input type="text" id="edit-penulis" name="penulis" value="<?php echo $data['PENULIS'] ?>" required>

                <label for="edit-penerbit">Penerbit</label>
                <input type="text" id="edit-penerbit" name="penerbit" value="<?php echo $data['PENERBIT'] ?>" required>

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
    if (selectEl.value === 'Other') {
        finalInput.value = otherInput.value;
    } else {
        finalInput.value = selectEl.value;
    }
});
</script>
</body>
</html>