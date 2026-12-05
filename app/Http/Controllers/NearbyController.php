<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Region;
use Illuminate\Http\Request;

class NearbyController extends Controller
{
    public function index(Request $r)
    {
        $regions = Region::orderBy('name')->get();
        $products = collect();

        if ($r->filled('region')) {
            $from = Region::findOrFail($r->region);

            $products = Product::with('fisher.user', 'fisher.region')
                ->where('stock_kg', '>', 0)
                ->get()
                ->map(function ($p) use ($from) {
                    $to = $p->fisher->region;
                    $p->distance_km = self::haversine(
                        (float) $from->latitude, (float) $from->longitude,
                        (float) $to->latitude, (float) $to->longitude
                    );
                    return $p;
                })
                ->sortBy('distance_km')
                ->values();
        }

        return view('nearby', compact('regions', 'products'));
    }

    private static function haversine(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $r = 6371; // radius bumi (km)
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;
        return 2 * $r * asin(sqrt($a));
    }
}