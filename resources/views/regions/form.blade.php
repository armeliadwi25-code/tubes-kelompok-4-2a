@extends('layout')
@section('content')
<form method="POST"
      action="{{ $region->exists ? route('nelayan.wilayah.update', $region) : route('nelayan.wilayah.store') }}"
      class="card" style="max-width:560px;margin:auto">
  @csrf
  @if($region->exists) @method('PUT') @endif

  <h2>{{ $region->exists ? 'Ubah wilayah' : 'Tambah wilayah' }}</h2>

  <label>Nama wilayah</label>
  <input name="name" value="{{ old('name', $region->name) }}">

  <label>Provinsi</label>
  <input name="province" value="{{ old('province', $region->province ?? 'Jawa Timur') }}">

  <label>Latitude (-90 sampai 90)</label>
  <input type="number" step="any" name="latitude" value="{{ old('latitude', $region->latitude) }}">

  <label>Longitude (-180 sampai 180)</label>
  <input type="number" step="any" name="longitude" value="{{ old('longitude', $region->longitude) }}">

  <button>Simpan</button>
  <a href="{{ route('nelayan.wilayah.index') }}" style="margin-left:12px">Batal</a>
</form>
@endsection