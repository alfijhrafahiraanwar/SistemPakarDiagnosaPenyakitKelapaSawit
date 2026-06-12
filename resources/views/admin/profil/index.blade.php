@extends('layouts.app')

@section('content')

<div class="admin-page-head">
    <div>
        <p class="profile-label">Akun</p>
        <h1>Profil Admin</h1>
    </div>
</div>

@if(session('success'))
    <p class="success-note">{{ session('success') }}</p>
@endif

<div class="card profile-card admin-profile-card">
    <div class="profile-header">
        <form method="POST" action="/logout" class="profile-logout-form">
            @csrf
            <button type="submit" class="btn profile-logout" aria-label="Logout" title="Logout">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <path d="M16 17l5-5-5-5"/>
                    <path d="M21 12H9"/>
                </svg>
            </button>
        </form>
        <div class="profile-avatar" aria-hidden="true">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
        <div class="profile-heading">
            <p class="profile-label">Administrator</p>
            <h2>{{ $user->name }}</h2>
            <p>{{ $user->email }}</p>
        </div>
    </div>

    <div class="profile-summary">
        <div class="profile-stat">
            <span>Admin</span>
            <p>Status akun</p>
        </div>
        <div class="profile-stat">
            <span>{{ $user->created_at->format('d M Y') }}</span>
            <p>Tanggal akun dibuat</p>
        </div>
    </div>

    <div class="profile-details">
        <div class="profile-detail">
            <span>Nama</span>
            <strong>{{ $user->name }}</strong>
        </div>
        <div class="profile-detail">
            <span>Email</span>
            <strong>{{ $user->email }}</strong>
        </div>
        <div class="profile-detail">
            <span>Terakhir diperbarui</span>
            <strong>{{ $user->updated_at->format('d-m-Y H:i') }}</strong>
        </div>
    </div>

    <div class="button-row profile-actions">
        <a href="/admin/profil/edit" class="btn">Edit Profil</a>
    </div>
</div>

@endsection
