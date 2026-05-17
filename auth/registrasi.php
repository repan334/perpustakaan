<?php
session_start();
$error = '';
$success = '';
if (isset($_SESSION['reg_error'])) {
    $error = $_SESSION['reg_error'];
    unset($_SESSION['reg_error']);
}
if (isset($_SESSION['reg_success'])) {
    $success = $_SESSION['reg_success'];
    unset($_SESSION['reg_success']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - E-Library Perpus Repan</title>
    <meta name="description" content="Daftar akun baru untuk mengakses sistem perpustakaan digital Repan.">
    <link rel="stylesheet" href="../css/modern-login.css">
</head>
<body>

    <!-- Background Elements -->
    <div class="bg-gradient"></div>
    <div class="bg-pattern"></div>

    <!-- Main Container -->
    <div class="login-container">
        <div class="login-card register-card">
            
            <!-- Logo Icon -->
            <div class="logo-wrapper">
                <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    <path d="M8 7h8"/>
                    <path d="M8 11h8"/>
                    <path d="M8 15h5"/>
                </svg>
            </div>

            <!-- Header -->
            <h1 class="login-title">Buat Akun</h1>
            <p class="login-subtitle">Daftar untuk mengakses perpustakaan digital dan nikmati berbagai koleksi buku!</p>

            <!-- Error Message -->
            <?php if ($error): ?>
            <div class="alert-error">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
            <?php endif; ?>

            <!-- Success Message -->
            <?php if ($success): ?>
            <div class="alert-success">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <span><?php echo htmlspecialchars($success); ?></span>
            </div>
            <?php endif; ?>

            <!-- Divider -->
            <div class="divider">
                <span>Isi Data Anda</span>
            </div>

            <!-- Registration Form -->
            <form action="registrasi_aksi.php" method="post" class="login-form">
                
                <!-- NIS Input — digunakan sebagai Password saat login -->
                <div class="form-group">
                    <label for="nis" class="form-label">NIS <small>(digunakan sebagai password login)</small><span class="required">*</span></label>
                    <input 
                        type="text" 
                        name="nis" 
                        id="nis" 
                        class="form-input" 
                        placeholder="Masukkan NIS"
                        required
                        autocomplete="off"
                    >
                </div>

                <!-- Nama Lengkap Input -->
                <div class="form-group">
                    <label for="nama" class="form-label">Nama Lengkap<span class="required">*</span></label>
                    <input 
                        type="text" 
                        name="nama" 
                        id="nama" 
                        class="form-input" 
                        placeholder="Masukkan nama lengkap"
                        required
                        autocomplete="name"
                    >
                </div>

                <!-- Alamat Input -->
                <div class="form-group">
                    <label for="alamat" class="form-label">Alamat<span class="required">*</span></label>
                    <textarea 
                        name="alamat" 
                        id="alamat" 
                        class="form-textarea" 
                        placeholder="Masukkan alamat lengkap"
                        required
                        rows="3"
                    ></textarea>
                </div>

                <!-- Gender Selection -->
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin<span class="required">*</span></label>
                    <div class="radio-group">
                        <label class="radio-wrapper">
                            <input type="radio" name="gender" value="Laki laki" required>
                            <span class="radio-custom"></span>
                            <span class="radio-label">Laki-laki</span>
                        </label>
                        <label class="radio-wrapper">
                            <input type="radio" name="gender" value="Perempuan">
                            <span class="radio-custom"></span>
                            <span class="radio-label">Perempuan</span>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit">
                    <span>Daftar Sekarang</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="5" y1="12" x2="19" y2="12"/>
                        <polyline points="12 5 19 12 12 19"/>
                    </svg>
                </button>

            </form>

            <!-- Login Link -->
            <div class="register-section">
                <span>Sudah punya akun?</span>
                <a href="login.php" class="register-link">Masuk di sini</a>
            </div>

        </div>
    </div>

    <script>
        // Form Animation on Load
        window.addEventListener('load', function() {
            document.querySelector('.login-card').classList.add('loaded');
        });
    </script>

</body>
</html>
