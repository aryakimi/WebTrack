<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — WebTrack</title>

<!-- Terapkan tema tersimpan SEBELUM CSS dimuat (biar nggak kedip saat reload) -->
<script>
    (function () {
        try {
            var saved = localStorage.getItem('theme');
            document.documentElement.setAttribute('data-theme', saved === 'light' ? 'light' : 'dark');
        } catch (e) {
            document.documentElement.setAttribute('data-theme', 'dark');
        }
    })();
</script>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<!-- AOS CSS -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/lucide@latest"></script>
<style>
    /* ===== TEMA GELAP (default, tampilan asli) ===== */
    :root,
    [data-theme="dark"] {
        color-scheme: dark;

        --main-bg: #0a0a0a;
        --card-bg: rgba(26, 26, 26, 0.6);
        --text-main: #f8fafc;
        --text-muted: #8b8b8b;
        --accent-orange: #ff6b00;
        --accent-rgb: 255, 107, 0;
        --accent-hover: #e65c00;
        --on-accent: #000;
        --border-color: rgba(255, 255, 255, 0.08);

        --body-glow: rgba(255, 107, 0, 0.15);
        --input-bg: rgba(0, 0, 0, 0.3);
        --input-bg-focus: rgba(0, 0, 0, 0.5);
        --input-autofill: #121212;
        --placeholder: #555;
        --surface-ring: rgba(255, 255, 255, 0.05);
        --surface-btn: rgba(255, 255, 255, 0.05);

        --shadow-card: 0 20px 40px rgba(0, 0, 0, 0.5);
        --glow-bar: 0 0 15px var(--accent-orange);

        --error-bg: rgba(30, 10, 10, 0.95);
        --error-border: #7f1d1d;
        --error-accent: #ef4444;
        --error-text: #f8fafc;
        --shadow-error: 0 10px 30px rgba(0, 0, 0, 0.5);
    }

    /* ===== TEMA TERANG ===== */
    [data-theme="light"] {
        color-scheme: light;

        --main-bg: #faf7f5;
        --card-bg: rgba(255, 255, 255, 0.92);
        --text-main: #1c1917;
        --text-muted: #78716c;
        --accent-orange: #ea580c;
        --accent-rgb: 234, 88, 12;
        --accent-hover: #c2410c;
        --on-accent: #fff;
        --border-color: rgba(28, 25, 23, 0.10);

        --body-glow: rgba(234, 88, 12, 0.10);
        --input-bg: #ffffff;
        --input-bg-focus: #fffaf6;
        --input-autofill: #ffffff;
        --placeholder: #a8a29e;
        --surface-ring: rgba(28, 25, 23, 0.04);
        --surface-btn: rgba(28, 25, 23, 0.05);

        --shadow-card: 0 1px 3px rgba(28, 25, 23, 0.08), 0 20px 40px rgba(28, 25, 23, 0.08);
        --glow-bar: none;

        --error-bg: #fef2f2;
        --error-border: #fecaca;
        --error-accent: #dc2626;
        --error-text: #7f1d1d;
        --shadow-error: 0 4px 14px rgba(28, 25, 23, 0.08);
    }

    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'DM Sans', sans-serif; }

    body {
        background-color: var(--main-bg);
        background-image:
            radial-gradient(circle at 50% 0%, var(--body-glow) 0%, transparent 60%),
            radial-gradient(var(--border-color) 1px, transparent 1px);
        background-size: 100% 100%, 30px 30px;
        background-attachment: fixed;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        color: var(--text-main);
        transition: background-color 0.3s, color 0.3s;
    }

    /* TOMBOL GANTI TEMA */
    .theme-toggle {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 10;
        width: 40px;
        height: 40px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        border: 1px solid var(--border-color);
        background: var(--surface-btn);
        color: var(--text-muted);
        cursor: pointer;
        transition: 0.3s;
    }
    .theme-toggle:hover {
        color: var(--accent-orange);
        background: rgba(var(--accent-rgb), 0.1);
        box-shadow: 0 0 15px rgba(var(--accent-rgb), 0.15);
    }
    .theme-toggle svg { width: 18px; height: 18px; }
    [data-theme="dark"] .theme-toggle .icon-moon { display: none; }
    [data-theme="light"] .theme-toggle .icon-sun { display: none; }

    .login-wrapper {
        width: 100%;
        max-width: 420px;
        padding: 20px;
        position: relative;
        z-index: 2;
    }

    .login-card {
        background: var(--card-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        padding: 45px 40px;
        border-radius: 20px;
        box-shadow: var(--shadow-card), 0 0 0 1px var(--surface-ring);
        border: 1px solid var(--border-color);
        position: relative;
    }

    .login-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: var(--accent-orange);
        border-radius: 20px 20px 0 0;
        box-shadow: var(--glow-bar);
    }

    .logo-area {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 35px;
    }

    .logo-icon {
        width: 55px;
        height: 55px;
        background: var(--accent-orange);
        color: var(--on-accent);
        display: grid;
        place-items: center;
        border-radius: 14px;
        margin-bottom: 15px;
        box-shadow: 0 0 20px rgba(var(--accent-rgb), 0.3);
    }

    .logo-icon svg { width: 28px; height: 28px; }

    .logo-text {
        font-family: 'Manrope', sans-serif;
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -1px;
    }

    .logo-text span { color: var(--accent-orange); }

    .login-subtitle {
        text-align: center;
        color: var(--text-muted);
        font-size: 13px;
        margin-top: 5px;
    }

    .toast-error {
        background: var(--error-bg);
        border: 1px solid var(--error-border);
        border-left: 4px solid var(--error-accent);
        color: var(--error-text);
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 13px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 10px;
        animation: slideDown 0.3s ease;
        box-shadow: var(--shadow-error);
    }
    .toast-error svg { color: var(--error-accent); flex-shrink: 0; }
    @keyframes slideDown {
        from { transform: translateY(-20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .form-group { margin-bottom: 22px; }
    .form-group label { display: block; font-size: 12px; font-weight: 700; color: var(--text-main); margin-bottom: 8px; }

    .input-wrapper { position: relative; }

    .input-wrapper svg {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        width: 18px;
        height: 18px;
        color: var(--text-muted);
        transition: 0.3s;
        z-index: 10;
    }

    .form-control {
        width: 100%;
        padding: 15px 15px 15px 45px;
        border: 1px solid var(--border-color);
        border-radius: 12px;
        font-size: 14px;
        color: var(--text-main);
        background: var(--input-bg);
        transition: all 0.3s ease;
        outline: none;
    }

    .form-control:-webkit-autofill,
    .form-control:-webkit-autofill:hover,
    .form-control:-webkit-autofill:focus,
    .form-control:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 30px var(--input-autofill) inset !important;
        -webkit-text-fill-color: var(--text-main) !important;
    }

    .form-control::placeholder { color: var(--placeholder); }

    .form-control:focus {
        border-color: var(--accent-orange);
        background: var(--input-bg-focus);
        box-shadow: 0 0 15px rgba(var(--accent-rgb), 0.15);
    }

    .form-control:focus + svg { color: var(--accent-orange); }

    .btn-login {
        width: 100%;
        padding: 15px;
        background: var(--accent-orange);
        color: var(--on-accent);
        border: none;
        border-radius: 12px;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        transition: 0.3s;
        margin-top: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-login:hover {
        background: var(--accent-hover);
        transform: translateY(-1px);
        box-shadow: 0 8px 20px rgba(var(--accent-rgb), 0.3);
    }

    .footer-text {
        text-align: center;
        font-size: 11px;
        color: var(--text-muted);
        margin-top: 35px;
    }
</style>
</head>
<body>

<!-- TOMBOL GANTI TEMA -->
<button type="button" class="theme-toggle" id="themeToggle" title="Ganti tema" aria-label="Ganti tema">
    <!-- Ikon matahari (tampil di dark mode) -->
    <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="4"/>
        <path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/>
    </svg>
    <!-- Ikon bulan (tampil di light mode) -->
    <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/>
    </svg>
</button>

<div class="login-wrapper">
    <!-- Tambahkan data-aos di sini -->
    <div class="login-card" data-aos="zoom-in" data-aos-duration="800">

        <div class="logo-area">
            <div class="logo-icon">
                <i data-lucide="activity"></i>
            </div>
            <div class="logo-text">WebTrack<span>.</span></div>
            <div class="login-subtitle">Masuk ke Workspace Manajemen Proyek</div>
        </div>

        @if ($errors->any())
            <div class="toast-error">
                <i data-lucide="alert-circle" width="20"></i>
                <span>{{ $errors->first('login_error') ?? $errors->first() }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrapper">
                    <input type="email" name="email" class="form-control" required autofocus placeholder="Masukkan email Anda" value="{{ old('email') }}">
                    <i data-lucide="mail"></i>
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrapper">
                    <input type="password" name="password" class="form-control" required placeholder="Masukkan password Anda">
                    <i data-lucide="lock"></i>
                </div>
            </div>

            <button type="submit" class="btn-login">
                Masuk ke Sistem <i data-lucide="arrow-right" width="18"></i>
            </button>
        </form>

        <div style="text-align:center; margin-top:16px;">
            <button type="button" onclick="document.getElementById('forgotInfo').style.display = document.getElementById('forgotInfo').style.display === 'none' ? 'block' : 'none'" style="background:none; border:none; color:var(--text-muted); font-size:12px; cursor:pointer; text-decoration:underline;">
                Lupa password?
            </button>
            <div id="forgotInfo" style="display:none; margin-top:10px; padding:12px; border-radius:10px; border:1px solid var(--border-color); background:var(--input-bg); font-size:11px; color:var(--text-muted); line-height:1.5;">
                Untuk keamanan workspace, reset password akun <b>Member</b> dan <b>Client</b> dilakukan oleh <b>Administrator</b> melalui menu <i>Anggota Tim</i> atau <i>Daftar Client</i>.
            </div>
        </div>

        <div class="footer-text">
            &copy; 2026 WebTrack System. All rights reserved.
        </div>
    </div>
</div>

<script>
    lucide.createIcons();

    // Ganti Tema (Dark / Light)
    document.getElementById('themeToggle').addEventListener('click', function () {
        var html = document.documentElement;
        var next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        try { localStorage.setItem('theme', next); } catch (e) {}
    });
</script>
<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
      duration: 800,
      once: true,
  });
</script>
</body>
</html>