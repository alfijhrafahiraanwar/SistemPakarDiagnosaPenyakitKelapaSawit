<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Pakar Sawit</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

@auth
    @if(Auth::user()->is_admin)
        <div class="admin-layout">
            <button type="button" class="admin-menu-toggle" aria-label="Buka menu admin" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <aside class="admin-sidebar">
                <div class="admin-brand">
                    <img src="{{ asset('images/logo-sawitcare.png') }}" alt="">
                    <span>SawitCare</span>
                </div>
                <nav class="admin-nav" aria-label="Navigasi admin">
                    <a class="{{ request()->is('admin/dashboard') ? 'is-active' : '' }}" href="/admin/dashboard"><span>D</span>Beranda</a>
                    <a class="{{ request()->is('admin/penyakit*') ? 'is-active' : '' }}" href="/admin/penyakit"><span>P</span>Kelola Penyakit</a>
                    <a class="{{ request()->is('admin/gejala*') ? 'is-active' : '' }}" href="/admin/gejala"><span>G</span>Kelola Gejala</a>
                    <a class="{{ request()->is('admin/rule*') ? 'is-active' : '' }}" href="/admin/rule"><span>R</span>Kelola Rule</a>
                    <a class="{{ request()->is('admin/riwayat*') ? 'is-active' : '' }}" href="/admin/riwayat"><span>H</span>Riwayat</a>
                    <a class="{{ request()->is('admin/users*') ? 'is-active' : '' }}" href="/admin/users"><span>U</span>Manajemen User</a>
                </nav>
            </aside>

            <main class="admin-content">
                <header class="admin-topbar">
                    <div class="admin-search">
                        <span aria-hidden="true">Search</span>
                        <input type="search" placeholder="Cari data admin..." aria-label="Cari data admin">
                    </div>
                    <div class="admin-top-actions">
                        <a href="/admin/profil" class="admin-avatar" aria-label="Profil admin">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </a>
                    </div>
                </header>
                <div class="admin-main-panel">
                    @yield('content')
                </div>
            </main>
        </div>
    @else
        <div class="site-shell">
            <header class="site-header">
                <nav class="site-nav">
                    <a href="/" class="brand" aria-label="SawitCare">
                        <img src="{{ asset('images/logo-sawitcare.png') }}" alt="">
                        <span>SawitCare</span>
                    </a>
                    <button type="button" class="nav-toggle" aria-label="Buka menu" aria-expanded="false">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    <div class="nav-links">
                        <a class="nav-link {{ request()->is('/') ? 'is-active' : '' }}" href="/">Beranda</a>
                        <a class="nav-link {{ request()->is('riwayat*') ? 'is-active' : '' }}" href="/riwayat">Riwayat</a>
                        <a class="nav-link {{ request()->is('konsultasi') ? 'is-active' : '' }}" href="/konsultasi">Konsultasi</a>
                        <a class="nav-link {{ request()->is('informasi') ? 'is-active' : '' }}" href="/informasi">Informasi</a>
                        <a class="nav-link nav-action {{ request()->is('akun') ? 'is-active' : '' }}" href="/akun">Profil</a>
                    </div>
                </nav>
            </header>
            <main class="site-main">
                @yield('content')
            </main>
            <footer class="site-footer">@Copyright. All Rights Reserved</footer>
        </div>
    @endif
@else
    <div class="site-shell">
        <header class="site-header">
            <nav class="site-nav">
                <a href="/" class="brand" aria-label="SawitCare">
                    <img src="{{ asset('images/logo-sawitcare.png') }}" alt="">
                    <span>SawitCare</span>
                </a>
                <button type="button" class="nav-toggle" aria-label="Buka menu" aria-expanded="false">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <div class="nav-links">
                    <a class="nav-link {{ request()->is('/') ? 'is-active' : '' }}" href="/">Beranda</a>
                    <a class="nav-link {{ request()->is('riwayat*') ? 'is-active' : '' }}" href="/riwayat">Riwayat</a>
                    <a class="nav-link {{ request()->is('konsultasi') ? 'is-active' : '' }}" href="/konsultasi">Konsultasi</a>
                    <a class="nav-link {{ request()->is('informasi') ? 'is-active' : '' }}" href="/informasi">Informasi</a>
                    <a class="nav-link nav-action {{ request()->is('login') ? 'is-active' : '' }}" href="/login">Login</a>
                </div>
            </nav>
        </header>
        <main class="site-main">
            @yield('content')
        </main>
        <footer class="site-footer">@Copyright. All Rights Reserved</footer>
    </div>
@endauth

<script>
    document.querySelectorAll('.site-shell').forEach(function (shell) {
        const toggle = shell.querySelector('.nav-toggle');
        const links = shell.querySelector('.nav-links');

        if (!toggle || !links) {
            return;
        }

        const overlay = document.createElement('button');
        overlay.type = 'button';
        overlay.className = 'nav-overlay';
        overlay.setAttribute('aria-label', 'Tutup menu');
        shell.appendChild(overlay);

        function closeMenu() {
            shell.classList.remove('nav-open');
            toggle.setAttribute('aria-expanded', 'false');
        }

        toggle.addEventListener('click', function () {
            const isOpen = shell.classList.toggle('nav-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        overlay.addEventListener('click', closeMenu);
        links.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });
    });

    document.querySelectorAll('.admin-layout').forEach(function (layout) {
        const toggle = layout.querySelector('.admin-menu-toggle');
        const sidebar = layout.querySelector('.admin-sidebar');

        if (!toggle || !sidebar) {
            return;
        }

        const overlay = document.createElement('button');
        overlay.type = 'button';
        overlay.className = 'admin-overlay';
        overlay.setAttribute('aria-label', 'Tutup menu admin');
        layout.appendChild(overlay);

        function closeMenu() {
            layout.classList.remove('admin-menu-open');
            toggle.setAttribute('aria-expanded', 'false');
        }

        toggle.addEventListener('click', function () {
            const isOpen = layout.classList.toggle('admin-menu-open');
            toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        overlay.addEventListener('click', closeMenu);
        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });
    });
</script>
</body>
</html>
