@extends('layout')
@section('content')
@if(session('created'))
  <div class="ok">Pesanan berhasil dibuat. Simpan kode pesanan: <b>{{ session('created') }}</b>. Kode dan No. HP dipakai untuk cek status.</div>
@endif
@if(session('notfound'))<div class="err">{{ session('notfound') }}</div>@endif

<form method="GET" action="{{ route('check') }}" class="card">
  <h2>Cek status pesanan</h2>
  <label>Kode pesanan</label>
  <input name="code" value="{{ request('code') }}" placeholder="NK-0001">
  <label>No. HP</label>
  <input name="phone" value="{{ request('phone') }}">
  <button>Cek</button>
</form>

@if($trx)
<div class="card">
  <h3>Pesanan {{ $trx->code }}</h3>
  @php $order = ['pending','dikonfirmasi','dikirim','selesai']; $idx = array_search($trx->status, $order); @endphp
  <div class="steps">
    @foreach($order as $i => $s)<div class="{{ $i <= $idx ? 'on' : '' }}">{{ $i+1 }}. {{ ucfirst($s) }}</div>@endforeach
  </div>
  <table>
    <tr><th>Ikan</th><th>Nelayan</th><th>Jumlah</th><th>Harga/kg</th><th>Total</th></tr>
    <tr>
      <td>{{ $trx->product->name }}</td>
      <td>{{ $trx->product->fisher->user->name }}, {{ $trx->product->fisher->tpi_name }}</td>
      <td>{{ $trx->quantity_kg }} kg</td>
      <td>Rp {{ number_format($trx->price_per_kg, 0, ',', '.') }}</td>
      <td class="price">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
    </tr>
  </table>

  @php
    $methods = ['transfer' => 'Transfer bank', 'cod' => 'Bayar di tempat (COD)', 'ewallet' => 'E-wallet'];
    $label = $trx->payment_method === 'transfer' ? 'Nomor Virtual Account' : 'Kode pembayaran e-wallet';
  @endphp
  <p>Pembayaran: {{ $methods[$trx->payment_method] ?? $trx->payment_method }} · Status bayar: <span class="badge">{{ $trx->payment_status }}</span></p>

  @if($trx->payment_code && $trx->payment_status !== 'lunas')
    <div class="ok">
      <div>{{ $label }}:</div>
      <div style="font-size:24px;font-weight:700;letter-spacing:2px;margin:6px 0">{{ $trx->payment_code }}</div>
      <div>Total yang harus dibayar: <b>Rp {{ number_format($trx->total, 0, ',', '.') }}</b></div>
      <form method="POST" action="{{ route('pay', $trx) }}" style="margin-top:12px">
        @csrf
        <input type="hidden" name="phone" value="{{ request('phone') }}">
        <button>Simulasi: saya sudah bayar</button>
      </form>
    </div>
  @endif

  @if($trx->payment_method === 'cod' && $trx->payment_status !== 'lunas')
    <div class="ok">Bayar langsung ke nelayan saat pesanan diterima.</div>
  @endif
</div>
@endif
@endsection