@extends('layouts.app')

@section('content')

<div class="admin-page-head">
    <div>
        <p class="profile-label">Aktivitas</p>
        <h1>Riwayat Semua User</h1>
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
                <th>No</th>
                <th>Tanggal</th>
                <th>User</th>
                <th>Email</th>
                <th>Penyakit</th>
                <th>Gejala</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $d)
                <tr>
                    <td><span class="table-code">{{ $index + 1 }}</span></td>
                    <td>{{ $d->created_at->format('d-m-Y H:i') }}</td>
                    <td><strong>{{ $d->nama_user ?? $d->nama ?? 'User' }}</strong></td>
                    <td>{{ $d->email ?? '-' }}</td>
                    <td>{{ $d->penyakit }}</td>
                    <td>
                        <div class="tag-list">
                            @foreach(explode(',', $d->gejala) as $g)
                                <span>{{ $g }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td class="table-actions">
                        <form method="POST" action="/admin/riwayat/{{ $d->id }}/delete" class="inline-form">
                            @csrf
                            <button type="submit" class="icon-btn icon-btn-danger" aria-label="Hapus riwayat" title="Hapus" onclick="return confirm('Hapus riwayat konsultasi ini?')">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada riwayat konsultasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@endsection
