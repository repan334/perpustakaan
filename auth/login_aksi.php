<?php
// ============================================================
// formlogin_aksi.php — Proses login user
// ============================================================
// Alur:
// 1. ob_start() untuk mencegah error "headers already sent"
// 2. session_start() untuk bisa menyimpan data ke $_SESSION
// 3. Ambil username & password dari form POST
// 4. Query ke tabel user untuk mencocokkan
// 5. Jika cocok, simpan data user ke session lalu redirect sesuai Level
// 6. Jika tidak cocok, set pesan error dan redirect ke halaman login
// ============================================================
ob_start();
session_start();
include '../config/koneksi.php';

// Ambil input dari form login dan escape untuk mencegah SQL injection sederhana
$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$password = mysqli_real_escape_string($koneksi, $_POST['password']);

// Query ke tabel user — cocokkan username dan password
$sql = "SELECT * FROM user WHERE Username = '$username' AND Password = '$password'";
$result = mysqli_query($koneksi, $sql);

if ($result && mysqli_num_rows($result) == 1) {
    // Login berhasil — ambil data user
    $user = mysqli_fetch_assoc($result);

    // Simpan data penting ke session
    $_SESSION['Login']      = true;
    $_SESSION['ID_user']    = $user['ID_User'];    // ID unik user dari tabel user
    $_SESSION['Nama']       = $user['Nama'];       // Nama lengkap user
    $_SESSION['Level']      = $user['Level'];      // Level akses: Admin, Pegawai, Peminjam
    $_SESSION['ID_Anggota'] = $user['ID_Anggota']; // ID dari tabel pengunjung (bisa NULL untuk Admin/Pegawai)

    // Redirect berdasarkan level akses
    if ($user['Level'] == 'Admin') {
        // Admin → dashboard utama dengan akses penuh
        header("Location: ../admin/dashboard.php");
    } elseif ($user['Level'] == 'Pegawai') {
        // Pegawai → dashboard petugas dengan akses terbatas
        header("Location: ../petugas/dashboard.php");
    } else {
        // Peminjam → dashboard peminjam untuk melihat peminjaman sendiri
        header("Location: ../peminjam/dashboard.php");
    }
    exit; // WAJIB exit setelah header() agar kode di bawahnya tidak dieksekusi
} else {
    // ============================================================
    // FALLBACK: Cek login di tabel pegawai
    // ============================================================
    // Alur:
    // 1. Jika login via tabel user GAGAL, kita coba cocokkan
    //    ke tabel pegawai dengan aturan:
    //    - Username yang diinput = ID_Pegawai (4 digit, mulai dari 4030)
    //    - Password yang diinput = NIP (nomor induk pegawai)
    // 2. Jika cocok → set session sebagai Pegawai → redirect ke dashboard petugas
    // 3. Jika tetap tidak cocok → tampilkan error
    // ============================================================
    $sql_pegawai = "SELECT * FROM pegawai WHERE ID_Pegawai = '$username' AND NIP = '$password'";
    $result_pegawai = mysqli_query($koneksi, $sql_pegawai);

    if ($result_pegawai && mysqli_num_rows($result_pegawai) == 1) {
        // Login pegawai berhasil — ambil data pegawai
        $pegawai = mysqli_fetch_assoc($result_pegawai);

        // Simpan data ke session — format sama seperti login user biasa
        $_SESSION['Login']      = true;
        $_SESSION['ID_user']    = $pegawai['ID_Pegawai'];  // ID_Pegawai sebagai ID user
        $_SESSION['Nama']       = $pegawai['Nama'];        // Nama lengkap pegawai
        $_SESSION['Level']      = 'Pegawai';               // Level akses: Pegawai
        $_SESSION['ID_Anggota'] = null;                    // Pegawai tidak punya ID_Anggota
        $_SESSION['ID_Pegawai'] = $pegawai['ID_Pegawai'];  // Simpan ID_Pegawai untuk referensi

        // Redirect ke dashboard petugas
        header("Location: ../petugas/dashboard.php");
        exit;
    } else {
        // ============================================================
        // FALLBACK 3: Cek login di tabel pengunjung
        // ============================================================
        // Alur:
        // 1. Username yang diinput = ID_Anggota (ID_Pengunjung)
        // 2. Password yang diinput = NIS
        // 3. Jika cocok → set session sebagai Peminjam → redirect ke dashboard peminjam
        // 4. Auto-sync: buat record di tabel user agar login berikutnya lebih cepat
        // ============================================================
        $sql_pengunjung = "SELECT * FROM pengunjung WHERE ID_Anggota = '$username' AND NIS = '$password'";
        $result_pengunjung = mysqli_query($koneksi, $sql_pengunjung);

        if ($result_pengunjung && mysqli_num_rows($result_pengunjung) == 1) {
            // Login pengunjung berhasil
            $pengunjung = mysqli_fetch_assoc($result_pengunjung);

            // Auto-sync: buat record di tabel user jika belum ada
            $cek_user = mysqli_query($koneksi, "SELECT * FROM user WHERE Username = '$username'");
            if (mysqli_num_rows($cek_user) == 0) {
                mysqli_query($koneksi, "INSERT INTO user (Nama, Username, Password, Level) VALUES ('" . mysqli_real_escape_string($koneksi, $pengunjung['Nama']) . "', '$username', '$password', 'Peminjam')");
            }

            // Simpan data ke session
            $_SESSION['Login']      = true;
            $_SESSION['ID_user']    = $pengunjung['ID_Anggota'];
            $_SESSION['Nama']       = $pengunjung['Nama'];
            $_SESSION['Level']      = 'Peminjam';
            $_SESSION['ID_Anggota'] = $pengunjung['ID_Anggota'];

            // Redirect ke dashboard peminjam
            header("Location: ../peminjam/dashboard.php");
            exit;
        } else {
            // Login gagal di SEMUA tabel — set pesan error
            $_SESSION['error'] = "Username atau Password salah!";
            header("Location: login.php");
            exit;
        }
    }
}
ob_end_flush();
?>