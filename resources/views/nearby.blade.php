@extends('layout')
@section('content')
<div class="card">
  <h2>Tangkapan terdekat</h2>
  <p>Pilih wilayahmu, lalu produk diurutkan dari nelayan yang paling dekat.</p>
  <form method="GET" action="{{ route('nearby') }}" style="display:flex;gap:12px;align-items:center">
    <select name="region" style="margin:0;max-width:280px">
      <option value="">Pilih wilayah</option>
      @foreach($regions as $r)
        <option value="{{ $r->id }}" @selected(request('region') == $r->id)>{{ $r->name }}</option>
      @endforeach
    </select>
    <button>Cari</button>
  </form>
</div>

@if(request()->filled('region'))
<div class="card">
  <table>
    <tr><th>Ikan</th><th>Nelayan</th><th>Wilayah</th><th>Harga/kg</th><th>Jarak</th></tr>
    @forelse($products as $p)
    <tr>
      <td>{{ $p->name }}</td>
      <td>{{ $p->fisher->user->name }}</td>
      <td>{{ $p->fisher->region->name }}</td>
      <td>Rp {{ number_format($p->price_per_kg, 0, ',', '.') }}</td>
      <td>{{ number_format($p->distance_km, 0) }} km</td>
    </tr>
    @empty
    <tr><td colspan="5">Belum ada produk tersedia.</td></tr>
    @endforelse
  </table>
</div>
@endif
@endsection