<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Inventory</title>
    <link rel="stylesheet" href="{{ asset('materio/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('materio/admin.css') }}">
    @stack('styles')
</head>
<body class="admin-shell">
    <aside class="admin-sidebar">
        <a class="admin-brand" href="{{ route('dashboard') }}">
            <span class="admin-brand-mark" aria-hidden="true">◈</span>
            <span>Inventory<small>Manajemen stok</small></span>
        </a>
        <nav aria-label="Menu utama">
            <p class="admin-menu-label">Menu utama</p>
            <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z"/></svg>
                Dashboard
            </a>
            <a href="{{ route('barang.index') }}" @if (request()->routeIs('barang.*')) aria-current="true" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 9 5v8l-9 5-9-5V8z M3 8l9 5 9-5 M12 13v8"/></svg>
                Data Barang
            </a>
            <p class="admin-menu-label admin-upcoming">Segera hadir</p>
            <ul>
                <li>Kategori</li>
                <li>Barang Masuk</li>
                <li>Barang Keluar</li>
                <li>Riwayat Stok</li>
                <li>Laporan</li>
                <li>Stok Opname</li>
            </ul>
        </nav>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="admin-logout" type="submit">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 4H5a1 1 0 0 0-1 1v14a1 1 0 0 0 1 1h5 M9 12h12 m-4-4 4 4-4 4"/></svg>
                Keluar
            </button>
        </form>
    </aside>
    <main class="admin-main">
        @yield('content')
    </main>
</body>
</html>
