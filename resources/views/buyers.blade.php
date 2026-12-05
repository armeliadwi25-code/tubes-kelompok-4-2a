@extends('layout')
@section('content')
<div class="card">
  <h2>Data pembeli</h2>
  <p>Pembeli yang pernah memesan ikanmu.</p>
  <table>
    <tr><th>Nama</th><th>Jenis</th><th>No. HP</th><th>Alamat</th><th>Jumlah pesanan</th></tr>
    @forelse($buyers as $b)
    <tr>
      <td>{{ $b->name }}</td>
      <td><span class="badge">{{ $b->type }}</span></td>
      <td>{{ $b->phone }}</td>
      <td>{{ $b->address }}</td>
      <td>{{ $b->transactions_count }}</td>
    </tr>
    @empty
    <tr><td colspan="5">Belum ada pembeli.</td></tr>
    @endforelse
  </table>
</div>
@endsection