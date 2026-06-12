@extends('layouts.app')

@section('content')

<div class="admin-page-head">
    <div>
        <p class="profile-label">Kelola Rule</p>
        <h1>{{ $rule ? 'Edit Rule' : 'Tambah Rule' }}</h1>
    </div>
</div>

@if($errors->any())
    <div class="error-note">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card admin-form-card admin-form-wide">
    <form method="POST" action="{{ $rule ? '/admin/rule/' . $rule->id_rule . '/edit' : '/admin/rule' }}" class="form-stack">
        @csrf

        <div>
            <label>Penyakit</label>
            <select class="form-control" name="id_penyakit" required>
                <option value="">Pilih Penyakit</option>
                @foreach($penyakit as $p)
                    <option value="{{ $p->id_penyakit }}" {{ old('id_penyakit', $rule?->id_penyakit) === $p->id_penyakit ? 'selected' : '' }}>
                        {{ $p->id_penyakit }} - {{ $p->nama_penyakit }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Gejala Rule</label>
            <div class="check-grid admin-check-grid">
                @foreach($gejala as $g)
                <label class="check-item">
                    <input
                        type="checkbox"
                        name="gejala[]"
                        value="{{ $g->id_gejala }}"
                        {{ in_array($g->id_gejala, old('gejala', $gejalaTerpilih)) ? 'checked' : '' }}
                    >
                    <span class="check-box" aria-hidden="true"></span>
                    <span>{{ $g->id_gejala }} - {{ $g->nama_gejala }}</span>
                </label>
                @endforeach
            </div>
        </div>

        <div class="button-row">
            <button type="submit" class="btn">Simpan</button>
            <a href="/admin/rule" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection
