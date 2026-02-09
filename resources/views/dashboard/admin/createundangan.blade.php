@extends('dashboard.template')

@section('title', 'Dashboard Undangan - Nuansa Batik')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<div class="d-flex justify-content-between align-items-center mb-5 p-4 bg-white shadow-sm rounded-4 position-relative overflow-hidden header-batik">
    <div class="position-relative z-2">
        <h4 class="fw-bold mb-1 text-jawa-dark font-playfair display-6">Manajemen Undangan</h4>
        <p class="text-muted mb-0 d-flex align-items-center">
            <span class="divider-line me-2"></span>
            Angatur Data Tamu lan Kategori
        </p>
    </div>
    <a href="{{ route('dashboard.admin.undangan.create') }}" class="btn btn-jawa-premium rounded-pill px-4 py-2 shadow-lg position-relative z-2">
        <i class="bi bi-plus-circle-dotted me-2"></i> Tambah Undangan
    </a>
    <div class="header-pattern"></div>
</div>

<div class="row g-4">
    @php
        $data = DB::table('kategori_undangan')->get();
        // Array style diperbarui agar lebih "deep" warnanya
        $batikStyles = [
            ['pattern' => 'parang-pattern', 'accent' => '#8B4513', 'bg_soft' => '#fff8f0', 'label' => 'Batik Parang'],
            ['pattern' => 'megamendung-pattern', 'accent' => '#2F4F4F', 'bg_soft' => '#f0f7f7', 'label' => 'Batik Mendung'],
            ['pattern' => 'kawung-pattern', 'accent' => '#6D4C41', 'bg_soft' => '#f5f0ed', 'label' => 'Batik Kawung'],
        ];
    @endphp

    @forelse($data as $key => $row)
        @php
            $currentStyle = $batikStyles[$key % 3];
        @endphp
        <div class="col-12 col-xl-6">
            <div class="card border-0 h-100 invitation-card {{ $currentStyle['pattern'] }}">

                <div class="card-motif-top" style="background-color: {{ $currentStyle['accent'] }}"></div>

                <div class="card-body p-0">
                    <div class="row g-0 h-100 align-items-center">

                        <div class="col-md-7 p-4 d-flex flex-column h-100">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <span class="badge badge-jawa-outline px-3 py-2">
                                    {{ $row->nama_kategori }}
                                </span>

                                <div class="dropdown">
                                    <button class="btn btn-icon-soft rounded-circle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bi bi-three-dots text-muted"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 overflow-hidden animate slideIn">
                                        <li><a class="dropdown-item py-2" href="{{ route('dashboard.undangan.edit', $row->id_kategori) }}"><i class="bi bi-pencil-square me-2 text-warning"></i> Edit Data</a></li>
                                        <li><hr class="dropdown-divider my-0"></li>
                                        <li>
                                            <form action="{{ route('dashboard.undangan.destroy', $row->id_kategori) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item py-2 text-danger" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                                    <i class="bi bi-trash3 me-2"></i> Hapus
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <div class="mt-2">
                                <div class="motif-label mb-2" style="color: {{ $currentStyle['accent'] }}">
                                    — {{ $currentStyle['label'] }} —
                                </div>
                                <h3 class="card-title font-playfair fw-bold text-dark mb-2 lh-sm">
                                    {{ $row->nama_mempelai }}
                                </h3>
                                <p class="text-muted small mb-3">
                                    <i class="bi bi-geo-alt-fill text-gold me-1"></i> {{ $row->lokasi_acara }}
                                </p>
                                <p class="fst-italic text-muted smaller mb-0 font-playfair opacity-75">
                                    "{{ Str::limit($row->ucapan_harapan, 80) }}"
                                </p>
                            </div>

                            <div class="mt-auto pt-3">
                                <small class="text-muted d-block" style="font-size: 10px;">
                                    Dibuat: {{ \Carbon\Carbon::parse($row->created_at)->format('d M Y') }}
                                </small>
                            </div>
                        </div>

                        <div class="col-md-5 p-4 text-center border-start-dashed position-relative" style="background-color: {{ $currentStyle['bg_soft'] }}; height: 100%;">
                            <div class="ticket-notch-top"></div>
                            <div class="ticket-notch-bottom"></div>

                            <div class="d-flex flex-column justify-content-center h-100">

                                <div class="mb-3">
                                    <span class="d-block text-uppercase small fw-bold text-muted" style="letter-spacing: 2px; font-size: 10px;">Save The Date</span>
                                    <h4 class="fw-bold font-playfair mb-0 display-6" style="color: {{ $currentStyle['accent'] }}">
                                        {{ \Carbon\Carbon::parse($row->tanggal_acara)->format('d') }}
                                    </h4>
                                    <span class="text-uppercase small fw-bold" style="color: {{ $currentStyle['accent'] }}">
                                        {{ \Carbon\Carbon::parse($row->tanggal_acara)->format('M Y') }}
                                    </span>
                                    <div class="small text-muted mt-1 fw-medium"><i class="bi bi-clock me-1"></i> {{ $row->jam_acara }} WIB</div>
                                </div>

                                @if($row->qr_code)
                                <div class="mb-3 d-flex justify-content-center">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data={{ urlencode(route('undangan.detail', $row->id_kategori)) }}"
                                         alt="QR" class="rounded-2 mix-blend-multiply" width="80">
                                </div>
                                @endif

                                <a href="{{ route('undangan.detail', $row->id_kategori) }}" target="_blank" class="btn btn-outline-custom rounded-pill w-100 btn-sm" style="--btn-color: {{ $currentStyle['accent'] }}">
                                    Buka Undangan
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="text-center py-5 bg-white rounded-4 border-dashed">
                <div class="mb-3">
                    <span class="display-4 text-muted opacity-25">❖</span>
                </div>
                <h5 class="text-jawa-dark font-playfair">Belum ada undangan dibuat</h5>
                <p class="text-muted">Silakan buat undangan baru untuk memulai.</p>
            </div>
        </div>
    @endforelse
