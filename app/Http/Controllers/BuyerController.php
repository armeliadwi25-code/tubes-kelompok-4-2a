<?php

namespace App\Http\Controllers;

use App\Models\Buyer;
use Illuminate\Support\Facades\Auth;

class BuyerController extends Controller
{
    public function index()
    {
        $fisher = Auth::user()->fisher;

        // Hanya pembeli yang pernah memesan produk milik nelayan yang login
        $buyers = Buyer::with('region')
            ->withCount(['transactions' => fn($q) => $q->whereHas('product', fn($p) => $p->where('fisher_id', $fisher->id))])
            ->whereHas('transactions.product', fn($q) => $q->where('fisher_id', $fisher->id))
            ->latest()
            ->get();

        return view('buyers', compact('buyers'));
    }
}