@extends('dashboard.template')

@section('title', 'Daftar Tamu')

@section('content')

    {{-- LIBRARY TAMBAHAN --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        /* --- 1. DEFINISI VARIABEL WARNA (GOLD & MAROON THEME) --- */
        :root {
            --primary-gold: #c5a059;
            --primary-gold-light: #e6c88b;
            --sidebar-gradient-start: #580816; /* Merah Maroon Gelap */
            --sidebar-gradient-end: #2b0308;   /* Mendekati Hitam */
            --bg-body: #fdfbf7;
            --glass-white: rgba(255, 255, 255, 0.98);
            --glass-border: rgba(0, 0, 0, 0.05);
            --text-dark: #2c3e50;
            --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.05);
            --shadow-gold: 0 5px 15px rgba(197, 160, 89, 0.2);
            --shadow-maroon: 0 5px 15px rgba(88, 8, 22, 0.3);
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* --- 2. UTILITIES WARNA --- */
        .text-maroon { color: var(--sidebar-gradient-start) !important; }
        .text-gold { color: var(--primary-gold) !important; }

        .bg-maroon-subtle {
            background-color: rgba(88, 8, 22, 0.08) !important;
            color: var(--sidebar-gradient-start) !important;
        }
        .bg-gold-subtle {
            background-color: rgba(197, 160, 89, 0.15) !important;
            color: #8a6d3b !important;
        }

        /* --- 3. BUTTON STYLES --- */
        .btn-maroon {
            background: linear-gradient(135deg, var(--sidebar-gradient-start), var(--sidebar-gradient-end));
            border: none;
            color: #fff;
            transition: all 0.3s;
        }
        .btn-maroon:hover {
            background: linear-gradient(135deg, var(--sidebar-gradient-end), var(--sidebar-gradient-start));
            box-shadow: var(--shadow-maroon);
            color: #fff;
            transform: translateY(-2px);
        }

        .btn-outline-maroon {
            color: var(--sidebar-gradient-start);
            border: 1px solid var(--sidebar-gradient-start);
            background: transparent;
            transition: all 0.3s;
        }
        .btn-outline-maroon:hover {
            background-color: var(--sidebar-gradient-start);
            color: white;
            box-shadow: var(--shadow-maroon);
        }

        /* --- 4. PAGINATION --- */
        .pagination { justify-content: center; gap: 6px; margin-bottom: 0; }
        .page-item .page-link {
            border: 1px solid rgba(0,0,0,0.05);
            border-radius: 50% !important;
            width: 40px; height: 40px;
            display: flex; align-items: center; justify-content: center;
            color: var(--sidebar-gradient-start);
            background-color: white;
            box-shadow: var(--shadow-soft);
            font-weight: 600;
            transition: all 0.2s;
        }
        .page-item .page-link:hover {
            background-color: var(--primary-gold-light);
            color: var(--sidebar-gradient-start);
        }
        .page-item.active .page-link {
            background: var(--sidebar-gradient-start);
            color: white;
            box-shadow: var(--shadow-maroon);
            border-color: transparent;
        }

        /* --- 5. CARD CUSTOM STYLING --- */
        .card-custom {
            background: var(--glass-white);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            box-shadow: var(--shadow-soft);
            transition: all 0.3s ease;
            overflow: hidden;
            width: 100%;
        }
        .card-custom:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-gold) !important;
            border-color: var(--primary-gold-light);
        }

        .card-left-strip {
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 6px;
            background: linear-gradient(to bottom, var(--sidebar-gradient-start), var(--sidebar-gradient-end));
            z-index: 5;
        }

        /* Avatar Styling */
        .avatar-ring {
            width: 55px; height: 55px;
            font-size: 20px; font-weight: 700;
            background: linear-gradient(135deg, var(--primary-gold), #b08d4b);
            color: white;
            border: 3px solid white;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%;
        }

        /* QR Code Container */
        .qr-thumbnail-box {
            background: #fff;
            padding: 4px;
            border-radius: 8px;
            border: 1px solid #eee;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .qr-thumbnail-box:hover {
            transform: scale(1.05);
            border-color: var(--primary-gold);
        }

        /* Modal Styling */
        .modal-content {
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .card-body-horizontal {
                flex-direction: column !important;
                text-align: center !important;
                gap: 1rem !important;
            }
            .info-section {
                border-left: none !important;
                border-top: 1px solid #eee;
                padding-top: 15px;
                padding-left: 0 !important;
                width: 100%;
            }
            .action-section {
                flex-direction: row !important;
                justify-content: center !important;
                width: 100%;
                border-top: 1px solid #eee;
                padding-top: 15px;
            }
            .btn-group {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <div class="container-fluid pb-5">
        <div class="row g-4">

            {{-- === BAGIAN 1: SIDEBAR FILTER === --}}
            <div class="col-lg-3">
                <div class="card card-custom sticky-top border-0" style="top: 20px; z-index: 90;">
                    <div class="card-header bg-transparent border-bottom-0 pt-4 px-4">
                        <h6 class="fw-bold m-0 d-flex align-items-center gap-2" style="color: var(--sidebar-gradient-start);">
                            <span class="bg-maroon-subtle p-2 rounded-circle">
                                <i class="bi bi-funnel-fill"></i>
                            </span>
                            Filter Pencarian
                        </h6>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <form method="GET">
                            {{-- Search Input --}}
                            <div class="mb-4">
                                <label class="form-label small text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Pencarian</label>
                                <div class="input-group shadow-sm rounded-pill overflow-hidden">
                                    <span class="input-group-text bg-white border-0 ps-3">
                                        <i class="bi bi-search text-gold"></i>
                                    </span>
                                    <input type="text" class="form-control border-0 py-2"
                                           placeholder="Cari nama..." name="search" value="{{ request('search') }}">
                                </div>
                            </div>

                            {{-- Status Filter --}}
                            <div class="mb-4">
                                <label class="form-label small text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Status Kehadiran</label>
                                <div class="d-flex flex-column gap-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" value="" id="status_all"
                                               onchange="this.form.submit()" {{ request('status') == '' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status_all">Semua</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" value="hadir" id="status_hadir"
                                               onchange="this.form.submit()" {{ request('status') == 'hadir' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status_hadir">Hadir</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="status" value="belum" id="status_belum"
                                               onchange="this.form.submit()" {{ request('status') == 'belum' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status_belum">Belum Hadir</label>
                                    </div>
                                </div>
                            </div>

                            {{-- Kategori Filter --}}
                            <div class="mb-4">
                                <label class="form-label small text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Kategori</label>
                                <div class="vstack gap-2">
                                    @foreach($kategoriAcara as $kat)
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="id_kategori"
                                                   id="cat_{{ $kat->id_kategori }}"
                                                   value="{{ $kat->id_kategori }}" onchange="this.form.submit()"
                                                   {{ request('id_kategori') == $kat->id_kategori ? 'checked' : '' }}>
                                            <label class="form-check-label" for="cat_{{ $kat->id_kategori }}">
                                                {{ $kat->nama_kategori }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="d-grid pt-2">
                                <a href="{{ route('dashboard.daftartamu') }}" class="btn btn-outline-maroon btn-sm rounded-pill">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset Filter
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- === BAGIAN 2: MAIN CONTENT === --}}
            <div class="col-lg-9">

                {{-- Header Actions --}}
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 bg-white p-4 rounded-4 shadow-sm">
                    <div>
                        <h4 class="fw-bold mb-1" style="color: var(--sidebar-gradient-start);">Daftar Tamu</h4>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-database me-1 text-gold"></i> Menampilkan <span class="fw-bold text-dark">{{ $tamu->total() }}</span> tamu
                        </p>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('dashboard.scanqr') }}" class="btn btn-outline-maroon rounded-pill px-4 shadow-sm fw-bold">
                            <i class="bi bi-qr-code-scan me-1"></i> Scan QR
                        </a>
                        <a href="{{ route('dashboard.admin.createtamu') }}" class="btn btn-maroon rounded-pill px-4 shadow-sm fw-bold">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Tamu
                        </a>
                    </div>
                </div>

                {{-- Pagination --}}
                @if($tamu->hasPages())
                    <div class="d-flex justify-content-center mb-4">
                        {{ $tamu->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                @endif

                {{-- List Cards --}}
                <div class="row row-cols-1 g-3">
                    @forelse($tamu as $item)
                        <div class="col">
                            <div class="card card-custom position-relative">
                                {{-- Decorative Strip --}}
                                <div class="card-left-strip"></div>

                                <div class="card-body card-body-horizontal d-flex align-items-center p-3 ps-4 gap-3">

                                    {{-- COL 1: Avatar --}}
                                    <div class="d-flex flex-column align-items-center" style="min-width: 70px;">
                                        <div class="avatar-ring mb-2">
                                            {{ strtoupper(substr($item->nama, 0, 1)) }}
                                        </div>
                                        <span class="badge rounded-pill bg-gold-subtle text-dark border border-warning border-opacity-25" style="font-size: 0.65rem;">
                                            {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                        </span>
                                    </div>

                                    {{-- COL 2: Informasi --}}
                                    <div class="info-section flex-grow-1 ps-3 border-start border-light" style="min-width: 0;">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <h5 class="fw-bold mb-0 text-maroon text-truncate">{{ $item->nama }}</h5>

                                            {{-- Status Badges --}}
                                            @if($item->status_datang)
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2">
                                                    <i class="bi bi-check-circle-fill me-1"></i> Hadir
                                                </span>
                                            @else
                                                <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-2">
                                                    <i class="bi bi-hourglass me-1"></i> Pending
                                                </span>
                                            @endif
                                        </div>

                                        <div class="small text-muted mb-1 text-truncate">
                                            <i class="bi bi-envelope text-gold me-1"></i> {{ $item->email }}
                                        </div>
                                        <div class="small text-muted">
                                            <i class="bi bi-whatsapp text-success me-1"></i> {{ $item->no_telp }}
                                            <span class="mx-2 text-light">|</span>
                                            <i class="bi bi-people-fill text-primary me-1"></i> <strong>{{ $item->jumlah_tamu }}</strong> Pax
                                        </div>

                                        @if($item->status_datang)
                                            <div class="mt-2 d-inline-block bg-light rounded px-2 py-1 border">
                                                <small class="text-secondary" style="font-size: 0.7rem;">
                                                    Check-in: <span class="text-dark fw-bold">{{ $item->updated_at->format('H:i') }}</span>
                                                </small>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- COL 3: QR Code & Actions --}}
                                    <div class="action-section d-flex flex-column align-items-center gap-2">

                                        {{-- QR Code Thumbnail (Klik untuk memperbesar via modal) --}}
                                        <div class="qr-thumbnail-box cursor-pointer"
                                             data-bs-toggle="modal"
                                             data-bs-target="#modalDetail{{ $item->id }}"
                                             title="Klik untuk memperbesar QR">
                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data={{ $item->barcode }}"
                                                 alt="QR Code" width="50" height="50">
                                        </div>

                                        <div class="btn-group shadow-sm rounded-3" role="group">
                                            <button type="button" class="btn btn-sm btn-light border text-primary"
                                                    data-bs-toggle="modal" data-bs-target="#modalDetail{{ $item->id }}" title="Detail">
                                                <i class="bi bi-eye-fill"></i>
                                            </button>
                                            <a href="{{ route('dashboard.tamu.edit', $item->id) }}" class="btn btn-sm btn-light border text-secondary" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-light border text-danger btn-delete"
                                                    data-id="{{ $item->id }}" data-route="{{ route('dashboard.tamu.destroy', $item->id) }}" title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- === MODAL DETAIL & QR CODE BESAR === --}}
                        <div class="modal fade" id="modalDetail{{ $item->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content shadow-lg">
                                    <div class="modal-body p-0">
                                        <div class="row g-0">
                                            {{-- Sisi Kiri: Tampilan QR Code Besar --}}
                                            <div class="col-md-5 text-center p-5 text-white d-flex flex-column justify-content-center align-items-center position-relative"
                                                 style="background: linear-gradient(135deg, var(--sidebar-gradient-start), var(--sidebar-gradient-end));">

                                                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal"></button>

                                                <div class="avatar-ring mx-auto mb-3" style="width: 70px; height: 70px; background: white; color: var(--sidebar-gradient-start); border: 4px solid rgba(255,255,255,0.2);">
                                                    {{ strtoupper(substr($item->nama, 0, 1)) }}
                                                </div>

                                                <h4 class="fw-bold text-white mb-1">{{ $item->nama }}</h4>
                                                <p class="text-white-50 mb-4 small">{{ $item->kategori->nama_kategori ?? 'Umum' }}</p>

                                                <div class="bg-white p-3 rounded-3 shadow-lg">
                                                    {{-- API QR Code Server --}}
                                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ $item->barcode }}"
                                                         alt="QR Full" class="img-fluid" style="max-width: 150px;">
                                                </div>
                                                <div class="mt-3 font-monospace bg-white bg-opacity-10 px-3 py-1 rounded small">
                                                    {{ $item->barcode }}
                                                </div>
                                                <small class="text-white-50 mt-2">Scan QR code ini saat kedatangan</small>
                                            </div>

                                            {{-- Sisi Kanan: Detail Data --}}
                                            <div class="col-md-7 p-4 bg-white">
                                                <h5 class="fw-bold mb-4 pb-2 border-bottom text-maroon">Detail Informasi</h5>

                                                <div class="row g-3">
                                                    <div class="col-6">
                                                        <label class="small text-muted fw-bold">Email</label>
                                                        <div class="text-dark">{{ $item->email }}</div>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="small text-muted fw-bold">WhatsApp</label>
                                                        <div class="text-dark">{{ $item->no_telp }}</div>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="small text-muted fw-bold">Jumlah Tamu</label>
                                                        <div class="text-dark">{{ $item->jumlah_tamu }} Orang</div>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="small text-muted fw-bold">Status</label>
                                                        <div>
                                                            @if($item->status_datang)
                                                                <span class="badge bg-success">Hadir</span>
                                                            @else
                                                                <span class="badge bg-secondary">Belum Hadir</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="mt-5 d-grid gap-2">
                                                     <a href="{{ route('dashboard.tamu.edit', $item->id) }}" class="btn btn-outline-maroon">
                                                        <i class="bi bi-pencil-square me-1"></i> Edit Data
                                                     </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        {{-- Empty State --}}
                        <div class="col-12">
                            <div class="text-center py-5 text-muted bg-white rounded-4 shadow-sm">
                                <span class="bg-gold-subtle p-4 rounded-circle d-inline-block text-gold mb-3">
                                    <i class="bi bi-search display-6"></i>
                                </span>
                                <h5 class="fw-bold">Data tidak ditemukan</h5>
                                <p class="mb-0 text-muted">Silakan ubah kata kunci atau filter pencarian.</p>
                                <a href="{{ route('dashboard.daftartamu') }}" class="btn btn-link text-maroon text-decoration-none mt-2">Reset Filter</a>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- SCRIPT ALERT DELETE --}}
    <script>
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function() {
                const deleteRoute = this.dataset.route;

                Swal.fire({
                    title: 'Hapus Data?',
                    text: 'Data tamu ini akan dihapus permanen.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#580816',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Tampilkan loading
                        Swal.fire({title: 'Menghapus...', didOpen: () => Swal.showLoading()});

                        fetch(deleteRoute, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(res => {
                            if(res.ok) return res.json();
                            throw new Error('Gagal');
                        })
                        .then(data => {
                            Swal.fire('Berhasil!', data.message || 'Terhapus', 'success')
                            .then(() => location.reload());
                        })
                        .catch(err => {
                            Swal.fire('Error', 'Gagal menghapus data', 'error');
                        });
                    }
                });
            });
        });
    </script>
@endsection
