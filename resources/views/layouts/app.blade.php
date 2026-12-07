<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WebTrack — Workspace</title>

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

    <!-- Fonts & Library Eksternal -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- CSS Utama -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- CSS Halaman Spesifik -->
    @stack('styles')
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <!-- LOGO -->
        <div class="logo">
            <div class="logo-symbol">
                <i data-lucide="activity"></i>
            </div>

            <h2>WebTrack<span>.</span></h2>

            <button class="toggle-btn" onclick="toggleSidebar()">
                <i data-lucide="menu" id="toggleIcon"></i>
            </button>
        </div>

        <div class="section-label">MENU UTAMA</div>

        <!-- NAVIGASI -->
        <nav class="nav-list">

            <!-- MENU ADMIN -->
            @if(Auth::guard('admin')->check())

                <a href="{{ route('admin.dashboard') }}"
                   class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   title="Dashboard Admin">
                    <i data-lucide="grid-2x2"></i>
                    <span>Dashboard Admin</span>
                </a>

                <a href="{{ route('admin.projects') }}"
                   class="nav-item {{ request()->routeIs('admin.projects') ? 'active' : '' }}"
                   title="Daftar Proyek">
                    <i data-lucide="folder"></i>
                    <span>Daftar Proyek</span>
                </a>

                <a href="{{ route('admin.clients') }}"
                   class="nav-item {{ request()->routeIs('admin.clients') ? 'active' : '' }}"
                   title="Daftar Client">
                    <i data-lucide="briefcase"></i>
                    <span>Daftar Client</span>
                </a>

                <a href="{{ route('admin.tasks') }}"
                   class="nav-item {{ request()->routeIs('admin.tasks') ? 'active' : '' }}"
                   title="Pembagian Tugas">
                    <i data-lucide="list-checks"></i>
                    <span>Pembagian Tugas</span>
                </a>

                <a href="{{ route('admin.all-tasks') }}"
                   class="nav-item {{ request()->routeIs('admin.all-tasks') ? 'active' : '' }}"
                   title="Daftar Tugas">
                    <i data-lucide="clipboard-list"></i>
                    <span>Daftar Tugas</span>
                </a>

                <a href="{{ route('admin.team') }}"
                   class="nav-item {{ request()->routeIs('admin.team') ? 'active' : '' }}"
                   title="Anggota Tim">
                    <i data-lucide="users"></i>
                    <span>Anggota Tim</span>
                </a>

                <a href="{{ route('admin.reports') }}"
                   class="nav-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}"
                   title="Laporan">
                    <i data-lucide="bar-chart-3"></i>
                    <span>Laporan</span>
                </a>

                <a href="{{ route('admin.transactions') }}"
                   class="nav-item {{ request()->routeIs('admin.transactions') ? 'active' : '' }}"
                   title="Transaksi">
                    <i data-lucide="receipt"></i>
                    <span>Transaksi</span>
                </a>

            <!-- MENU MEMBER -->
            @elseif(Auth::guard('member')->check())

                <a href="{{ route('member.dashboard') }}"
                   class="nav-item {{ request()->routeIs('member.dashboard') ? 'active' : '' }}"
                   title="Tugas Saya">
                    <i data-lucide="check-square"></i>
                    <span>Tugas Saya</span>
                </a>

                <a href="{{ route('member.projects') }}"
                   class="nav-item {{ request()->routeIs('member.projects') ? 'active' : '' }}"
                   title="Proyek Saya">
                    <i data-lucide="folder"></i>
                    <span>Proyek Saya</span>
                </a>

                <a href="{{ route('member.team') }}"
                   class="nav-item {{ request()->routeIs('member.team') ? 'active' : '' }}"
                   title="Rekan Tim">
                    <i data-lucide="users"></i>
                    <span>Rekan Tim</span>
                </a>

                <a href="{{ route('member.calendar') }}"
                   class="nav-item {{ request()->routeIs('member.calendar') ? 'active' : '' }}"
                   title="Kalender">
                    <i data-lucide="calendar"></i>
                    <span>Kalender</span>
                </a>

                <a href="{{ route('member.performance') }}"
                   class="nav-item {{ request()->routeIs('member.performance') ? 'active' : '' }}"
                   title="Kinerja Saya">
                    <i data-lucide="award"></i>
                    <span>Kinerja Saya</span>
                </a>

            <!-- MENU CLIENT -->
            @elseif(Auth::guard('client')->check())

                <a href="{{ route('client.dashboard') }}"
                   class="nav-item {{ request()->routeIs('client.dashboard') || request()->routeIs('client.project.detail') ? 'active' : '' }}"
                   title="Proyek Saya">
                    <i data-lucide="folder"></i>
                    <span>Proyek Saya</span>
                </a>

                <a href="{{ route('client.invoices') }}"
                   class="nav-item {{ request()->routeIs('client.invoices') ? 'active' : '' }}"
                   title="Tagihan Saya">
                    <i data-lucide="receipt"></i>
                    <span>Tagihan Saya</span>
                </a>

                <a href="{{ route('client.help') }}"
                   class="nav-item {{ request()->routeIs('client.help') ? 'active' : '' }}"
                   title="Bantuan">
                    <i data-lucide="help-circle"></i>
                    <span>Bantuan</span>
                </a>

            @endif

        </nav>

        <!-- SIDEBAR BOTTOM -->
        <div class="sidebar-bottom">

            <!-- PROFILE DROPDOWN -->
            <div class="profile-dropdown" id="profileMenu">

                @if(Auth::guard('admin')->check() || Auth::guard('member')->check() || Auth::guard('client')->check())
                    <a href="{{ Auth::guard('admin')->check() ? route('admin.profile') : (Auth::guard('member')->check() ? route('member.profile') : route('client.profile')) }}"
                       class="dropdown-item">
                        <i data-lucide="user-cog"></i>
                        Pengaturan Profil
                    </a>

                    <div style="height:1px; background:var(--line); margin:4px 8px;"></div>
                @endif

                <form method="POST" action="{{ Auth::guard('client')->check() ? route('client.logout') : route('logout') }}">
                    @csrf

                    <button type="submit" class="dropdown-item danger">
                        <i data-lucide="log-out"></i>
                        Logout
                    </button>
                </form>

            </div>

            <!-- USER PROFILE -->
            <div class="user-profile"
                 onclick="toggleProfileMenu()"
                 title="Menu Profil">

                <div class="avatar">

                    @if(Auth::guard('admin')->check() && Auth::guard('admin')->user()->foto)

                        <img src="{{ asset('storage/' . Auth::guard('admin')->user()->foto) }}"
                             alt="Profile">

                    @elseif(Auth::guard('member')->check() && Auth::guard('member')->user()->foto)

                        <img src="{{ asset('storage/' . Auth::guard('member')->user()->foto) }}"
                             alt="Profile">

                    @elseif(Auth::guard('client')->check() && Auth::guard('client')->user()->foto)

                        <img src="{{ asset('storage/' . Auth::guard('client')->user()->foto) }}"
                             alt="Profile">

                    @else

                        {{ strtoupper(substr(
                            Auth::guard('admin')->user()->nama
                            ?? Auth::guard('member')->user()->nama_member
                            ?? Auth::guard('client')->user()->nama_client
                            ?? 'U',
                            0,
                            2
                        )) }}

                    @endif

                    <span class="status-dot"></span>

                </div>

                <div class="user-info">

                    <strong>

                        @if(Auth::guard('admin')->check())

                            {{ Auth::guard('admin')->user()->nama }}

                        @elseif(Auth::guard('member')->check())

                            {{ Auth::guard('member')->user()->nama_member }}

                        @elseif(Auth::guard('client')->check())

                            {{ Auth::guard('client')->user()->nama_client }}

                        @endif

                    </strong>

                    <small>

                        @if(Auth::guard('admin')->check())

                            Administrator

                        @elseif(Auth::guard('member')->check())

                            {{ Auth::guard('member')->user()->posisi }}

                        @elseif(Auth::guard('client')->check())

                            Client

                        @endif

                    </small>

                </div>

                <i data-lucide="more-vertical"
                   class="more-icon"
                   style="width:16px;">
                </i>

            </div>

        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="breadcrumb">
                Workspace / <strong>@yield('title')</strong>
            </div>

            <div class="top-actions">

                <!-- TOMBOL GANTI TEMA -->
                <button type="button"
                        class="theme-toggle"
                        id="themeToggle"
                        title="Ganti tema"
                        aria-label="Ganti tema">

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

            </div>

        </header>

        <!-- CONTENT -->
        <section class="content">

            @if(session('success'))

                <div class="toast-notification" id="toastMessage">

                    <div class="toast-icon">
                        <i data-lucide="check-circle" width="20"></i>
                    </div>

                    <span>{{ session('success') }}</span>

                </div>

            @endif

            @if(session('error') && !View::hasSection('custom_error_alert'))

                <div class="toast-notification toast-error" id="toastErrorMessage">

                    <div class="toast-icon">
                        <i data-lucide="alert-circle" width="20"></i>
                    </div>

                    <span>{{ session('error') }}</span>

                </div>

            @endif

            <div data-aos="fade-up" data-aos-duration="600">
                @yield('content')
            </div>

        </section>

    </main>

