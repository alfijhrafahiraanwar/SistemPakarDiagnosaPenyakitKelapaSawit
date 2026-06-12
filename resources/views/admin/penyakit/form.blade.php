@extends('layouts.app')

@section('content')

<div class="admin-page-head">
    <div>
        <p class="profile-label">Kelola Penyakit</p>
        <h1>{{ $penyakit ? 'Edit Penyakit' : 'Tambah Penyakit' }}</h1>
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
    <form method="POST" action="{{ $penyakit ? '/admin/penyakit/' . $penyakit->id_penyakit . '/edit' : '/admin/penyakit' }}" class="form-stack" enctype="multipart/form-data">
        @csrf

        <div>
            <label>ID Penyakit</label>
            <input class="form-control" type="text" name="id_penyakit" value="{{ old('id_penyakit', $penyakit?->id_penyakit) }}" {{ $penyakit ? 'readonly' : '' }} required>
        </div>

        <div>
            <label>Nama Penyakit</label>
            <input class="form-control" type="text" name="nama_penyakit" value="{{ old('nama_penyakit', $penyakit?->nama_penyakit) }}" required>
        </div>

        <div>
            <label>Deskripsi</label>
            <textarea class="form-control" name="deskripsi" rows="4">{{ old('deskripsi', $penyakit?->deskripsi) }}</textarea>
        </div>

        <div>
            <label>Gambar Penyakit</label>
            <input class="form-control" type="file" name="gambar" accept="image/png,image/jpeg,image/webp">
            @if($penyakit?->gambar)
                <div class="form-image-preview">
                    <img src="{{ asset('images/' . $penyakit->gambar) }}" alt="Gambar {{ $penyakit->nama_penyakit }}">
                    <span>Gambar saat ini</span>
                </div>
            @endif
        </div>

        <div>
            <label>Solusi</label>
            <textarea class="form-control" name="solusi" rows="5" required>{{ old('solusi', $penyakit?->solusi) }}</textarea>
        </div>

        <div class="button-row">
            <button type="submit" class="btn">Simpan</button>
            <a href="/admin/penyakit" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection
