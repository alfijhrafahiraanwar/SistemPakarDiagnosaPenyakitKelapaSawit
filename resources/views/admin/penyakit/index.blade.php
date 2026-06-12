@extends('layouts.app')

@section('content')

<div class="admin-page-head">
    <div>
        <p class="profile-label">Kelola Data</p>
        <h1>Data Penyakit</h1>
    </div>
    <div class="admin-page-actions">
        <a href="/admin/penyakit/create" class="btn btn-icon-only" aria-label="Tambah penyakit" title="Tambah Penyakit">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
        </a>
    </div>
</div>

@if(session('success'))
    <p class="success-note">{{ session('success') }}</p>
@endif

<div class="card">
    <div class="table-wrap">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Gambar</th>
                <th>Nama Penyakit</th>
                <th>Deskripsi</th>
                <th>Solusi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $d)
                <tr>
                    <td><span class="table-code">{{ $d->id_penyakit }}</span></td>
                    <td>
                        @if($d->gambar)
                            <img class="table-thumb" src="{{ asset('images/' . $d->gambar) }}" alt="Gambar {{ $d->nama_penyakit }}">
                        @else
                            <span class="table-empty">-</span>
                        @endif
                    </td>
                    <td><strong>{{ $d->nama_penyakit }}</strong></td>
                    <td class="table-long-text">{{ $d->deskripsi ?? 'Belum ada deskripsi.' }}</td>
                    <td class="table-long-text">{{ $d->solusi }}</td>
                    <td class="table-actions">
                        <a href="/admin/penyakit/{{ $d->id_penyakit }}/edit" class="icon-btn" aria-label="Edit penyakit" title="Edit">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                        </a>
                        <form method="POST" action="/admin/penyakit/{{ $d->id_penyakit }}/delete" class="inline-form">
                            @csrf
                            <button type="submit" class="icon-btn icon-btn-danger" aria-label="Hapus penyakit" title="Hapus" onclick="return confirm('Hapus data penyakit ini?')">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Belum ada data penyakit.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@endsection
