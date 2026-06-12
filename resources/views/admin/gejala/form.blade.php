@extends('layouts.app')

@section('content')

<div class="admin-page-head">
    <div>
        <p class="profile-label">Kelola Gejala</p>
        <h1>{{ $gejala ? 'Edit Gejala' : 'Tambah Gejala' }}</h1>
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
    <form method="POST" action="{{ $gejala ? '/admin/gejala/' . $gejala->id_gejala . '/edit' : '/admin/gejala' }}" class="form-stack">
        @csrf

        <div>
            <label>ID Gejala</label>
            <input class="form-control" type="text" name="id_gejala" value="{{ old('id_gejala', $gejala?->id_gejala) }}" {{ $gejala ? 'readonly' : '' }} required>
        </div>

        <div>
            <label>Nama Gejala</label>
            <input class="form-control" type="text" name="nama_gejala" value="{{ old('nama_gejala', $gejala?->nama_gejala) }}" required>
        </div>

        <div class="button-row">
            <button type="submit" class="btn">Simpan</button>
            <a href="/admin/gejala" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection
