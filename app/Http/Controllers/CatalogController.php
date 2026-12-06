<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Region;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $r)
    {
        $products = Product::with('fisher.user', 'fisher.region')
            ->where('stock_kg', '>', 0)
            ->when($r->q, fn($q, $v) => $q->where('name', 'like', "%$v%"))
            ->when($r->region, fn($q, $v) => $q->whereHas('fisher', fn($f) => $f->where('region_id', $v)))
            ->when($r->cat === 'laut', fn($q) => $q->where('name', 'not like', '%cumi%')->where('name', 'not like', '%udang%'))
            ->when($r->cat === 'cumi-udang', fn($q) => $q->where(fn($w) => $w->where('name', 'like', '%cumi%')->orWhere('name', 'like', '%udang%')))
            ->when($r->cat === 'hari-ini', fn($q) => $q->whereDate('catch_date', today()))
            ->latest('catch_date')
            ->get();

        return view('catalog', [
            'products' => $products,
            'regions' => Region::orderBy('name')->get(),
        ]);
    }
}
