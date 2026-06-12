@extends('layouts.app')

@section('content')

<section class="page-section auth-section">
    <h1 class="page-title">Login</h1>
    <p class="page-subtitle">Masuk untuk menyimpan riwayat konsultasi dan melihat kembali hasil diagnosis sebelumnya.</p>

    @if(session('error'))
        <p class="error-note">{{ session('error') }}</p>
    @endif

    @if(session('info'))
        <p class="info-note">{{ session('info') }}</p>
    @endif

    @if($errors->any())
        <div class="error-note">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card panel auth-card">
        <div class="auth-card-head">
            <h2>Selamat Datang</h2>
            <p>Masukkan email dan password untuk melanjutkan konsultasi.</p>
        </div>

        <form method="POST" action="/login" class="form-stack">
            @csrf

            <div>
                <label for="email">Email</label>
                <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div>
                <label for="password">Password</label>
                <input class="form-control" id="password" type="password" name="password" required>
            </div>

            <div class="button-row auth-actions">
                <button type="submit" class="btn">Login</button>
                <a href="/register" class="btn btn-secondary">Daftar Akun</a>
            </div>
        </form>
    </div>
</section>

@endsection
