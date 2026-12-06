  <form method="POST" action="{{ route('products.store') }}" class="card" enctype="multipart/form-data">
    @csrf
    <h3>Tambah ikan</h3>
    <label>Jenis ikan</label><input name="name">
    <label>Harga per kg (Rp)</label><input type="number" name="price_per_kg">
    <label>Stok (kg)</label><input type="number" name="stock_kg">
    <label>Tanggal tangkap</label><input type="date" name="catch_date" value="{{ date('Y-m-d') }}">
    <label>Keterangan</label><textarea name="description"></textarea>
    <label>Foto</label>
    <input type="file" name="photo" accept="image/*">
    <button>Simpan</button>
  </form>
