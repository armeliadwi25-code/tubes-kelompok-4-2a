<?php

namespace App\Http\Controllers;

use App\Models\PriceReference;
use Illuminate\Support\Facades\Auth;

class PriceController extends Controller
{
    public function index()
    {
        $fisher = Auth::user()->fisher->load('region');

        $refs = PriceReference::where('region_id', $fisher->region_id)
            ->orderBy('fish_name')
            ->get();

        $mine = $fisher->products()->pluck('price_per_kg', 'name');

        return view('prices', compact('fisher', 'refs', 'mine'));
    }
}