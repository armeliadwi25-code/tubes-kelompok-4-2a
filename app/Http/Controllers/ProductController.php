<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private function fisher()
    {
        return Auth::user()->fisher;
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'price_per_kg' => 'required|integer|min:1000',
            'stock_kg' => 'required|integer|min:1',
            'catch_date' => 'required|date',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($r->hasFile('photo')) {
            $data['photo'] = $r->file('photo')->store('products', 'public');
        }

        $this->fisher()->products()->create($data);
        return back()->with('ok', 'Produk ditambahkan.');
    }

    public function edit(Product $product)
    {
        abort_unless($product->fisher_id === $this->fisher()->id, 403);
        return view('edit-product', compact('product'));
    }

    public function update(Request $r, Product $product)
    {
        abort_unless($product->fisher_id === $this->fisher()->id, 403);

        $data = $r->validate([
            'name' => 'required|string|max:100',
            'price_per_kg' => 'required|integer|min:1000',
            'stock_kg' => 'required|integer|min:0',
            'catch_date' => 'required|date',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($r->hasFile('photo')) {
            if ($product->photo) {
                Storage::disk('public')->delete($product->photo);
            }
            $data['photo'] = $r->file('photo')->store('products', 'public');
        }

        $product->update($data);
        return redirect()->route('dashboard')->with('ok', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        abort_unless($product->fisher_id === $this->fisher()->id, 403);

        if ($product->photo) {
            Storage::disk('public')->delete($product->photo);
        }

        $product->delete();
        return back()->with('ok', 'Produk dihapus.');
    }
}
