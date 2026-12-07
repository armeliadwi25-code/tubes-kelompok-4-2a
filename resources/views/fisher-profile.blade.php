@extends('layout')

@section('content')
<div style="max-width:480px;margin:2rem auto;">
    <h1>Profil dan TPI Saya</h1>

    @if (session('ok'))
        <div style="background:#e5f4e4;padding:.75rem;margin-bottom:1rem;">{{ session('ok') }}</div>
    @endif

    @if ($errors->any())
        <div style="background:#fdecea;padding:.75rem;margin-bottom:1rem;">
            <ul style="margin:0;padding-left:1.2rem;">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('fisher.profile.update') }}">
        @csrf
        @method('PUT')

        <label>Nama lengkap</label>
        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required>

        <label>Email (tidak bisa diubah)</label>
        <input type="email" value="{{ auth()->user()->email }}" disabled>

        <label>Wilayah</label>
        <select name="region_id" required>
            @foreach ($regions as $region)
                <option value="{{ $region->id }}"
                    @selected(old('region_id', $fisher->region_id) == $region->id)>
                    {{ $region->name }}
                </option>
            @endforeach
        </select>

        <label>Nama kapal</label>
        <input type="text" name="boat_name" value="{{ old('boat_name', $fisher->boat_name) }}" required>

        <label>Nama TPI</label>
        <input type="text" name="tpi_name" value="{{ old('tpi_name', $fisher->tpi_name) }}" required>

        <label>No. HP</label>
        <input type="text" name="phone" value="{{ old('phone', $fisher->phone) }}" required>

        <button type="submit">Simpan</button>
    </form>
</div>
@endsection