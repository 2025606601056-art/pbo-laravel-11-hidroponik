@extends('layouts.app')

@section('title', 'Login — HANJANI Hydroponics')

@section('content')
<div class="card" style="max-width: 440px; margin: 40px auto;">
    <h2>Masuk ke Sistem Hidroponik</h2>
    <p style="font-size:0.9rem; color:#475569; margin-bottom:16px;">
        Gunakan akun bawaan: <strong>admin@hanjanihydro.id</strong> (Admin) atau <strong>operator@hanjanihydro.id</strong> (User) — password: <strong>password123</strong>
    </p>

    <form action="{{ route('login.post') }}" method="POST">
        @csrf
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', 'admin@hanjanihydro.id') }}" required>

        <label for="password">Kata Sandi</label>
        <input id="password" type="password" name="password" value="password123" required>

        <button type="submit" class="btn" style="width:100%;">Login</button>
    </form>
</div>
@endsection