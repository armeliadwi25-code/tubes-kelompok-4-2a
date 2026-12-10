@extends('layout')
@section('content')
<div class="card">
  <h2>Harga tengkulak di {{ $fisher->region->name }}</h2>
  <table>
    <tr><th>Ikan</th><th>Harga tengkulak/kg</th><th>Harga saya/kg</th><th>Selisih/kg</th></tr>
    @foreach($refs as $ref)
      @php $own = $mine[$ref->fish_name] ?? null; @endphp
      <tr>
        <td>{{ $ref->fish_name }}</td>
        <td>Rp {{ number_format($ref->middleman_price, 0, ',', '.') }}</td>
        <td>{{ $own ? 'Rp '.number_format($own, 0, ',', '.') : '-' }}</td>
        <td>{{ $own ? 'Rp '.number_format($own - $ref->middleman_price, 0, ',', '.') : '-' }}</td>
      </tr>
    @endforeach
  </table>
</div>
@endsection