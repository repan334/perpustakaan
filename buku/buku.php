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
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../css/dashboard.css">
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
        <div class="card">
            <h3>Selamat Datang Di Menu Buku!!</h3>
            <h5>Berikut adalah informasi buku dan jumlah halaman buku tersebut</h5>
            
            <?php
            // Tampilkan pesan error jika ada
            if (isset($_SESSION['error_message'])) {
                echo '<div style="background:#f8d7da; color:#721c24; padding:12px 15px; border-radius:8px; margin:15px 0; border-left:4px solid #dc3545; font-size:0.95rem;">';
                echo $_SESSION['error_message'];
                echo '</div>';
                unset($_SESSION['error_message']);
            }
            
            // Tampilkan pesan success jika ada
            if (isset($_SESSION['success_message'])) {
                echo '<div style="background:#d4edda; color:#155724; padding:12px 15px; border-radius:8px; margin:15px 0; border-left:4px solid #28a745; font-size:0.95rem;">';
                echo $_SESSION['success_message'];
                echo '</div>';
                unset($_SESSION['success_message']);
            }
            ?>

        </div>
        <h3 class="pe">Tabel Buku</h3>
        <wrapper>
        <table>
        <thead>
            <tr class="head">
                <th>ISBN</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>Genre</th>
                <th>Stock</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $koneksi = mysqli_connect("localhost", "root", "", "perpus.repan");
                $data = mysqli_query($koneksi, "SELECT ISBN, JUDUL, PENULIS, PENERBIT, tahun_terbit, GENRE, stock FROM buku");

            while($tampil = mysqli_fetch_array($data)){
?>
    <tr>
        <td><?php echo $tampil['ISBN']; ?></td>
        <td><?php echo $tampil['JUDUL']; ?></td>
        <td><?php echo $tampil['PENULIS']; ?></td>
        <td><?php echo $tampil['PENERBIT']; ?></td>
        <td><?php echo !empty($tampil['tahun_terbit']) ? $tampil['tahun_terbit'] : '-'; ?></td>
        <td><?php echo $tampil['GENRE']; ?></td>
        <td><?php echo $tampil['stock']; ?></td>
        <td class="edit">
        <a href="buku_edit.php?id=<?php echo $tampil['ISBN']; ?>">Edit</a>
        <a href="buku_hapus.php?id=<?php echo $tampil['ISBN']?>">Hapus</a>
        </td>
    </tr>
<?php
    }
?>
        </tbody>
        </table>
    </wrapper>
    </main>
</div>
<footer>
        &copy; 2025 reifan putra pratama<br>
    </footer>

<script>
function searchTable() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toUpperCase();
    const table = document.querySelector('table tbody');
    const tr = table.getElementsByTagName('tr');

    for (let i = 0; i < tr.length; i++) {
        let found = false;
        const td = tr[i].getElementsByTagName('td');
        
        for (let j = 0; j < td.length - 1; j++) { // -1 untuk skip kolom aksi
            if (td[j]) {
                const txtValue = td[j].textContent || td[j].innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    found = true;
                    break;
                }
            }
        }
        tr[i].style.display = found ? '' : 'none';
    }
}

// Tambahkan event listener untuk Enter key
document.getElementById('searchInput').addEventListener('keypress', function(event) {
    if (event.key === 'Enter') {
        searchTable();
    }
});
</script>
</body>
</html>
