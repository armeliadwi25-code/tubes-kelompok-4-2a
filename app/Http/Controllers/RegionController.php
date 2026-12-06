<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\Request;

class RegionController extends Controller
{
    public function index()
    {
        $regions = Region::withCount(['fishers', 'buyers'])->orderBy('name')->get();

        return view('regions.index', compact('regions'));
    }

    public function create()
    {
        return view('regions.form', ['region' => new Region()]);
    }

    public function store(Request $request)
    {
        Region::create($this->validated($request));

        return redirect()->route('nelayan.wilayah.index')->with('ok', 'Wilayah ditambahkan.');
    }

    public function edit(Region $region)
    {
        return view('regions.form', compact('region'));
    }

    public function update(Request $request, Region $region)
    {
        $region->update($this->validated($request, $region));

        return redirect()->route('nelayan.wilayah.index')->with('ok', 'Wilayah diperbarui.');
    }

    public function destroy(Region $region)
    {
        // region_id dipakai sebagai foreign key, jadi cek dulu sebelum menghapus
        if ($region->fishers()->exists() || $region->buyers()->exists() || $region->priceReferences()->exists()) {
            return back()->withErrors([
                'region' => "Wilayah {$region->name} masih dipakai nelayan, pembeli, atau harga tengkulak sehingga tidak bisa dihapus.",
            ]);
        }

        $region->delete();

        return back()->with('ok', 'Wilayah dihapus.');
    }

    private function validated(Request $request, ?Region $region = null): array
    {
        return $request->validate([
            'name' => 'required|string|max:100|unique:regions,name' . ($region ? ',' . $region->id : ''),
            'province' => 'required|string|max:100',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);
    }
}