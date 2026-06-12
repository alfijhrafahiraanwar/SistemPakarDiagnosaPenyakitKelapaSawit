@extends('layouts.app')

@section('content')

<section class="page-section auth-section">
    <h1 class="page-title">Daftar Akun</h1>
    <p class="page-subtitle">Buat akun agar setiap hasil konsultasi dapat tersimpan sebagai riwayat pribadi.</p>

    @if($errors->any())
        <div class="error-note">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card panel auth-card">
        <div class="auth-card-head">
            <h2>Buat Akun Baru</h2>
            <p>Isi data berikut agar riwayat konsultasi tersimpan otomatis.</p>
        </div>

        <form method="POST" action="/register" class="form-stack">
            @csrf

            <div>
                <label for="name">Nama</label>
                <input class="form-control" id="name" type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div>
                <label for="email">Email</label>
                <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div>
                <label for="password">Password</label>
                <input class="form-control" id="password" type="password" name="password" required>
            </div>

            <div>
                <label for="password_confirmation">Konfirmasi Password</label>
                <input class="form-control" id="password_confirmation" type="password" name="password_confirmation" required>
            </div>

            <div class="button-row auth-actions">
                <button type="submit" class="btn">Daftar</button>
                <a href="/login" class="btn btn-secondary">Sudah Punya Akun</a>
            </div>
        </form>
    </div>
</section>

@endsection
