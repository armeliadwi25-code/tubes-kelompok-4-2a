@extends('layout')
@section('content')
<div class="card">
  <h2>{{ $fisher->user->name }} ({{ $fisher->boat_name }})</h2>
  <p>Wilayah: <b>{{ $fisher->region->name }}, {{ $fisher->region->province }}</b> · {{ $fisher->tpi_name }}</p>
  <div class="grid">
    <div class="card">
      <div>Total penjualan</div>
      <div class="price">Rp {{ number_format($totalSales, 0, ',', '.') }}</div>
    </div>
    <div class="card" style="background:#d3f9d8">
      <div>Tambahan pendapatan dibanding tengkulak</div>
      <div class="price" style="color:#2b8a3e">Rp {{ number_format($extraIncome, 0, ',', '.') }}</div>
    </div>
  </div>
</div>

@includeIf('partials.orders')

<div class="grid" style="grid-template-columns:2fr 1fr">
  @includeIf('partials.products')
  @includeIf('partials.product-form')
</div>
@endsection