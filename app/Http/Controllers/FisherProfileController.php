<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FisherProfileController extends Controller
{
    public function edit()
    {
        return view('fisher-profile', [
            'fisher'  => Auth::user()->fisher->load('region'),
            'regions' => Region::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'      => 'required|string|max:100',
            'region_id' => 'required|exists:regions,id',
            'boat_name' => 'required|string|max:100',
            'tpi_name'  => 'required|string|max:100',
            'phone'     => 'required|string|max:20',
        ]);

        $user->update(['name' => $data['name']]);

        $user->fisher->update([
            'region_id' => $data['region_id'],
            'boat_name' => $data['boat_name'],
            'tpi_name'  => $data['tpi_name'],
            'phone'     => $data['phone'],
        ]);

        return redirect()
            ->route('fisher.profile.edit')
            ->with('ok', 'Profil diperbarui.');
    }
}