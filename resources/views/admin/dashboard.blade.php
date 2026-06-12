@extends('layouts.app')

@section('content')

@php
    $stats = [
        ['label' => 'Data Penyakit', 'value' => $jumlahPenyakit, 'class' => 'chart-disease', 'note' => 'Basis penyakit'],
        ['label' => 'Data Gejala', 'value' => $jumlahGejala, 'class' => 'chart-symptom', 'note' => 'Gejala aktif'],
        ['label' => 'Data Rule', 'value' => $jumlahRule, 'class' => 'chart-rule', 'note' => 'Aturan diagnosa'],
        ['label' => 'Riwayat Konsultasi', 'value' => $jumlahRiwayat, 'class' => 'chart-history', 'note' => 'Total konsultasi'],
        ['label' => 'User Terdaftar', 'value' => $jumlahUser, 'class' => 'chart-user', 'note' => 'Akun pengguna'],
    ];
    $maxValue = max(array_column($stats, 'value')) ?: 1;
@endphp

<div class="admin-page-head">
    <div>
        <p class="profile-label">Dashboard</p>
        <h1>Beranda Admin</h1>
    </div>
</div>

<div class="admin-stat-grid">
    @foreach($stats as $stat)
        <div class="admin-stat-card {{ $stat['class'] }}">
            <p>{{ $stat['label'] }}</p>
            <span>{{ $stat['value'] }}</span>
            <small>{{ $stat['note'] }}</small>
        </div>
    @endforeach
</div>

<div class="card admin-chart-card">
    <div class="admin-card-head">
        <div>
            <h3>Ringkasan Data</h3>
            <p>Perbandingan jumlah data yang tersimpan di sistem.</p>
        </div>
    </div>

    <div class="admin-chart" aria-label="Chart ringkasan data">
        @foreach($stats as $stat)
            @php
                $height = max(10, round(($stat['value'] / $maxValue) * 100));
            @endphp
            <div class="chart-item">
                <div class="chart-bar-shell">
                    <div class="chart-bar {{ $stat['class'] }}" style="height: {{ $height }}%; animation-delay: {{ $loop->index * 90 }}ms;">
                        <span>{{ $stat['value'] }}</span>
                    </div>
                </div>
                <strong>{{ $stat['label'] }}</strong>
            </div>
        @endforeach
    </div>
</div>

@endsection
