<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Region;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $r)
    {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (Auth::attempt($cred)) {
            $r->session()->regenerate();
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect('/');
    }
    public function showRegister()
{
    return view('register', [
        'regions' => Region::orderBy('name')->get(),
    ]);
}

    public function register(Request $r)
{
    $data = $r->validate([
        'name'      => 'required|string|max:100',
        'email'     => 'required|email|unique:users,email',
        'password'  => 'required|min:8|confirmed',
        'region_id' => 'required|exists:regions,id',
        'boat_name' => 'required|string|max:100',
        'tpi_name'  => 'required|string|max:100',
        'phone'     => 'required|string|max:20',
    ]);

    // User dan profil nelayan harus tersimpan bersama, atau tidak sama sekali.
    $user = DB::transaction(function () use ($data) {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $user->fisher()->create([
            'region_id' => $data['region_id'],
            'boat_name' => $data['boat_name'],
            'tpi_name'  => $data['tpi_name'],
            'phone'     => $data['phone'],
        ]);

        return $user;
    });

    Auth::login($user);
    $r->session()->regenerate();

    return redirect()->route('dashboard');
}
}
