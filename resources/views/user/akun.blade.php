@extends('layouts.app')

@section('content')

<section class="page-section">
    <h1 class="page-title">Profil</h1>
    <p class="page-subtitle">Kelola informasi akun dan pantau jumlah konsultasi yang telah tersimpan.</p>

    @if(session('success'))
        <p class="success-note">{{ session('success') }}</p>
    @endif

    <div class="card profile-card">
        <div class="profile-header">
            <form method="POST" action="/logout" class="profile-logout-form">
                @csrf
                <button type="submit" class="btn profile-logout" aria-label="Logout" title="Logout">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M10 17l5-5-5-5"></path>
                        <path d="M15 12H3"></path>
                        <path d="M21 19V5a2 2 0 0 0-2-2h-6"></path>
                    </svg>
                </button>
            </form>
            <div class="profile-avatar" aria-hidden="true">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="profile-heading">
                <p class="profile-label">Akun Pengguna</p>
                <h2>{{ $user->name }}</h2>
                <p>{{ $user->email }}</p>
            </div>
        </div>

        <div class="profile-summary">
            <div class="profile-stat">
                <span>{{ $jumlahRiwayat }}</span>
                <p>Riwayat Konsultasi</p>
            </div>
            <div class="profile-stat">
                <span>{{ $user->created_at->format('d/m/Y') }}</span>
                <p>Tanggal Bergabung</p>
            </div>
        </div>

        <div class="profile-details">
            <div class="profile-detail">
                <span>Nama Lengkap</span>
                <strong>{{ $user->name }}</strong>
            </div>
            <div class="profile-detail">
                <span>Email</span>
                <strong>{{ $user->email }}</strong>
            </div>
            <div class="profile-detail">
                <span>Akun Dibuat</span>
                <strong>{{ $user->created_at->format('d/m/Y H:i') }}</strong>
            </div>
        </div>

        <div class="button-row profile-actions">
            <a href="/profil/edit" class="btn">Edit Profil</a>
        </div>
    </div>
</section>

@endsection
