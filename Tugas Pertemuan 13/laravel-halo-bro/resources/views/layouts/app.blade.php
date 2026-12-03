<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel Halo Bro — PBKK C Pertemuan 13')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <a href="{{ route('home') }}" class="brand">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M12 2L3 7v10l9 5 9-5V7l-9-5z"/>
                    <path d="M3 7l9 5 9-5"/>
                    <path d="M12 22V12"/>
                </svg>
                <span>Laravel 13 &middot; PBKK C</span>
            </a>
            <nav class="nav-links" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('route.helo') }}" class="nav-link">/helo</a>
                <a href="{{ route('route.halo') }}" class="nav-link">/halo</a>
                <a href="{{ route('controller.hello') }}" class="nav-link {{ request()->routeIs('controller.hello') ? 'active' : '' }}">/hello</a>
                <a href="{{ route('controller.halo_juga') }}" class="nav-link {{ request()->routeIs('controller.halo_juga') ? 'active' : '' }}">/halo-juga</a>
                <a href="{{ route('product.display') }}" class="nav-link {{ request()->routeIs('product.display') ? 'active' : '' }}">/product/display</a>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>

    <footer class="footer">
        <div class="container footer-inner">
            <span>Abrar Maulana &middot; NRP 5025241125 &middot; PBKK Kelas C</span>
            <span>Laravel v{{ app()->version() }} &middot; PHP v{{ PHP_VERSION }}</span>
        </div>
    </footer>
</body>
</html>
