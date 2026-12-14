<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>NelayanKu</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
<style>
  :root{--navy:#0b3a63;--blue:#1565a8;--light:#e6f0fb;--bg:#f4f8fd;--orange:#d9480f;--muted:#64748b}
  *{box-sizing:border-box}
  body{font-family:'Inter',system-ui,sans-serif;background:var(--bg);margin:0;color:#1f2d3d;display:flex;flex-direction:column;min-height:100vh}
  h1,h2,h3,.logo{font-family:'Poppins',sans-serif;color:var(--navy)}
  a{color:var(--blue);text-decoration:none}
  header{background:#fff;box-shadow:0 1px 4px #0001}
  .bar{max-width:1200px;margin:auto;padding:14px 24px;display:flex;gap:12px;align-items:center}
  .logo{font-size:22px;font-weight:700;display:flex;align-items:center;gap:8px}
  .logo span{color:#3b8ad9}
  .spacer{flex:1}
  .search{flex:1;max-width:460px;display:flex;background:var(--bg);border-radius:30px;padding:4px;border:1px solid #dbe5f0}
  .search input{flex:1;border:0;background:transparent;padding:6px 14px;margin:0;outline:none}
  .search button{margin:0}
  .pill{border:1.5px solid var(--blue);color:var(--blue);background:#fff;padding:8px 18px;border-radius:30px;font-weight:600;cursor:pointer;display:inline-block;font-size:14px;font-family:inherit}
  .pill.fill{background:var(--blue);color:#fff}
  .cats{max-width:1200px;margin:auto;padding:0 24px 14px;display:flex;gap:10px;flex-wrap:wrap}
  .cats a{background:var(--light);color:var(--navy);padding:6px 18px;border-radius:20px;font-weight:600;font-size:14px}
  .cats a.on{background:var(--navy);color:#fff}
  main{max-width:1200px;width:100%;margin:24px auto;padding:0 24px;flex:1}
  .card{background:#fff;border-radius:14px;padding:22px;margin-bottom:20px;box-shadow:0 1px 4px #0001}
  .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:18px}
  .price{color:var(--orange);font-weight:700;font-size:20px;font-family:'Poppins',sans-serif}
  .price small{color:var(--muted);font-weight:400;font-size:12px;font-family:'Inter'}
  table{width:100%;border-collapse:collapse}
  th{background:var(--light);text-align:left;color:var(--navy);font-size:14px}
  th,td{padding:10px 12px;border-bottom:1px solid #e3e9f0}
  label{font-weight:600;font-size:14px;color:var(--navy)}
  input,select,textarea{width:100%;padding:10px 12px;margin:6px 0 14px;border:1px solid #cbd5e1;border-radius:10px;font:inherit}
  button,.btn{background:var(--blue);color:#fff;border:0;padding:9px 20px;border-radius:30px;cursor:pointer;font:inherit;font-weight:600;display:inline-block}
  .btn.outline{background:#fff;color:var(--blue);border:1.5px solid var(--blue);width:100%;text-align:center}
  .danger{background:none;color:#c92a2a;padding:0;font-weight:500}
  .ok{background:#e4effb;color:var(--navy);padding:14px 18px;border-radius:12px;margin-bottom:16px;border:1px solid #c9dcf3}
  .err{background:#ffe3e3;padding:12px;border-radius:10px;margin-bottom:14px}
  .badge{background:#f7ecd5;color:#7a5a1a;padding:3px 12px;border-radius:12px;font-size:12px;font-weight:600}
  .steps{display:flex;gap:10px;margin:14px 0}
  .steps div{flex:1;padding:12px;text-align:center;border-radius:10px;background:var(--light);color:var(--muted);font-weight:600}
  .steps .on{background:var(--blue);color:#fff}
  footer{background:var(--navy);color:#a9c1d9;padding:22px 24px;font-size:14px}
  footer div{max-width:1200px;margin:auto}
</style>
</head>
<body>
<header>
  <div class="bar">
    <a class="logo" href="{{ route('home') }}">
      <svg width="30" height="22" viewBox="0 0 30 22" fill="none" stroke="#1565a8" stroke-width="3" stroke-linecap="round"><path d="M2 8q4-6 7 0t7 0 7 0 5 0"/><path d="M2 17q4-6 7 0t7 0 7 0 5 0"/></svg>
      <b>Nelayan<span>Ku</span></b>
    </a>
    <form class="search" method="GET" action="{{ route('home') }}">
      <input name="q" value="{{ request('q') }}" placeholder="Cari ikan, cumi, udang...">
      <button>Cari</button>
    </form>
    <span class="spacer"></span>
    <a class="pill" href="{{ route('check') }}">Cek pesanan</a>
    @auth
      <a class="pill" href="{{ route('dashboard') }}">Dashboard</a>
      <form method="POST" action="{{ route('logout') }}" style="margin:0">@csrf<button class="pill fill">Keluar</button></form>
    @else
      <a class="pill" href="{{ route('login') }}">Masuk Nelayan</a>
      <a class="pill fill" href="{{ route('register') }}">Daftar Nelayan</a>
    @endauth
  </div>
  @yield('cats')
</header>

@yield('hero')

<main>
  @if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="err">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
  @yield('content')
</main>
<footer><div>NelayanKu · Proyek Akhir Pemrograman Web, Kelompok 4</div></footer>
</body>
</html>