@extends('layout')
@section('content')
<form method="POST" action="{{ route('products.update', $product) }}" class="card" enctype="multipart/form-data" style="max-width:560px;margin:auto">
  @csrf @method('PUT')
  <h2>Ubah produk</h2>

  <label>Jenis ikan</label>
  <input name="name" value="{{ old('name', $product->name) }}">

  <label>Harga per kg (Rp)</label>
  <input type="number" name="price_per_kg" value="{{ old('price_per_kg', $product->price_per_kg) }}">

  <label>Stok (kg)</label>
  <input type="number" name="stock_kg" value="{{ old('stock_kg', $product->stock_kg) }}">

  <label>Tanggal tangkap</label>
  <input type="date" name="catch_date" value="{{ old('catch_date', $product->catch_date->format('Y-m-d')) }}">

  <label>Keterangan</label>
  <textarea name="description">{{ old('description', $product->description) }}</textarea>

  <label>Foto (kosongkan kalau tidak ingin mengganti)</label>
  @if($product->photo)
    <img src="{{ asset('storage/'.$product->photo) }}" alt="" style="width:120px;height:120px;object-fit:cover;border-radius:10px;display:block;margin:6px 0">
  @endif
  <input type="file" name="photo" accept="image/*">

  <button>Simpan perubahan</button>
  <a href="{{ route('dashboard') }}" style="margin-left:12px">Batal</a>
</form>
@endsection
