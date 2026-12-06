@extends('layout')

@section('cats')
@php
  $cats = [
    ['', 'Semua'],
    ['laut', 'Ikan laut'],
    ['cumi-udang', 'Cumi & udang'],
    ['hari-ini', 'Tangkapan hari ini'],
  ];
@endphp
<div class="cats">
  @foreach($cats as [$key, $label])
    <a class="{{ (request('cat') ?? '') === $key ? 'on' : '' }}"
       href="{{ route('home', array_filter(['cat' => $key, 'q' => request('q'), 'region' => request('region')])) }}">{{ $label }}</a>
  @endforeach
  <a href="{{ route('login') }}">Jual ikan</a>
</div>
@endsection

@section('hero')
<style>
  .hero{background:var(--navy);color:#fff}
  .hero-in{max-width:1200px;margin:auto;padding:50px 24px 30px;display:flex;align-items:center;justify-content:space-between;gap:20px}
  .hero h1{color:#fff;font-size:36px;margin:0 0 14px;max-width:600px;line-height:1.25}
  .hero p{color:#c3d6ea;max-width:480px;line-height:1.6;margin:0 0 20px}
  .hero .cta{background:#f5ead6;color:var(--navy);padding:11px 26px;border-radius:30px;font-weight:700;display:inline-block}
  .wave{display:block;width:100%;height:50px;margin-top:-1px}
</style>
<section class="hero">
  <div class="hero-in">
    <div>
      <h1>Ikan segar, harga jelas, langsung dari nelayan</h1>
      <p>Nelayan menulis sendiri harga dan stok tangkapannya. Pembeli bisa lihat dan pesan tanpa lewat tengkulak.</p>
      <a class="cta" href="#tangkapan">Lihat tangkapan</a>
    </div>
    <svg width="360" height="190" viewBox="0 0 360 190" aria-hidden="true">
      <circle cx="290" cy="40" r="30" fill="#f2c46d"/>
      <line x1="165" y1="25" x2="165" y2="120" stroke="#fff" stroke-width="4"/>
      <path d="M160 35L118 118h42z" fill="#cfe0f5"/>
      <path d="M170 35l50 83h-50z" fill="#fff"/>
      <path d="M95 120h150c-12 30-35 42-75 42s-63-12-75-42z" fill="#f5ead6"/>
      <path d="M95 118h150" stroke="#e6d7bb" stroke-width="4"/>
      <path d="M10 150q35-28 70 0t70 0 70 0 70 0 60 0" fill="none" stroke="#2b78c4" stroke-width="7" stroke-linecap="round"/>
      <path d="M50 172q35-24 70 0t70 0 70 0 50 0" fill="none" stroke="#2b78c4" stroke-width="7" stroke-linecap="round"/>
    </svg>
  </div>
  <svg class="wave" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true">
    <path d="M0 30C360 60 720 0 1080 25C1260 38 1380 40 1440 30L1440 60L0 60Z" fill="#f4f8fd"/>
  </svg>
</section>
@endsection

@section('content')
<style>
  .head{display:flex;align-items:center;gap:14px;margin:10px 0 16px;flex-wrap:wrap}
  .head h2{margin:0;flex:1;font-size:24px}
  .head .sort{color:var(--muted);font-size:14px}
  .head select{margin:0;width:auto;min-width:210px;background:#fff}
  .pcard{padding:0;overflow:hidden;margin:0;display:flex;flex-direction:column}
  .photo{height:146px;position:relative;background:#d9e8f6}
  .grid .pcard:nth-child(4n+2) .photo{background:#dce9ef}
  .grid .pcard:nth-child(4n+3) .photo{background:#e3e9f5}
  .grid .pcard:nth-child(4n+4) .photo{background:#e8edf2}
  .photo .tag{position:absolute;top:12px;left:14px}
  .photo .cap{position:absolute;bottom:12px;left:12px;background:#fffd;border-radius:12px;padding:2px 12px;font-size:12px;color:var(--muted)}
  .pbody{padding:16px;display:flex;flex-direction:column;flex:1}
  .pbody h3{margin:0 0 4px;font-size:17px;font-weight:500;color:#1f2d3d}
  .meta{color:var(--muted);font-size:13px;margin:2px 0 10px;line-height:1.4}
  .pbody .btn{margin-top:auto}
  .steps3{display:grid;grid-template-columns:repeat(3,1fr);gap:28px}
  .steps3 h4{margin:0 0 6px;font-family:'Poppins';color:var(--navy);font-weight:500}
  .steps3 p{margin:0;color:var(--muted);line-height:1.6}
  @media(max-width:800px){.steps3{grid-template-columns:1fr}.hero-in svg{display:none}}
</style>

<div class="head" id="tangkapan">
  <h2>Tangkapan terbaru</h2>
  <form method="GET" style="display:flex;align-items:center;gap:12px;margin:0">
    <input type="hidden" name="q" value="{{ request('q') }}">
    <input type="hidden" name="cat" value="{{ request('cat') }}">
    <span class="sort">Urut dari yang paling baru</span>
    <select name="region" onchange="this.form.submit()">
      <option value="">Semua wilayah Jatim</option>
      @foreach($regions as $r)
        <option value="{{ $r->id }}" @selected(request('region') == $r->id)>{{ $r->name }}</option>
      @endforeach
    </select>
  </form>
</div>

<div class="grid">
@forelse($products as $p)
  @php
    $n = strtolower($p->name);
    $cap = str_contains($n, 'cumi') ? 'foto cumi' : (str_contains($n, 'udang') ? 'foto udang' : 'foto ikan');
  @endphp
  <div class="card pcard">
    <div class="photo" @if($p->photo) style="background:url('{{ asset('storage/'.$p->photo) }}') center/cover" @endif>
      <span class="tag">
        @if($p->catch_date->isToday())<span class="badge">Hari ini</span>
        @elseif($p->stock_status === 'Stok tipis')<span class="badge">Stok tipis</span>@endif
      </span>
      @unless($p->photo)<span class="cap">{{ $cap }}</span>@endunless
    </div>
    <div class="pbody">
      <h3>{{ $p->name }}</h3>
      <div class="meta">{{ $p->fisher->user->name }} · {{ $p->fisher->tpi_name }}, {{ $p->fisher->region->name }}</div>
      <div class="price">Rp {{ number_format($p->price_per_kg, 0, ',', '.') }} <small>/kg</small></div>
      <div class="meta">Stok {{ $p->stock_kg }} kg · Ditangkap {{ $p->catch_date->format('d M') }}</div>
      <a class="btn outline" href="{{ route('checkout', $p) }}">Beli</a>
    </div>
  </div>
@empty
  <p>Tidak ada produk.</p>
@endforelse
</div>

<div class="card steps3" style="margin-top:24px">
  <div><h4>1. Nelayan unggah</h4><p>Catat jenis ikan, stok, tanggal tangkap, dan harga per kilo.</p></div>
  <div><h4>2. Pembeli pesan</h4><p>Pilih ikan dan jumlah, isi data diri saat checkout. Tidak perlu buat akun.</p></div>
  <div><h4>3. Nelayan kirim</h4><p>Pesanan dikonfirmasi dan dikirim, statusnya bisa dipantau.</p></div>
</div>
@endsection