</div>

<style>
    :root {
        --c-gold: #c5a059;
        --c-gold-light: #e6dace;
        --c-brown: #5d4037;
        --c-dark: #2b2b2b;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #fcfcfc;
    }

    .font-playfair { font-family: 'Playfair Display', serif; }
    .text-gold { color: var(--c-gold); }
    .text-jawa-dark { color: #3e2723; }

    /* Header Styling */
    .header-batik {
        border-left: 6px solid var(--c-gold);
    }
    .header-pattern {
        position: absolute; top: 0; right: 0; width: 200px; height: 100%;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23c5a059' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        mask-image: linear-gradient(to left, black, transparent);
        -webkit-mask-image: linear-gradient(to left, black, transparent);
    }

    .btn-jawa-premium {
        background: linear-gradient(135deg, #5d4037 0%, #3e2723 100%);
        color: #fff4e6;
        border: 1px solid #3e2723;
        transition: all 0.3s ease;
    }
    .btn-jawa-premium:hover {
        background: linear-gradient(135deg, #795548 0%, #5d4037 100%);
        transform: translateY(-2px);
        color: white;
        box-shadow: 0 10px 20px rgba(93, 64, 55, 0.2) !important;
    }

    /* Card Styling Modified for Horizontal */
    .invitation-card {
        background: white;
        border-radius: 16px; /* Sedikit lebih kotak untuk landscape */
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.04) !important;
        min-height: 240px; /* Tinggi minimum agar proporsional */
    }
    .invitation-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.08);
    }

    .card-motif-top {
        height: 6px;
        width: 100%;
        position: relative;
    }

    .parang-pattern { background-image: radial-gradient(#8B4513 0.5px, transparent 0.5px); background-size: 20px 20px; }
    .megamendung-pattern { background-image: radial-gradient(#2F4F4F 0.5px, transparent 0.5px); background-size: 20px 20px; }
    .kawung-pattern { background-image: radial-gradient(#6D4C41 0.5px, transparent 0.5px); background-size: 20px 20px; }

    .invitation-card[class*="-pattern"] {
        background-blend-mode: overlay;
        background-color: white;
    }

    /* New Styling for Horizontal Layout */
    .border-start-dashed {
        border-left: 2px dashed rgba(0,0,0,0.1);
    }

    .ticket-notch-top, .ticket-notch-bottom {
        position: absolute;
        width: 20px; height: 20px;
        background-color: #fcfcfc; /* Sama dengan background body */
        border-radius: 50%;
        left: -10px;
        z-index: 2;
    }
    .ticket-notch-top { top: -10px; }
    .ticket-notch-bottom { bottom: -10px; }

    .badge-jawa-outline {
        background: transparent;
        border: 1px solid var(--c-gold);
        color: var(--c-brown);
        font-weight: 500;
        letter-spacing: 0.5px;
        border-radius: 50px;
    }

    .btn-icon-soft {
        width: 32px; height: 32px;
        display: flex; align-items: center; justify-content: center;
        background: #f8f9fa; border: 1px solid #eee;
        transition: 0.2s;
    }
    .btn-icon-soft:hover { background: #fff0d6; color: var(--c-gold); border-color: var(--c-gold); }

    .motif-label {
        font-size: 0.65rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-weight: 700;
        opacity: 0.7;
    }

    .btn-outline-custom {
        border-color: var(--btn-color);
        color: var(--btn-color);
        font-size: 0.8rem;
        font-weight: 600;
    }
    .btn-outline-custom:hover {
        background-color: var(--btn-color);
        color: white;
    }

    .border-dashed { border: 2px dashed #e0e0e0; }
    .smaller { font-size: 0.85rem; }
    .mix-blend-multiply { mix-blend-mode: multiply; }

    .slideIn { animation: slideUpFade 0.3s ease forwards; }
    @keyframes slideUpFade {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

@endsection
