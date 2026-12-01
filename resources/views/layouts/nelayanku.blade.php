<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'NelayanKu')</title>
    <link rel="stylesheet" href="{{ asset('css/nelayanku.css') }}">
</head>
<body>
<div class="head">
    <div class="wrap">
        <a class="logo" href="{{ url('/') }}"><b>Nelayan<span>Ku</span></b></a>
        <span style="flex:1"></span>
        <a class="btn" href="{{ url('/cek-pesanan') }}">Cek pesanan</a>
        @auth
            <a class="btn" href="{{ url('/nelayan/dashboard') }}">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button class="btn" type="submit">Keluar</button>
            </form>
        @else
            <a class="btn" href="{{ route('login') }}">Masuk Nelayan</a>
            <a class="btn fill" href="{{ route('register') }}">Daftar Nelayan</a>
        @endauth
    </div>
</div>

<main class="wrap">
    @if (session('success')) <div class="box">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="box">{{ session('error') }}</div> @endif
    @yield('content')
</main>

<div class="foot"><div class="wrap">NelayanKu · Proyek Akhir Pemrograman Web, Kelompok 4</div></div>
</body>
</html>