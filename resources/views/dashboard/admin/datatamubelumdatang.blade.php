@extends('dashboard.template')

@section('title', 'Tamu Belum Datang')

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

    .avatar-circle {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #6c757d, #495057); /* Warna abu untuk yang belum datang */
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        border-radius: 12px;
        flex-shrink: 0;
    }

    .form-control-custom {
        background-color: #f8f9fa;
        border: 1px solid #eee;
        border-radius: 10px;
        padding: 0.6rem 1rem;
    }

    /* Status Badge */
    .status-badge {
        font-size: 0.7rem;
        padding: 4px 10px;
        border-radius: 50px;
        background-color: rgba(255, 193, 7, 0.1);
        color: #ffc107;
        border: 1px solid rgba(255, 193, 7, 0.2);
    }
</style>

<div class="container-fluid py-4">
    <div class="row g-4">

        {{-- SIDEBAR FILTER --}}
        <div class="col-lg-3">
            <div class="card card-custom sticky-top" style="top: 20px;">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h6 class="fw-bold m-0"><i class="bi bi-funnel-fill text-gold me-2"></i> Filter Tamu</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <form method="GET">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Cari Nama</label>
                            <input type="text" class="form-control form-control-custom"
                                   name="search" value="{{ request('search') }}" placeholder="Ketik nama...">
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
                            <button type="submit" class="btn btn-gold rounded-pill shadow-sm">Terapkan</button>
                            <a href="{{ route('dashboard.datatamubelumdatang') }}" class="btn btn-light btn-sm rounded-pill border">Reset</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- MAIN CONTENT --}}
        <div class="col-lg-9">
            {{-- Header --}}
            <div class="card card-custom mb-3">
                <div class="card-body p-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div>
                        <h5 class="fw-bold m-0 text-dark">Tamu Belum Datang</h5>
                        <small class="text-muted">Daftar tamu yang belum melakukan check-in</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="status-badge">
                            <i class="bi bi-clock-history me-1"></i> {{ $tamu->total() }} Menunggu
                        </span>
                        <a href="{{ route('dashboard.daftartamu') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>

            {{-- LIST TAMU MENYAMPING --}}
            <div class="vstack gap-3">
                @forelse($tamu as $item)
                <div class="card card-custom card-horizontal">
                    <div class="card-body p-3">
                        <div class="row align-items-center g-3">

                            {{-- 1. Identitas --}}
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
                                                <i class="bi bi-chat-dots-fill"></i>
                                            </a>
                                        @endif
                                    </div>
                                    <div class="d-flex align-items-center gap-2 small text-muted">
                                        <i class="bi bi-envelope"></i>
                                        <span class="text-truncate" style="max-width: 140px;">{{ $item->email }}</span>
                                    </div>
                                </div>
                            </div>

                            {{-- 3. Pax --}}
                            <div class="col-md-2 col-6 text-md-center">
                                <div class="fw-bold text-dark mb-0">{{ $item->jumlah_tamu }} Orang</div>
                                <div class="small text-muted text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">Kapasitas</div>
                            </div>

                            {{-- 4. QR & Aksi --}}
                            <div class="col-md-3 col-6 d-flex align-items-center justify-content-end gap-3">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=45x45&data={{ $item->barcode }}"
                                     alt="QR" class="rounded border p-1 bg-white" width="45">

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
                        <img src="https://illustrations.popsy.co/amber/checklist.svg" alt="Empty" style="width: 120px;" class="mb-3">
                        <h6 class="fw-bold text-dark">Data Tidak Ditemukan</h6>
                        <p class="text-muted small">Semua tamu mungkin sudah hadir atau filter tidak cocok.</p>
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
                title: 'Hapus Tamu?',
                text: "Data ini akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#b88a44',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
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
                        Swal.fire('Terhapus!', data.message, 'success').then(() => location.reload());
                    });
                }
            });
        });
    });
</script>
@endsection
