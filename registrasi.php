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
    <link rel="stylesheet" href="fromlogin.css">
    <link rel="stylesheet" href="login3d.css">
    <link rel="stylesheet" href="registrasi.css">
</head>
<body>

    <!-- ===== 3D CANVAS BACKGROUND ===== -->
    <canvas id="bg-canvas"></canvas>

    <!-- ===== CURSOR GLOW ===== -->
    <div class="cursor-glow" id="cursorGlow"></div>
    <div class="cursor-trail" id="cursorTrail"></div>

    <!-- ===== FLOATING DECORATIONS ===== -->
    <div class="floating-orbs">
        <div class="orb orb-1"></div>
        <div class="orb orb-2"></div>
        <div class="orb orb-3"></div>
    </div>

    <!-- ===== BOOK ICONS FLOATING ===== -->
    <div class="book-decoration book-1">📖</div>
    <div class="book-decoration book-2">📚</div>
    <div class="book-decoration book-3">📖</div>
    <div class="book-decoration book-4">📚</div>
    <div class="book-decoration book-5">📖</div>

    <!-- ===== GRID OVERLAY ===== -->
    <div class="grid-overlay"></div>

    <!-- ===== MAIN REGISTRATION CARD ===== -->
    <div class="scene" id="scene">
        <div class="card-3d" id="card3d">
            <div class="card-shine" id="cardShine"></div>

            <!-- Header -->
            <div class="card-header">
                <div class="logo-ring">
                    <span class="logo-icon">📝</span>
                </div>
                <h1 class="card-title">Registrasi</h1>
                <p class="card-subtitle">Buat Akun Baru E-Library</p>
            </div>

            <!-- Error Message -->
            <?php if ($error): ?>
            <div class="error-alert" id="errorAlert">
                <span class="error-icon">⚠️</span>
                <span><?php echo htmlspecialchars($error); ?></span>
                <button class="error-close" onclick="this.parentElement.style.display='none'">❌</button>
            </div>
            <?php endif; ?>

            <!-- Success Message -->
            <?php if ($success): ?>
            <div class="success-alert">
                <span>✅</span>
                <span><?php echo htmlspecialchars($success); ?></span>
            </div>
            <?php endif; ?>

            <!-- Form -->
            <form action="registrasi_aksi.php" method="post" class="login-form" id="regForm">

                <!-- Username -->
                <div class="input-group" style="animation-delay: 0.4s;">
                    <div class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>
                    <input type="text" name="username" id="username" placeholder="Username" required autocomplete="username" class="form-input">
                    <div class="input-border-anim"></div>
                </div>

                <!-- Password -->
                <div class="input-group" style="animation-delay: 0.5s;">
                    <div class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </div>
                    <input type="password" name="password" id="password" placeholder="Password (maks 9 karakter)" required maxlength="9" autocomplete="new-password" class="form-input">
                    <button type="button" class="eye-toggle" id="eyeToggle" aria-label="Tampilkan password">
                        <svg id="eyeOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg id="eyeClosed" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:none">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                    <div class="input-border-anim"></div>
                </div>

                <!-- Nama -->
                <div class="input-group" style="animation-delay: 0.6s;">
                    <div class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 11c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4z"/>
                            <path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"/>
                        </svg>
                    </div>
                    <input type="text" name="nama" id="nama" placeholder="Nama Lengkap" required autocomplete="name" class="form-input">
                    <div class="input-border-anim"></div>
                </div>

                <!-- Alamat -->
                <div class="field-wrapper" style="animation-delay: 0.7s;">
                    <label class="field-label">Alamat</label>
                    <textarea name="alamat" id="alamat" placeholder="Masukkan alamat lengkap..." required class="form-textarea"></textarea>
                </div>

                <!-- Gender -->
                <div class="field-wrapper" style="animation-delay: 0.8s;">
                    <label class="field-label">Gender</label>
                    <div class="gender-group">
                        <label class="gender-option">
                            <input type="radio" name="gender" value="Laki laki" required>
                            <span class="gender-radio-dot"></span>
                            <span class="gender-label-text">Laki-laki</span>
                        </label>
                        <label class="gender-option">
                            <input type="radio" name="gender" value="Perempuan">
                            <span class="gender-radio-dot"></span>
                            <span class="gender-label-text">Perempuan</span>
                        </label>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-login" id="btnRegister" style="animation-delay: 0.9s;">
                    <span class="btn-text">Daftar Sekarang</span>
                    <span class="btn-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </span>
                    <div class="btn-ripple" id="btnRipple"></div>
                </button>

            </form>

            <!-- Footer -->
            <div class="card-footer">
                <p class="login-link">Sudah punya akun? <a href="index.php">Masuk di sini</a></p>
                <div class="divider"><span>Sistem Manajemen Perpustakaan</span></div>
                <p class="footer-text">© 2026 Perpus Repan · Semua hak dilindungi</p>
            </div>

            <!-- Corner decorations -->
            <div class="corner-deco top-left"></div>
            <div class="corner-deco top-right"></div>
            <div class="corner-deco bottom-left"></div>
            <div class="corner-deco bottom-right"></div>
        </div>
    </div>

    <!-- ===== PARTICLE CONTAINER ===== -->
    <div class="particles-container" id="particlesContainer"></div>

    <script>
    /* =============================================
       1. CURSOR GLOW + TRAIL
    ============================================= */
    const cursorGlow = document.getElementById('cursorGlow');
    const cursorTrail = document.getElementById('cursorTrail');
    let mouseX = window.innerWidth / 2, mouseY = window.innerHeight / 2;
    let trailX = mouseX, trailY = mouseY;

    document.addEventListener('mousemove', (e) => {
        mouseX = e.clientX;
        mouseY = e.clientY;
        cursorGlow.style.left = mouseX + 'px';
        cursorGlow.style.top = mouseY + 'px';
    });

    function animateTrail() {
        trailX += (mouseX - trailX) * 0.12;
        trailY += (mouseY - trailY) * 0.12;
        cursorTrail.style.left = trailX + 'px';
        cursorTrail.style.top = trailY + 'px';
        requestAnimationFrame(animateTrail);
    }
    animateTrail();

    /* =============================================
       2. 3D CARD TILT EFFECT
    ============================================= */
    const scene = document.getElementById('scene');
    const card = document.getElementById('card3d');
    const shine = document.getElementById('cardShine');

    document.addEventListener('mousemove', (e) => {
        const rect = scene.getBoundingClientRect();
        const cx = rect.left + rect.width / 2;
        const cy = rect.top + rect.height / 2;
        const dx = (e.clientX - cx) / (window.innerWidth / 2);
        const dy = (e.clientY - cy) / (window.innerHeight / 2);

        const rotateX = dy * -8;
        const rotateY = dx * 8;

        card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(15px)`;

        const shineX = (dx + 1) / 2 * 100;
        const shineY = (dy + 1) / 2 * 100;
        shine.style.background = `radial-gradient(circle at ${shineX}% ${shineY}%, rgba(69,255,218,0.12) 0%, transparent 60%)`;
    });

    scene.addEventListener('mouseleave', () => {
        card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0)';
        shine.style.background = 'transparent';
    });

    /* =============================================
       3. PARTICLE SYSTEM
    ============================================= */
    const container = document.getElementById('particlesContainer');
    let lastParticleTime = 0;

    function spawnParticle(x, y) {
        const p = document.createElement('div');
        p.className = 'cursor-particle';
        const size = Math.random() * 8 + 4;
        const angle = Math.random() * Math.PI * 2;
        const distance = Math.random() * 80 + 30;
        const duration = Math.random() * 800 + 500;
        const colors = ['#45ffda', '#00c8ff', '#10a875', '#11998E', '#a8edea'];
        p.style.cssText = `
            left:${x}px; top:${y}px;
            width:${size}px; height:${size}px;
            background:${colors[Math.floor(Math.random() * colors.length)]};
            --tx:${Math.cos(angle) * distance}px;
            --ty:${Math.sin(angle) * distance}px;
            animation-duration:${duration}ms;
        `;
        container.appendChild(p);
        setTimeout(() => p.remove(), duration);
    }

    document.addEventListener('mousemove', (e) => {
        const now = Date.now();
        if (now - lastParticleTime > 40) {
            spawnParticle(e.clientX, e.clientY);
            lastParticleTime = now;
        }
    });

    /* =============================================
       4. CANVAS BACKGROUND
    ============================================= */
    const canvas = document.getElementById('bg-canvas');
    const ctx = canvas.getContext('2d');
    let W, H;

    function resizeCanvas() {
        W = canvas.width = window.innerWidth;
        H = canvas.height = window.innerHeight;
    }
    resizeCanvas();
    window.addEventListener('resize', resizeCanvas);

    const stars = Array.from({length: 120}, () => ({
        x: Math.random() * window.innerWidth,
        y: Math.random() * window.innerHeight,
        r: Math.random() * 1.8 + 0.3,
        a: Math.random(),
        speed: Math.random() * 0.008 + 0.002
    }));

    const GRID = 60;

    function drawCanvas(t) {
        ctx.clearRect(0, 0, W, H);
        ctx.strokeStyle = 'rgba(69,255,218,0.04)';
        ctx.lineWidth = 1;
        const offsetX = (mouseX * 0.02) % GRID;
        const offsetY = (mouseY * 0.02) % GRID;
        for (let x = -GRID + offsetX; x < W + GRID; x += GRID) {
            ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, H); ctx.stroke();
        }
        for (let y = -GRID + offsetY; y < H + GRID; y += GRID) {
            ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(W, y); ctx.stroke();
        }
        stars.forEach(s => {
            s.a += s.speed;
            const alpha = (Math.sin(s.a) + 1) / 2 * 0.7 + 0.1;
            ctx.beginPath();
            ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
            ctx.fillStyle = `rgba(69,255,218,${alpha})`;
            ctx.fill();
        });
        requestAnimationFrame(drawCanvas);
    }
    requestAnimationFrame(drawCanvas);

    /* =============================================
       5. PASSWORD TOGGLE
    ============================================= */
    const eyeToggle = document.getElementById('eyeToggle');
    const pwdInput = document.getElementById('password');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    eyeToggle.addEventListener('click', () => {
        if (pwdInput.type === 'password') {
            pwdInput.type = 'text';
            eyeOpen.style.display = 'none';
            eyeClosed.style.display = 'block';
        } else {
            pwdInput.type = 'password';
            eyeOpen.style.display = 'block';
            eyeClosed.style.display = 'none';
        }
    });

    /* =============================================
       6. BUTTON RIPPLE + LOADING
    ============================================= */
    const btnRegister = document.getElementById('btnRegister');
    const regForm = document.getElementById('regForm');

    btnRegister.addEventListener('click', function(e) {
        const ripple = document.getElementById('btnRipple');
        const rect = this.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.remove('ripple-active');
        void ripple.offsetWidth;
        ripple.classList.add('ripple-active');
    });

    regForm.addEventListener('submit', function() {
        btnRegister.classList.add('btn-loading');
        btnRegister.querySelector('.btn-text').textContent = 'Memproses...';
    });

    /* =============================================
       7. INPUT FOCUS ANIMATIONS
    ============================================= */
    document.querySelectorAll('.form-input').forEach(input => {
        input.addEventListener('focus', () => {
            input.closest('.input-group').classList.add('focused');
        });
        input.addEventListener('blur', () => {
            if (!input.value) {
                input.closest('.input-group').classList.remove('focused');
            }
        });
    });
    </script>
</body>
</html>
