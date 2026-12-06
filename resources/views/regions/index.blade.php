@extends('layout')
@section('content')
<div class="card">
  <div style="display:flex;align-items:center;gap:12px">
    <h2 style="flex:1;margin:0">Kelola wilayah</h2>
    <a class="btn" href="{{ route('nelayan.wilayah.create') }}">Tambah wilayah</a>
  </div>
  <table style="margin-top:16px">
    <tr><th>Wilayah</th><th>Provinsi</th><th>Latitude</th><th>Longitude</th><th>Nelayan</th><th>Pembeli</th><th>Aksi</th></tr>
    @forelse($regions as $r)
    <tr>
      <td>{{ $r->name }}</td>
      <td>{{ $r->province }}</td>
      <td>{{ $r->latitude }}</td>
      <td>{{ $r->longitude }}</td>
      <td>{{ $r->fishers_count }}</td>
      <td>{{ $r->buyers_count }}</td>
      <td>
        <div style="display:flex;gap:10px;align-items:center">
          <a href="{{ route('nelayan.wilayah.edit', $r) }}">Ubah</a>
          <form method="POST" action="{{ route('nelayan.wilayah.destroy', $r) }}" style="margin:0"
                onsubmit="return confirm('Hapus wilayah {{ $r->name }}?')">
            @csrf @method('DELETE')
            <button class="danger">Hapus</button>
          </form>
        </div>
      </td>
    </tr>
    @empty
    <tr><td colspan="7">Belum ada wilayah.</td></tr>
    @endforelse
  </table>
</div>
@endsection