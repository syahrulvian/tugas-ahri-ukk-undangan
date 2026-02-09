@extends('dashboard.template')

@section('title', 'Data Staf')

@section('content')

<style>
    :root {
        --color-gold: #c5a059;
        --color-gold-dark: #96743d;
        --color-gold-light: #fdfaf3;
    }

    /* Stat Cards tetap sama */
    .stat-card {
        border: none;
        border-radius: 16px;
        transition: all 0.3s ease;
        background: white;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .icon-gold { background: #fdf6e9; color: var(--color-gold); }
    .icon-danger { background: #ffebee; color: #d32f2f; }
    .icon-success { background: #e8f5e9; color: #2e7d32; }
    .icon-info { background: #e1f5fe; color: #0277bd; }

    /* --- PERUBAHAN CARD MENJADI MENYAMPING --- */
    .user-card-horizontal {
        border: none;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: white;
        overflow: hidden;
        display: flex; /* Membuat isi card menyamping */
        flex-direction: row;
        height: 100%;
    }

    .user-card-horizontal:hover {
        transform: translateX(5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .user-card-side-icon {
        width: 80px; /* Lebar bagian warna/icon di samping */
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
        font-weight: bold;
        flex-shrink: 0;
    }

    .role-admin { background: linear-gradient(180deg, #d32f2f 0%, #b71c1c 100%); }
    .role-staff { background: linear-gradient(180deg, #1976d2 0%, #0d47a1 100%); }
    .role-tamu { background: linear-gradient(180deg, var(--color-gold) 0%, var(--color-gold-dark) 100%); }

    .badge-admin { background-color: #ffebee; color: #d32f2f; }
    .badge-staff { background-color: #e1f5fe; color: #0277bd; }
    .badge-tamu { background-color: #fdf6e9; color: var(--color-gold-dark); }

    .filter-section {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 30px;
    }
</style>

<div class="container-fluid">
    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12 text-between d-flex justify-content-between align-items-center">
            <div>
                <h3 class="fw-bold mb-1">
                    <i class="bi bi-people-fill me-2" style="color: var(--color-gold);"></i> Data Staf & Pengguna
                </h3>
                <p class="text-muted mb-0">Kelola data admin, staff, dan tamu dalam sistem</p>
            </div>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="row g-3 mb-4">
        {{-- Stat items tetap menggunakan col-lg-3 agar sejajar ke samping --}}
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-0 fw-semibold">Total Pengguna</p>
                            <h4 class="fw-bold mb-0">{{ $totalUsers }}</h4>
                        </div>
                        <div class="stat-icon icon-gold">
                            <i class="bi bi-people-fill"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-0 fw-semibold">Admin</p>
                            <h4 class="fw-bold mb-0 text-danger">{{ $adminCount }}</h4>
                        </div>
                        <div class="stat-icon icon-danger">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-0 fw-semibold">Staff</p>
                            <h4 class="fw-bold mb-0 text-primary">{{ $staffCount }}</h4>
                        </div>
                        <div class="stat-icon icon-info">
                            <i class="bi bi-person-badge"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card shadow-sm h-100">
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-0 fw-semibold">Tamu</p>
                            <h4 class="fw-bold mb-0" style="color: var(--color-gold);">{{ $tamuCount }}</h4>
                        </div>
                        <div class="stat-icon icon-gold">
                            <i class="bi bi-person"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Search --}}
    <div class="filter-section shadow-sm">
        <form method="GET" action="{{ route('dashboard.datastaf') }}" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Cari Nama atau Email..." value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-4">
                <select name="role" class="form-select">
                    <option value="">-- Semua Role --</option>
                    <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="staff" {{ $role === 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="tamu" {{ $role === 'tamu' ? 'selected' : '' }}>Tamu</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <a href="{{ route('dashboard.datastaf') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Users List (Horizontal Cards) --}}
    <div class="row g-3">
        @forelse($users as $user)
        <div class="col-xl-4 col-md-6">
            <div class="card user-card-horizontal shadow-sm">
                <div class="user-card-side-icon role-{{ $user->role }}">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="card-body p-3 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h6 class="fw-bold text-dark mb-0 text-truncate" style="max-width: 150px;">{{ $user->name }}</h6>
                            <span class="badge badge-{{ $user->role }} small" style="font-size: 0.7rem;">
                                {{ strtoupper($user->role) }}
                            </span>
                        </div>
                        <p class="text-muted small mb-0 text-truncate" data-user-email="{{ $user->id }}">{{ $user->email }}</p>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ route('dashboard.user.edit', $user->id) }}" class="btn btn-sm btn-primary flex-grow-1" title="Edit data {{ $user->name }}">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        @if($user->role === 'tamu')
                        <button type="button" class="btn btn-sm btn-success promote-btn" data-id="{{ $user->id }}" data-name="{{ $user->name }}" data-email="{{ $user->email }}" title="Angkat menjadi Staff">
                            <i class="bi bi-arrow-up-circle"></i>
                        </button>
                        @endif
                        <button type="button" class="btn btn-sm btn-light border text-danger delete-btn" data-id="{{ $user->id }}" data-name="{{ $user->name }}" title="Hapus {{ $user->name }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <div class="text-muted">
                <i class="bi bi-inbox display-4"></i>
                <p class="mt-2">Tidak ada data pengguna ditemukan</p>
            </div>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($users->hasPages())
    <div class="mt-4">
        {{ $users->appends(request()->query())->links() }}
    </div>
    @endif
</div>

{{-- Script SweetAlert tetap sama --}}
<script>
    // CSRF Token untuk request AJAX
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const userId = this.dataset.id;
            const userName = this.dataset.name;

            Swal.fire({
                title: 'Hapus Pengguna?',
                html: `Anda akan menghapus pengguna <strong>${userName}</strong>.<br>Data ini tidak dapat dikembalikan!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d32f2f',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                didOpen: () => {
                    Swal.showLoading();
                    // Matikan loading setelah dialog terbuka
                    setTimeout(() => Swal.hideLoading(), 100);
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Kirim DELETE request
                    fetch(`/dashboard/admin/user/${userId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: data.message || 'Pengguna berhasil dihapus.',
                                icon: 'success',
                                didClose: () => {
                                    // Reload halaman setelah close
                                    window.location.reload();
                                }
                            });
                        } else {
                            Swal.fire('Error!', data.message || 'Gagal menghapus pengguna.', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        Swal.fire('Error!', 'Terjadi kesalahan saat menghapus pengguna.', 'error');
                    });
                }
            });
        });
    });

    // Promote to Staff Handler
    document.querySelectorAll('.promote-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const userId = this.dataset.id;
            const userName = this.dataset.name;
            const userEmail = this.dataset.email;

            Swal.fire({
                title: 'Angkat ke Staff?',
                html: `<strong>${userName}</strong> akan dinaikkan menjadi <strong>Staff</strong>.`,
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#2e7d32',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Angkat!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        html: 'Mohon tunggu sebentar',
                        icon: 'info',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Update role ke staff
                    fetch(`/dashboard/admin/user/${userId}`, {
                        method: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            name: userName,
                            email: userEmail,
                            role: 'staff'
                        })
                    })
                    .then(response => {
                        // Log response untuk debugging
                        console.log('Status:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Response data:', data);

                        if (data.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: `${userName} telah dinaikkan menjadi Staff.`,
                                icon: 'success',
                                didClose: () => {
                                    window.location.reload();
                                }
                            });
                        } else {
                            Swal.fire('Error!', data.message || 'Gagal mengangkat pengguna.', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Fetch Error:', error);
                        Swal.fire('Error!', 'Terjadi kesalahan: ' + error.message, 'error');
                    });
                }
            });
        });
    });
</script>

@endsection

