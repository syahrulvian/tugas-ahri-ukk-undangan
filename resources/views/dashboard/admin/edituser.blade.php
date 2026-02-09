@extends('dashboard.template')

@section('title', 'Edit User')

@section('content')

<style>
    :root {
        --color-gold: #c5a059;
        --color-gold-dark: #96743d;
        --color-gold-light: #fdfaf3;
    }

    .form-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--color-gold);
        box-shadow: 0 0 0 0.2rem rgba(197, 160, 89, 0.25);
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--color-gold) 0%, var(--color-gold-dark) 100%);
        border: none;
        color: white;
        font-weight: 600;
    }

    .btn-submit:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(197, 160, 89, 0.4);
    }

    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .badge-role {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .badge-admin {
        background-color: #ffebee;
        color: #d32f2f;
    }

    .badge-staff {
        background-color: #e1f5fe;
        color: #0277bd;
    }

    .badge-tamu {
        background-color: #fdf6e9;
        color: var(--color-gold-dark);
    }
</style>

<div class="container-fluid">
    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="fw-bold mb-1">
                        <i class="bi bi-pencil-square me-2" style="color: var(--color-gold);"></i>Edit User
                    </h3>
                    <p class="text-muted">Perbarui informasi pengguna</p>
                </div>
                <a href="{{ route('dashboard.datastaf') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card form-card">
                <div class="card-header bg-white border-bottom p-4">
                    <h5 class="fw-bold mb-0">Data Pengguna</h5>
                </div>

                <div class="card-body p-4">
                    {{-- User Info Badge --}}
                    <div class="mb-4 pb-4 border-bottom">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; color: var(--color-gold); font-size: 1.8rem; font-weight: bold;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <h6 class="mb-1">{{ $user->name }}</h6>
                                <p class="text-muted small mb-1">{{ $user->email }}</p>
                                <span class="badge-role badge-{{ $user->role }}">
                                    @if($user->role === 'admin')
                                        <i class="bi bi-shield-lock me-1"></i>Administrator
                                    @elseif($user->role === 'staff')
                                        <i class="bi bi-person-badge me-1"></i>Staff
                                    @else
                                        <i class="bi bi-person me-1"></i>Tamu
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Form --}}
                    <form action="{{ route('dashboard.user.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Nama --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="bi bi-person me-2" style="color: var(--color-gold);"></i>Nama Lengkap
                            </label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="bi bi-envelope me-2" style="color: var(--color-gold);"></i>Email
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Role --}}
                        <div class="mb-3">
                            <label for="role" class="form-label">
                                <i class="bi bi-shield-check me-2" style="color: var(--color-gold);"></i>Role/Peran
                            </label>
                            <select class="form-select @error('role') is-invalid @enderror"
                                    id="role" name="role" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                                    Administrator
                                </option>
                                <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>
                                    Staff
                                </option>
                                <option value="tamu" {{ old('role', $user->role) === 'tamu' ? 'selected' : '' }}>
                                    Tamu
                                </option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div class="mb-4">
                            <label for="password" class="form-label">
                                <i class="bi bi-key me-2" style="color: var(--color-gold);"></i>Password <small class="text-muted">(Kosongkan jika tidak ingin mengubah)</small>
                            </label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror"
                                   id="password" name="password" placeholder="Biarkan kosong untuk tidak mengubah password">
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-submit flex-grow-1">
                                <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
                            </button>
                            <a href="{{ route('dashboard.datastaf') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
