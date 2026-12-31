@php
    $register = $page === 'register';
    $dashboard = $page === 'dashboard';
    $title = $dashboard ? 'Dashboard' : ($register ? 'Daftar' : 'Masuk');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Inventory</title>
    <link rel="stylesheet" href="{{ asset('materio/auth.css') }}">
</head>
<body>
    <div class="decoration" aria-hidden="true">
        <img class="mask" src="{{ asset('materio/img/illustrations/auth-basic-mask-light.png') }}" alt="">
        <img class="tree-left" src="{{ asset('materio/img/illustrations/tree-3.png') }}" alt="">
        <img class="tree-right" src="{{ asset('materio/img/illustrations/tree.png') }}" alt="">
    </div>
    <main class="card">
        <div class="brand"><span aria-hidden="true">◈</span> Inventory</div>
        @if ($dashboard)
            <h1>Dashboard</h1>
            <p>Selamat datang, {{ auth()->user()->name }}.</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        @else
            <h1>{{ $register ? 'Buat akun baru' : 'Selamat datang!' }}</h1>
            <p>{{ $register ? 'Daftar untuk mulai menggunakan Inventory.' : 'Masuk untuk mengelola inventaris Anda.' }}</p>
            @if ($errors->any())
                <ul class="errors" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
            <form method="POST" action="{{ route($page) }}">
                @csrf
                @if ($register)
                    <div class="field">
                        <label for="name">Nama lengkap</label>
                        <input id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="255" required>
                    </div>
                @endif
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" maxlength="255" required>
                </div>
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" type="password" name="password" autocomplete="{{ $register ? 'new-password' : 'current-password' }}" @if ($register) minlength="8" @endif required>
                </div>
                @if ($register)
                    <label class="option"><input type="checkbox" name="terms" value="1" @checked(old('terms')) required> Saya ingin membuat akun Inventory.</label>
                @else
                    <label class="option"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Ingat saya</label>
                @endif
                <button type="submit">{{ $title }}</button>
            </form>
            <p class="switch">{{ $register ? 'Sudah punya akun?' : 'Belum punya akun?' }} <a href="{{ route($register ? 'login' : 'register') }}">{{ $register ? 'Masuk' : 'Daftar' }}</a></p>
        @endif
    </main>
</body>
</html>
