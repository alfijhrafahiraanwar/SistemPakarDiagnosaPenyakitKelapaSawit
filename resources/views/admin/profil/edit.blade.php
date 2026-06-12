@extends('layouts.app')

@section('content')

<div class="admin-page-head">
    <div>
        <p class="profile-label">Akun</p>
        <h1>Edit Profil Admin</h1>
    </div>
</div>

@if($errors->any())
    <div class="error-note">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card admin-form-card">
    <form method="POST" action="/admin/profil/edit" class="form-stack">
        @csrf

        <div>
            <label>Nama</label>
            <input class="form-control" type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div>
            <label>Email</label>
            <input class="form-control" type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <div>
            <label>Password Baru</label>
            <input class="form-control" type="password" name="password">
            <small>Kosongkan jika tidak ingin mengganti password.</small>
        </div>

        <div>
            <label>Konfirmasi Password Baru</label>
            <input class="form-control" type="password" name="password_confirmation">
        </div>

        <div class="button-row">
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="/admin/profil" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection
