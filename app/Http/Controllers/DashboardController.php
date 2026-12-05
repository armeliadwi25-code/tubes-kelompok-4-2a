<?php

namespace App\Http\Controllers;

use App\Models\PriceReference;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private function fisher()
    {
        return Auth::user()->fisher;
    }

    public function dashboard()
    {
        $fisher = $this->fisher()->load('region', 'user');

        $trxs = Transaction::with('product', 'buyer')
            ->whereHas('product', fn($q) => $q->where('fisher_id', $fisher->id))
            ->latest()
            ->get();

        $sold = $trxs->whereIn('status', ['dikonfirmasi', 'dikirim', 'selesai']);
        $refs = PriceReference::where('region_id', $fisher->region_id)
            ->pluck('middleman_price', 'fish_name');

        $totalSales = $sold->sum('total');
        $extraIncome = $sold->sum(function ($t) use ($refs) {
            $middleman = $refs[$t->product->name] ?? $t->price_per_kg;
            return max(0, $t->price_per_kg - $middleman) * $t->quantity_kg;
        });

        return view('dashboard', [
            'fisher' => $fisher,
            'products' => $fisher->products()->latest()->get(),
            'orders' => $trxs,
            'totalSales' => $totalSales,
            'extraIncome' => $extraIncome,
        ]);
    }
}