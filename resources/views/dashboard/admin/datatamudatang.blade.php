@extends('dashboard.template')

@section('title', 'Tamu Sudah Datang')

@section('content')

{{-- LIBRARY TAMBAHAN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    :root {
        --color-gold: #b88a44;
        --color-gold-dark: #8a6225;
        --color-gold-light: #f3e9d9;
        --subtle-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    /* 1. CUSTOM UTILITIES */
    .text-gold { color: var(--color-gold) !important; }
    .bg-gold-subtle { background-color: var(--color-gold-light) !important; color: var(--color-gold-dark) !important; }

    /* 2. CARD DESIGN */
    .card-custom {
        border: none !important;
        box-shadow: var(--subtle-shadow);
        border-radius: 16px !important;
        transition: all 0.3s ease;
    }
    .card-horizontal:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(184, 138, 68, 0.15) !important;
    }

    /* 3. AVATAR & ICONS */
    .avatar-circle {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, var(--color-gold), var(--color-gold-dark));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        border-radius: 12px; /* Menggunakan smooth corner */
        flex-shrink: 0;
    }

    .info-badge {
        font-size: 0.75rem;
        padding: 4px 12px;
        border-radius: 50px;
        font-weight: 500;
    }

    /* 4. FORM ELEMENTS */
    .form-control-custom {
        background-color: #f8f9fa;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 0.6rem 1rem;
    }
    .form-control-custom:focus {
        background-color: #fff;
        border-color: var(--color-gold);
        box-shadow: 0 0 0 0.2rem rgba(184, 138, 68, 0.1);
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-horizontal .row > div {
            margin-bottom: 10px;
            text-align: left !important;
        }
        .card-horizontal .justify-content-end {
            justify-content: flex-start !important;
        }
    }
</style>

<div class="container-fluid py-4">
    <div class="row g-4">

        {{-- SIDEBAR FILTER --}}
        <div class="col-lg-3">
            <div class="card card-custom sticky-top" style="top: 20px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold m-0"><i class="bi bi-funnel-fill text-gold me-2"></i> Filter Pencarian</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <form method="GET" action="">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Nama Tamu</label>
                            <input type="text" class="form-control form-control-custom"
                                   name="search" value="{{ request('search') }}" placeholder="Cari nama...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Kategori</label>
                            <select name="id_kategori" class="form-select form-control-custom" onchange="this.form.submit()">
                                <option value="">Semua Kategori</option>
                                @foreach($kategoriAcara as $kat)
                                    <option value="{{ $kat->id_kategori }}" {{ request('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-gold rounded-pill shadow-sm">Cari</button>
                            <a href="{{ route('dashboard.datatamudatang') }}" class="btn btn-light btn-sm rounded-pill">Reset Filter</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MAIN CONTENT --}}
        <div class="col-lg-9">
            {{-- Header Statis --}}
            <div class="card card-custom mb-3">
                <div class="card-body p-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h5 class="fw-bold m-0 text-dark">Daftar Kehadiran Tamu</h5>
                        <small class="text-muted">Menampilkan tamu yang sudah melakukan scan/registrasi</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="info-badge bg-gold-subtle">
                            <i class="bi bi-people-fill me-1"></i> {{ $tamu->total() }} Hadir
                        </span>
                        <a href="{{ route('dashboard.daftartamu') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>

            {{-- LIST TAMU --}}
            <div class="vstack gap-3">
                @forelse($tamu as $item)
                <div class="card card-custom card-horizontal">
                    <div class="card-body p-3">
                        <div class="row align-items-center g-3">
                            {{-- 1. Info Utama --}}
                            <div class="col-md-4 col-12 d-flex align-items-center gap-3">
                                <div class="avatar-circle">
                                    {{ strtoupper(substr($item->nama, 0, 1)) }}
                                </div>
                                <div class="overflow-hidden">
                                    <h6 class="mb-0 fw-bold text-dark text-truncate">{{ $item->nama }}</h6>
                                    <span class="badge rounded-pill bg-light text-muted border fw-normal" style="font-size: 0.7rem;">
                                        {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                    </span>
                                </div>
                            </div>

                            {{-- 2. Kontak --}}
                            <div class="col-md-3 col-12">
                                <div class="d-flex flex-column gap-1">
                                    <div class="d-flex align-items-center gap-2 small">
                                        <i class="bi bi-whatsapp text-success"></i>
                                        <span class="fw-medium text-dark">{{ $item->no_telp ?? '-' }}</span>
                                        @if($item->no_telp)
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->no_telp) }}" target="_blank" class="text-success ms-auto">
                                                <i class="bi bi-box-arrow-up-right"></i>
                                            </a>
                                        @endif
                                    </div>
                                    <div class="d-flex align-items-center gap-2 small text-muted">
                                        <i class="bi bi-envelope-at"></i>
                                        <span class="text-truncate">{{ $item->email }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- 3. Pax & Waktu --}}
                            <div class="col-md-2 col-6 text-md-center">
                                <div class="fw-bold text-dark mb-0">{{ $item->jumlah_tamu }} Orang</div>
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-calendar-event me-1"></i>{{ $item->updated_at->format('d/m/Y') }}
                                </div>
                                <div class="small text-muted">
                                    <i class="bi bi-clock-history me-1"></i>{{ $item->updated_at->format('H:i') }}
                                </div>
                            </div>

                            {{-- 4. QR & Aksi --}}
                            <div class="col-md-3 col-6 d-flex align-items-center justify-content-end gap-3">
                                <div class="position-relative group-qr">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=45x45&data={{ $item->barcode }}"
                                         alt="QR" class="rounded border p-1 bg-white shadow-sm" width="45">
                                </div>

                                <div class="btn-group shadow-sm rounded-3">
                                    <a href="{{ route('dashboard.tamu.edit', $item->id) }}" class="btn btn-sm btn-white text-gold border" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-white text-danger border btn-delete"
                                            data-route="{{ route('dashboard.tamu.destroy', $item->id) }}">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="card card-custom py-5 text-center border-dashed">
                    <div class="card-body">
                        <i class="bi bi-search text-muted" style="font-size: 3rem;"></i>
                        <p class="text-muted mt-3">Tidak ada data tamu yang cocok dengan pencarian Anda.</p>
                    </div>
                </div>
                @endforelse
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $tamu->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT DELETE --}}
<script>
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const deleteRoute = this.dataset.route;
            Swal.fire({
                title: 'Hapus Data?',
                text: "Tamu yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#b88a44',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus Sekarang',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(deleteRoute, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        Swal.fire({
                            title: 'Berhasil!',
                            text: data.message,
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => location.reload());
                    })
                    .catch(err => {
                        Swal.fire('Oops!', 'Terjadi kesalahan sistem.', 'error');
                    });
                }
            });
        });
    });
</script>
@endsection
