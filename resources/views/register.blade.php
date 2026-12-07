@extends('layout')

@section('content')
<div style="max-width:480px;margin:2rem auto;">
    <h1>Daftar Nelayan</h1>

    @if ($errors->any())
        <div style="background:#fdecea;padding:.75rem;margin-bottom:1rem;">
            <ul style="margin:0;padding-left:1.2rem;">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label>Nama lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Kata sandi</label>
        <input type="password" name="password" required>

        <label>Ulangi kata sandi</label>
        <input type="password" name="password_confirmation" required>

        <label>Wilayah</label>
        <select name="region_id" required>
            <option value="">Pilih wilayah</option>
            @foreach ($regions as $region)
                <option value="{{ $region->id }}" @selected(old('region_id') == $region->id)>
                    {{ $region->name }}
                </option>
            @endforeach
        </select>

        <label>Nama kapal</label>
        <input type="text" name="boat_name" value="{{ old('boat_name') }}" required>

        <label>Nama TPI</label>
        <input type="text" name="tpi_name" value="{{ old('tpi_name') }}" required>

        <label>No. HP</label>
        <input type="text" name="phone" value="{{ old('phone') }}" required>

        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection