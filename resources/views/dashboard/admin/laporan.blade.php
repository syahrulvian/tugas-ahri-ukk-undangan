@extends('dashboard.template')

@section('title', 'Laporan Tamu')

@section('content')

<style>
    :root {
        /* Palet Warna Mewah */
        --primary-dark: #580816;
        --primary-gradient: linear-gradient(135deg, #580816 0%, #3d040b 100%);
        --gold-accent: #c5a059;
        --gold-gradient: linear-gradient(135deg, #c5a059 0%, #9e7f42 100%);

        /* Background & Glass */
        --bg-body: #f0f2f5;
        --glass-bg: rgba(255, 255, 255, 0.85);
        --glass-border: 1px solid rgba(255, 255, 255, 0.6);
        --glass-shadow: 0 8px 32px rgba(88, 8, 22, 0.05);
    }

    body {
        background-color: var(--bg-body);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* --- Animations --- */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate-enter {
        animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
    }

    .delay-1 { animation-delay: 0.1s; }
    .delay-2 { animation-delay: 0.2s; }
    .delay-3 { animation-delay: 0.3s; }

    /* --- Components --- */
    .glass-card {
        background: var(--glass-bg);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: var(--glass-border);
        border-radius: 20px;
        box-shadow: var(--glass-shadow);
    }

    .header-icon-box {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        background: var(--primary-gradient);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 20px rgba(88, 8, 22, 0.2);
    }

    .stat-card {
        border: none;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(88, 8, 22, 0.1);
    }
    .stat-card::after {
        content: '';
        position: absolute;
        top: 0; right: 0;
        width: 100px; height: 100px;
        background: radial-gradient(circle, rgba(197, 160, 89, 0.1) 0%, rgba(255,255,255,0) 70%);
        border-radius: 0 0 0 100%;
    }

    .custom-table {
        border-collapse: separate;
        border-spacing: 0 10px;
    }
    .custom-table thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #888;
        border: none;
        padding: 0 20px 10px 20px;
    }
    .custom-table tbody tr {
        background: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .custom-table tbody tr td {
        border: none;
        padding: 20px;
        vertical-align: middle;
    }
    .custom-table tbody tr td:first-child { border-radius: 16px 0 0 16px; }
    .custom-table tbody tr td:last-child { border-radius: 0 16px 16px 0; }

    .custom-table tbody tr:hover {
        transform: scale(1.01);
        box-shadow: 0 8px 24px rgba(88, 8, 22, 0.08);
        z-index: 2;
        position: relative;
    }

    .btn-gradient-red {
        background: var(--primary-gradient);
        color: white;
        border: none;
        transition: 0.3s;
    }
    .btn-gradient-red:hover {
        background: linear-gradient(135deg, #7a0c1f 0%, #580816 100%);
        color: white;
    }

    .badge-status {
        padding: 8px 16px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.75rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .status-hadir { background: #e6f6e8; color: #0f5132; border: 1px solid #bceac2; }
    .status-belum { background: #fff8e1; color: #9c6f06; border: 1px solid #ffeeba; }

    .filter-box {
        background: white;
        border-radius: 50px;
        padding: 8px 20px;
        border: 1px solid #eaeaea;
        box-shadow: 0 4px 10px rgba(0,0,0,0.03);
    }

    /* --- PENTING: PENGATURAN CETAK (PRINT) --- */
    @media print {
        /* 1. Sembunyikan Semua Elemen Navigasi & UI yang tidak perlu */
        .no-print,
        .navbar,
        .sidebar,
        .main-sidebar,
        .sidenav,
        header,
        nav,
        footer,
        .btn,
        .filter-box,
        .pagination,
        .page-header {
            display: none !important;
            visibility: hidden !important;
            height: 0 !important;
            width: 0 !important;
        }

        /* 2. Reset Layout Body agar Full Page */
        body, html {
            background: white !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
        }

        /* 3. Paksa Konten Utama Melebar (Override Margin Sidebar) */
        .container-fluid, .content-wrapper, .main-content, #content {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            position: relative !important;
            left: 0 !important;
            max-width: 100% !important;
        }

        /* 4. Sederhanakan Tampilan Kartu untuk Kertas */
        .glass-card, .stat-card, .custom-table tbody tr {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            background: white !important;
            border-radius: 0 !important;
        }

        /* 5. Pastikan Tabel Tidak Terpotong */
        .table-responsive {
            overflow: visible !important;
            display: block !important;
        }

        /* 6. Sembunyikan Animasi saat Print */
        .animate-enter {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
        }
    }
</style>

<div class="container-fluid py-4">

    {{-- 1. Header Section --}}
    <div class="row align-items-center mb-5 animate-enter">
        <div class="col-md-7">
            <div class="d-flex align-items-center gap-3">
                <div class="header-icon-box">
                    <i class="bi bi-file-earmark-bar-graph fs-3"></i>
                </div>
                <div>
                    <h2 class="fw-bold mb-1 text-dark">Laporan Tamu</h2>
                    <p class="text-muted mb-0">Overview kehadiran tamu undangan</p>
                </div>
            </div>
        </div>
        <div class="col-md-5 text-md-end mt-3 mt-md-0">
            <button class="btn btn-gradient-red rounded-pill px-4 py-2 fw-semibold no-print" onclick="window.print()">
                <i class="bi bi-printer me-2"></i> Cetak Laporan
            </button>
        </div>
    </div>

    {{-- 2. Stats Section --}}
    <div class="row g-4 mb-5 animate-enter delay-1">
        {{-- Total --}}
        <div class="col-xl-3 col-sm-6">
            <div class="card stat-card glass-card h-100 p-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="text-muted small fw-bold text-uppercase ls-1">Total Undangan</div>
                        <i class="bi bi-envelope text-gold fs-4"></i>
                    </div>
                    <h2 class="fw-bold text-dark mb-0">{{ $totalTamu }}</h2>
                    <div class="text-muted small mt-1">{{ $totalPax }} Total Pax</div>
                </div>
            </div>
        </div>

        {{-- Hadir --}}
        <div class="col-xl-3 col-sm-6">
            <div class="card stat-card glass-card h-100 p-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="text-muted small fw-bold text-uppercase ls-1">Hadir</div>
                        <i class="bi bi-check-circle text-success fs-4"></i>
                    </div>
                    <h2 class="fw-bold text-success mb-0">{{ $tamuHadir }}</h2>
                    <div class="text-muted small mt-1">{{ $paxHadir }} Pax Check-in</div>
                </div>
            </div>
        </div>

        {{-- Pending --}}
        <div class="col-xl-3 col-sm-6">
            <div class="card stat-card glass-card h-100 p-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <div class="text-muted small fw-bold text-uppercase ls-1">Belum Hadir</div>
                        <i class="bi bi-dash-circle text-warning fs-4"></i>
                    </div>
                    <h2 class="fw-bold text-warning mb-0">{{ $tamuBelumHadir }}</h2>
                    <div class="text-muted small mt-1">Menunggu kedatangan</div>
                </div>
            </div>
        </div>

        {{-- Rasio (Progress) --}}
        <div class="col-xl-3 col-sm-6">
            <div class="card stat-card glass-card h-100 p-3">
                <div class="card-body">
                    <div class="text-muted small fw-bold text-uppercase ls-1 mb-2">Persentase Hadir</div>
                    @php $persen = $totalTamu > 0 ? round(($tamuHadir / $totalTamu) * 100, 1) : 0; @endphp
                    <div class="d-flex align-items-end justify-content-between mb-2">
                        <h2 class="fw-bold" style="color: var(--primary-dark);">{{ $persen }}%</h2>
                        <span class="badge rounded-pill bg-light text-dark border">{{ $tamuHadir }}/{{ $totalTamu }}</span>
                    </div>
                    <div class="progress" style="height: 6px; border-radius: 10px; background: #ebdadd;">
                        <div class="progress-bar" role="progressbar"
                             style="width: {{ $persen }}%; background: var(--primary-gradient); border-radius: 10px;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. Filter & Table Section --}}
    <div class="row animate-enter delay-2">
        <div class="col-12">

            {{-- Filter Bar (Hidden on Print) --}}
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 no-print">
                <h5 class="fw-bold text-dark mb-0">Rincian Data</h5>

                <div class="filter-box d-flex align-items-center gap-3">
                    <i class="bi bi-funnel text-gold"></i>
                    <form method="GET" class="m-0">
                        <select name="id_kategori" class="form-select border-0 bg-transparent py-0 fw-bold text-secondary"
                                style="box-shadow: none; cursor: pointer;" onchange="this.form.submit()">
                            <option value="">Semua Kategori</option>
                            @foreach($kategoriAcara as $kat)
                                <option value="{{ $kat->id_kategori }}" {{ request('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                    @if(request('id_kategori'))
                        <div class="vr mx-1"></div>
                        <a href="{{ route('dashboard.laporan') }}" class="text-danger text-decoration-none small fw-bold">Reset</a>
                    @endif
                </div>
            </div>

            {{-- Table --}}
            <div class="table-responsive px-2 pb-5">
                <table class="table custom-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Tamu</th>
                            <th>Kontak</th>
                            <th>Kategori</th>
                            <th class="text-center">Pax</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tamu as $index => $item)
                        <tr>
                            <td class="fw-bold text-secondary ps-4">
                                {{ ($tamu->currentPage() - 1) * $tamu->perPage() + $loop->iteration }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white me-3 fw-bold"
                                         style="width: 35px; height: 35px; background: {{ $item->status_datang ? 'var(--primary-gradient)' : '#ccc' }}; font-size: 0.8rem;">
                                        {{ substr($item->nama, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $item->nama }}</div>
                                        <div class="small text-muted">{{ $item->instansi ?? 'Pribadi' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column small">
                                    <span class="text-muted mb-1"><i class="bi bi-envelope me-2 text-gold"></i>{{ $item->email }}</span>
                                    <span class="text-dark fw-medium"><i class="bi bi-whatsapp me-2 text-success"></i>{{ $item->no_telp }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill fw-normal">
                                    {{ $item->kategori->nama_kategori ?? 'Umum' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold" style="color: var(--primary-dark);">{{ $item->jumlah_tamu }}</span>
                            </td>
                            <td class="text-center">
                                @if($item->status_datang)
                                    <span class="badge-status status-hadir">
                                        <i class="bi bi-check-lg"></i> Hadir
                                    </span>
                                @else
                                    <span class="badge-status status-belum">
                                        <i class="bi bi-hourglass-split"></i> Pending
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if($item->status_datang)
                                    <div class="fw-bold text-dark">{{ $item->updated_at->format('H:i') }}</div>
                                    <div class="small text-muted">{{ $item->updated_at->format('d M') }}</div>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <h6 class="text-muted">Belum ada data tamu</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination (Hidden on Print) --}}
            <div class="d-flex justify-content-center mt-2 no-print animate-enter delay-3">
                {{ $tamu->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

@endsection
