@extends('layout')
@section('content')
<form method="POST" action="{{ route('login') }}" class="card" style="max-width:420px;margin:auto">
  @csrf
  <h2>Masuk Nelayan</h2>
  <label>Email</label><input name="email" value="{{ old('email') }}">
  <label>Password</label><input type="password" name="password">
  <button>Masuk</button>
  <p style="font-size:13px;color:#64748b">Akun uji: slamet@test.com / password</p>
</form>
@endsection
