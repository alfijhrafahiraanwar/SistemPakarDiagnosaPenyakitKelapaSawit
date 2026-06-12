@extends('layouts.app')

@section('content')

<section class="page-section">
    <h1 class="page-title">Detail Riwayat</h1>
    <p class="page-subtitle">Ringkasan hasil konsultasi yang pernah tersimpan pada akun Anda.</p>

    <div class="card panel-wide">
        <div class="history-summary">
            <div class="history-stat">
                <span>{{ $data->created_at->format('d/m/Y') }}</span>
                <p>Tanggal Konsultasi</p>
            </div>
            <div class="history-stat">
                <span>{{ $data->created_at->format('H:i') }}</span>
                <p>Waktu Konsultasi</p>
            </div>
            <div class="history-stat">
                <span>{{ $gejala->count() }}</span>
                <p>Gejala Dipilih</p>
            </div>
            <div class="history-stat">
                <span>{{ $persentase ?? '-' }}</span>
                <p>Tingkat Kecocokan</p>
            </div>
        </div>

        <div class="result-grid">
            <div class="result-label">Tanggal</div>
            <div class="result-value">{{ $data->created_at->format('d/m/Y H:i') }}</div>

            <div class="result-label">Nama</div>
            <div class="result-value">{{ $data->nama }}</div>

            <div class="result-label">Penyakit</div>
            <div class="result-value">{{ $data->penyakit }}</div>

            <div class="result-label">Status</div>
            <div class="result-value">{{ $statusHasil }}</div>

            <div class="result-label">Gejala</div>
            <div class="result-value">
                <ul class="compact-list">
                    @foreach($gejala as $g)
                        <li>{{ $g }}</li>
                    @endforeach
                </ul>
            </div>

            @if($penyakitDetail)
                <div class="result-label">Deskripsi Penyakit</div>
                <div class="result-value">{{ $penyakitDetail->deskripsi ?? 'Deskripsi penyakit belum tersedia.' }}</div>

                <div class="result-label">Solusi</div>
                <div class="result-value">{{ $penyakitDetail->solusi ?? 'Solusi penanganan belum tersedia.' }}</div>
            @endif
        </div>

        <div class="button-row">
            <a href="/riwayat" class="btn btn-secondary">Kembali</a>
            <a href="/konsultasi" class="btn">Konsultasi Baru</a>
        </div>
    </div>
</section>

@endsection
