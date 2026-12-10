<div class="card">
<h3>Pesanan masuk ({{ $orders->count() }})</h3>
<table>
<tr><th>Kode</th><th>Pembeli</th><th>Ikan</th><th>Jumlah</th><th>Total</th><th>Status</th><th></th></tr>
@foreach($orders as $o)
<tr>
<td>{{ $o->code }}</td><td>{{ $o->buyer->name }}</td><td>{{ $o->product->name }}</td>
<td>{{ $o->quantity_kg }} kg</td>
<td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
<td><span class="badge">{{ $o->status }}</span></td>
<td>
@if($o->status !== 'selesai')
<form method="POST" action="{{ route('orders.advance', $o) }}">@csrf @method('PATCH')
<button>{{ ['pending'=>'Konfirmasi','dikonfirmasi'=>'Tandai dikirim','dikirim'=>'Tandai selesai'][$o->status] }}</button>
</form>
@endif
</td>
</tr>
@endforeach
</table>
</div>