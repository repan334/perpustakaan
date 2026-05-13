<?php
session_start();
$error = '';
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - E-Library Perpus Repan</title>
    <meta name="description" content="Masuk ke sistem perpustakaan digital Repan untuk meminjam dan mengelola buku.">
    <link rel="stylesheet" href="fromlogin.css">
    <link rel="stylesheet" href="login3d.css">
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

    <!-- ===== MAIN LOGIN CARD ===== -->
    <div class="scene" id="scene">
        <div class="card-3d" id="card3d">
            <div class="card-shine" id="cardShine"></div>

            <!-- Header -->
            <div class="card-header">
                <div class="logo-ring">
                    <span class="logo-icon">📚</span>
                </div>
                <h1 class="card-title">E-Library</h1>
                <p class="card-subtitle">Perpustakaan Digital</p>
            </div>

            <!-- Error Message -->
            <?php if ($error): ?>
            <div class="error-alert" id="errorAlert">
                <span class="error-icon">⚠️</span>
                <span><?php echo htmlspecialchars($error); ?></span>
                <button class="error-close" onclick="this.parentElement.style.display='none'">❌</button>
            </div>
            <?php endif; ?>

            <!-- Form -->
            <form action="formlogin_aksi.php" method="post" class="login-form" id="loginForm">

                <div class="input-group" id="ig-username">
                    <div class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>
                    <input
                        type="text"
                        name="username"
                        id="username"
                        placeholder="Username/NISN/NIP"
                        required
                        autocomplete="username"
                        class="form-input"
                    >
                    <div class="input-border-anim"></div>
                </div>

                <div class="input-group" id="ig-password">
                    <div class="input-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </div>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Password"
                        required
                        autocomplete="current-password"
                        class="form-input"
                    >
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

                <div class="form-options">
                    <label class="remember-check">
                        <input type="checkbox" name="remember" id="remember">
                        <span class="custom-checkbox"></span>
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button type="submit" class="btn-login" id="btnLogin">
                    <span class="btn-text">Masuk</span>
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
                <div class="divider"><span>Sistem Manajemen Perpustakaan</span></div>
                <p class="footer-text">© 2026 Perpus Repan · Semua hak dilindungi</p>
                <p class="footer-text">Belum punya akun? <a href="registrasi.php" style="color: var(--teal-primary);">Daftar sekarang</a></p>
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

        const rotateX = dy * -12;
        const rotateY = dx * 12;

        card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(20px)`;

        // shine position
        const shineX = (dx + 1) / 2 * 100;
        const shineY = (dy + 1) / 2 * 100;
        shine.style.background = `radial-gradient(circle at ${shineX}% ${shineY}%, rgba(69,255,218,0.12) 0%, transparent 60%)`;
    });

    scene.addEventListener('mouseleave', () => {
        card.style.transform = 'perspective(1000px) rotateX(0deg) rotateY(0deg) translateZ(0)';
        shine.style.background = 'transparent';
    });

    /* =============================================
       3. PARTICLE SYSTEM ON CURSOR MOVE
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
       4. CANVAS BACKGROUND — ANIMATED GRID + STARS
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

    // Stars
    const stars = Array.from({length: 120}, () => ({
        x: Math.random() * window.innerWidth,
        y: Math.random() * window.innerHeight,
        r: Math.random() * 1.8 + 0.3,
        a: Math.random(),
        speed: Math.random() * 0.008 + 0.002
    }));

    // Grid lines
    const GRID = 60;

    function drawCanvas(t) {
        ctx.clearRect(0, 0, W, H);

        // Subtle grid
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

        // Stars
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
    const btnLogin = document.getElementById('btnLogin');
    const loginForm = document.getElementById('loginForm');

    btnLogin.addEventListener('click', function(e) {
        // Ripple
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

    loginForm.addEventListener('submit', function() {
        btnLogin.classList.add('btn-loading');
        btnLogin.querySelector('.btn-text').textContent = 'Memproses...';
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

    /* =============================================
       8. STAGGERED ENTRANCE ANIMATIONS
    ============================================= */
    const elements = document.querySelectorAll('.card-header, .input-group, .form-options, .btn-login, .card-footer');
    elements.forEach((el, i) => {
        el.style.animationDelay = `${0.3 + i * 0.12}s`;
    });
    </script>
</body>
</html>