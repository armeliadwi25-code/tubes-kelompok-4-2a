  <div class="card">
    <h3>Produk saya</h3>
    <table>
      <tr><th>Foto</th><th>Ikan</th><th>Harga/kg</th><th>Stok</th><th>Tgl</th><th>Status</th><th>Aksi</th></tr>
      @foreach($products as $p)
      <tr>
        <td>
          @if($p->photo)
            <img src="{{ asset('storage/'.$p->photo) }}" alt="{{ $p->name }}" style="width:48px;height:48px;object-fit:cover;border-radius:8px">
          @else
            <span style="color:#64748b;font-size:12px">-</span>
          @endif
        </td>
        <td>{{ $p->name }}</td>
        <td>Rp {{ number_format($p->price_per_kg, 0, ',', '.') }}</td>
        <td>{{ $p->stock_kg }} kg</td>
        <td>{{ $p->catch_date->format('d M') }}</td>
        <td><span class="badge">{{ $p->stock_status }}</span></td>
        <td>
          <div style="display:flex;gap:10px;align-items:center">
            <a href="{{ route('products.edit', $p) }}">Ubah</a>
            <form method="POST" action="{{ route('products.destroy', $p) }}" style="margin:0">@csrf @method('DELETE')<button class="danger">Hapus</button></form>
          </div>
        </td>
      </tr>
      @endforeach
    </table>
  </div>
