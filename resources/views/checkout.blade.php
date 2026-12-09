@extends('layout')
@section('content')
<form method="POST" action="{{ route('checkout.store', $product) }}" class="card">
  @csrf
  <h2>Checkout: {{ $product->name }}</h2>
  <p>Nelayan: {{ $product->fisher->user->name }}, {{ $product->fisher->tpi_name }} ({{ $product->fisher->region->name }})<br>
     Harga: Rp {{ number_format($product->price_per_kg, 0, ',', '.') }}/kg · Stok {{ $product->stock_kg }} kg</p>

  <label>Jumlah (kg)</label>
  <input type="number" name="quantity_kg" value="{{ old('quantity_kg', 1) }}" min="1" max="{{ $product->stock_kg }}">
  <label>Nama pembeli / restoran</label>
  <input name="name" value="{{ old('name') }}">
  <label>Jenis pembeli</label>
  <select name="type">
    @foreach(['Restoran','Hotel','Pengepul','Pribadi'] as $t)<option>{{ $t }}</option>@endforeach
  </select>
  <label>No. HP</label>
  <input name="phone" value="{{ old('phone') }}" placeholder="08xx xxxx xxxx">
  <label>Alamat lengkap</label>
  <textarea name="address">{{ old('address') }}</textarea>
  <label>Cara bayar</label>
  <select name="payment_method">
    <option value="transfer">Transfer bank</option>
    <option value="cod">Bayar di tempat (COD)</option>
    <option value="ewallet">E-wallet</option>
  </select>
  <button>Buat pesanan</button>
</form>
@endsection