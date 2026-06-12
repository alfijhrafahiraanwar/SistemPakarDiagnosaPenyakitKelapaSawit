@extends('layouts.app')

@section('content')

<div class="admin-page-head">
    <div>
        <p class="profile-label">Kelola Data</p>
        <h1>Data Rule</h1>
    </div>
    <div class="admin-page-actions">
        <a href="/admin/rule/create" class="btn btn-icon-only" aria-label="Tambah rule" title="Tambah Rule">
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
                <th>ID Rule</th>
                <th>Penyakit</th>
                <th>Gejala</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $d)
                @php
                    $detail = \App\Models\DetailRule::join('gejala', 'detail_rule.id_gejala', '=', 'gejala.id_gejala')
                        ->where('detail_rule.id_rule', $d->id_rule)
                        ->orderBy('gejala.id_gejala')
                        ->get();
                @endphp
                <tr>
                    <td><span class="table-code">R{{ $d->id_rule }}</span></td>
                    <td><strong>{{ $d->nama_penyakit }}</strong></td>
                    <td>
                        <div class="tag-list">
                            @foreach($detail as $g)
                                <span>{{ $g->id_gejala }} - {{ $g->nama_gejala }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td class="table-actions">
                        <a href="/admin/rule/{{ $d->id_rule }}/edit" class="icon-btn" aria-label="Edit rule" title="Edit">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                        </a>
                        <form method="POST" action="/admin/rule/{{ $d->id_rule }}/delete" class="inline-form">
                            @csrf
                            <button type="submit" class="icon-btn icon-btn-danger" aria-label="Hapus rule" title="Hapus" onclick="return confirm('Hapus rule ini?')">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data rule.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
</div>

@endsection
