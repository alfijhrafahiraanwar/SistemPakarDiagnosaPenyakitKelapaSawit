@extends('layouts.app')

@section('content')

<section class="page-section">
    <h1 class="page-title">Edit Profil</h1>
    <p class="page-subtitle">Perbarui data akun. Kolom password dapat dikosongkan jika tidak ingin mengganti password.</p>

    @if($errors->any())
        <div class="error-note">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div class="card panel">
        <form method="POST" action="/profil/edit" class="form-stack">
            @csrf

            <div>
                <label for="name">Nama</label>
                <input class="form-control" id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div>
                <label for="email">Email</label>
                <input class="form-control" id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>

            <div>
                <label for="password">Password Baru</label>
                <input class="form-control" id="password" type="password" name="password">
                <p class="status-note">Kosongkan jika tidak ingin mengganti password.</p>
            </div>

            <div>
                <label for="password_confirmation">Konfirmasi Password Baru</label>
                <input class="form-control" id="password_confirmation" type="password" name="password_confirmation">
            </div>

            <div class="button-row">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="/akun" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</section>

@endsection
