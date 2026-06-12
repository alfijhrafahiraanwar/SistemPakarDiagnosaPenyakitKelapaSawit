@extends('layouts.app')

@section('content')

<div class="admin-page-head">
    <div>
        <p class="profile-label">Admin</p>
        <h1>Manajemen User</h1>
    </div>
</div>

@if(session('success'))
    <p class="success-note">{{ session('success') }}</p>
@endif

@if(session('error'))
    <p class="error-note">{{ session('error') }}</p>
@endif

@if($errors->any())
    <div class="error-note">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card">
    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <strong>{{ $user->name }}</strong>
                            @if($user->id === Auth::id())
                                <span class="admin-badge admin-badge-soft">Anda</span>
                            @endif
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="admin-badge {{ $user->is_admin ? 'admin-badge-primary' : 'admin-badge-soft' }}">
                                {{ $user->is_admin ? 'Admin' : 'User' }}
                            </span>
                        </td>
                        <td>
                            <span class="admin-badge {{ $user->is_active ? 'admin-badge-success' : 'admin-badge-danger' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>{{ $user->created_at->format('d-m-Y H:i') }}</td>
                        <td class="table-actions user-actions">
                            <form method="POST" action="/admin/users/{{ $user->id }}/role" class="inline-form user-role-form">
                                @csrf
                                <select name="role" class="form-control" aria-label="Ubah role {{ $user->name }}" {{ $user->id === Auth::id() ? 'disabled' : '' }} onchange="this.form.submit()">
                                    <option value="user" {{ !$user->is_admin ? 'selected' : '' }}>User</option>
                                    <option value="admin" {{ $user->is_admin ? 'selected' : '' }}>Admin</option>
                                </select>
                            </form>

                            @if($user->is_active)
                                <form method="POST" action="/admin/users/{{ $user->id }}/status" class="inline-form">
                                    @csrf
                                    <input type="hidden" name="is_active" value="0">
                                    <button type="submit" class="icon-btn icon-btn-danger" aria-label="Nonaktifkan akun" title="Nonaktifkan" {{ $user->id === Auth::id() ? 'disabled' : '' }} onclick="return confirm('Nonaktifkan akun ini?')">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="/admin/users/{{ $user->id }}/status" class="inline-form">
                                    @csrf
                                    <input type="hidden" name="is_active" value="1">
                                    <button type="submit" class="icon-btn icon-btn-success" aria-label="Aktifkan akun" title="Aktifkan">
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