</div>

<!-- JAVASCRIPT -->
<script>
    lucide.createIcons();

    // Toggle Sidebar
    function toggleSidebar() {

        const sidebar = document.getElementById('sidebar');
        const icon = document.getElementById('toggleIcon');

        sidebar.classList.toggle('collapsed');

        if (sidebar.classList.contains('collapsed')) {
            icon.setAttribute('data-lucide', 'chevron-right');
        } else {
            icon.setAttribute('data-lucide', 'menu');
        }

        lucide.createIcons();
    }

    // Toggle Profile Dropdown
    function toggleProfileMenu() {

        const menu = document.getElementById('profileMenu');

        menu.classList.toggle('show');
    }

    // Menutup Dropdown ketika klik di luar menu
    document.addEventListener('click', function(event) {

        const menu = document.getElementById('profileMenu');
        const profile = document.querySelector('.user-profile');

        if (
            menu &&
            profile &&
            !menu.contains(event.target) &&
            !profile.contains(event.target)
        ) {
            menu.classList.remove('show');
        }

    });

    // Ganti Tema (Dark / Light)
    document.getElementById('themeToggle').addEventListener('click', function () {

        const html = document.documentElement;
        const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';

        html.setAttribute('data-theme', next);

        try {
            localStorage.setItem('theme', next);
        } catch (e) {}

    });

    // Animasi Toast Notification
    ['toastMessage', 'toastErrorMessage'].forEach(function (id) {
        const toast = document.getElementById(id);
        if (toast) {
            setTimeout(() => {
                toast.style.animation = 'fadeOut 0.5s ease forwards';
                setTimeout(() => toast.remove(), 500);
            }, 3500);
        }
    });

</script>

<!-- Animasi Toast -->
<style>
    @keyframes fadeOut {
        to {
            opacity: 0;
            transform: translateY(-20px);
        }
    }
</style>

<!-- AOS Animation -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    AOS.init({
        duration: 800,
        once: true,
    });
</script>

</body>
</html>