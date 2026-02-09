@extends('dashboard.template')

@section('title', 'Executive Dashboard')

@section('content')

{{-- Import Font & Icons --}}
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

<style>
    :root {
        --font-main: 'Plus Jakarta Sans', sans-serif;

        /* Tema Warna Baru */
        --primary-gold: #c5a059;      /* Emas yang lebih soft/mewah */
        --primary-gold-light: #e6c88b;
        --sidebar-gradient-start: #580816; /* Merah Maroon Gelap */
        --sidebar-gradient-end: #2b0308;    /* Mendekati Hitam */
        --bg-body: #fdfbf7;           /* Cream Kertas Mewah */

        --glass-white: rgba(255, 255, 255, 0.85);
        --glass-border: rgba(255, 255, 255, 0.4);
        --text-dark: #2c3e50;

        --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.05);
        --shadow-gold: 0 5px 15px rgba(197, 160, 89, 0.2);

        --card-bg: #ffffff;
    }

    body {
        font-family: var(--font-main);
        background-color: var(--bg-body);
        color: var(--text-dark);
        overflow-x: hidden;
    }

    /* --- Utilities --- */
    .text-gold { color: var(--primary-gold) !important; }
    .bg-gold { background-color: var(--primary-gold) !important; color: white; }
    .text-maroon { color: var(--sidebar-gradient-start); }

    .fw-black { font-weight: 800; }
    .ls-1 { letter-spacing: 1px; }
    .cursor-pointer { cursor: pointer; }

    .glass-effect {
        background: var(--glass-white);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid var(--glass-border);
    }

    /* --- Animations --- */
    .animate-up { animation: fadeUp 0.6s ease-out backwards; }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* --- Components --- */

    /* Search Bar Input */
    .input-premium {
        background: white;
        border: 1px solid #eee;
        border-radius: 50px;
        padding: 10px 20px;
        box-shadow: var(--shadow-soft);
        transition: 0.3s;
    }
    .input-premium:focus-within {
        border-color: var(--primary-gold);
        box-shadow: 0 0 0 4px rgba(197, 160, 89, 0.1);
    }
    .input-premium input { border: none; outline: none; width: 100%; color: var(--text-dark); background: transparent; }

    /* Hero Card */
    .hero-section {
        background: linear-gradient(135deg, var(--sidebar-gradient-start) 0%, var(--sidebar-gradient-end) 100%);
        border-radius: 24px; position: relative; overflow: hidden; color: white;
        box-shadow: 0 10px 30px rgba(88, 8, 22, 0.3);
    }
    .hero-pattern {
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background-image: linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
        background-size: 30px 30px; opacity: 0.5;
    }

    /* Stats Card */
    .stat-card {
        background: var(--card-bg);
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: var(--shadow-soft);
        transition: 0.3s;
        border: 1px solid #f0f0f0;
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        border-color: var(--primary-gold);
        box-shadow: var(--shadow-gold);
    }
    .stat-icon {
        width: 48px; height: 48px; border-radius: 12px;
        display: flex; align-items: center; justify-content: center;
        background: #fdfbf7; color: var(--primary-gold);
        font-size: 1.4rem; transition: 0.3s;
        border: 1px solid #eee;
    }
    .stat-card:hover .stat-icon {
        background: var(--primary-gold); color: white; transform: rotate(10deg);
        border-color: var(--primary-gold);
    }

    /* Activity Feed (List) */
    .activity-item {
        display: flex; align-items: center; padding: 12px 0;
        border-bottom: 1px solid #f0f0f0; transition: 0.2s;
    }
    .activity-item:last-child { border-bottom: none; }
    .activity-item:hover { background-color: #fcf9f4; padding-left: 10px; padding-right: 10px; border-radius: 8px; }
    .avatar-circle {
        width: 40px; height: 40px; border-radius: 50%; background: #eee;
        display: flex; align-items: center; justify-content: center;
        font-weight: bold; color: #555; margin-right: 15px;
    }

    /* Chart Filter Buttons */
    .btn-filter {
        border: 1px solid #eee; background: white; color: #777;
        padding: 5px 15px; border-radius: 20px; font-size: 0.8rem;
        transition: 0.3s; font-weight: 600;
    }
    .btn-filter.active, .btn-filter:hover {
        background: var(--sidebar-gradient-start); color: white; border-color: var(--sidebar-gradient-start);
    }

    /* Overrides for Bootstrap Table */
    .table-hover tbody tr:hover { background-color: #fcf9f4; }
    .badge-gold { background-color: var(--primary-gold); color: white; }
</style>

<div class="container-fluid py-4 px-lg-5">

    {{-- 1. TOP CONTROL BAR (Search & Date) --}}
    <div class="row mb-4 align-items-center animate-up">
        <div class="col-md-6 mb-3 mb-md-0">
            <h4 class="fw-bold m-0 text-dark">Dashboard</h4>
            <p class="text-muted small m-0">VVIP Guest Management System</p>
        </div>
        <div class="col-md-6 d-flex justify-content-md-end gap-3">
            {{-- Search Box --}}
            <div class="input-premium d-flex align-items-center" style="max-width: 300px;">
                <i class="bi bi-search text-muted me-2"></i>
                <input type="text" placeholder="Cari data tamu..." id="globalSearch">
            </div>
            {{-- Date Filter (Visual) --}}
            <button class="btn btn-white shadow-sm rounded-pill px-3 py-2 border d-flex align-items-center bg-white">
                <i class="bi bi-calendar4-week me-2 text-gold"></i>
                <span class="small fw-bold text-dark">{{ \Carbon\Carbon::now()->format('M Y') }}</span>
            </button>
        </div>
    </div>

    {{-- 2. HERO SECTION --}}
    <div class="row mb-4 animate-up" style="animation-delay: 0.1s">
        <div class="col-12">
            <div class="hero-section p-4">
                <div class="hero-pattern"></div>
                <div class="row align-items-center position-relative z-1">
                    <div class="col-lg-8">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-white text-maroon px-3 py-2 rounded-pill me-3 shadow-sm fw-bold">ADMINISTRATOR</span>
                            <div class="d-flex align-items-center text-white-50">
                                <i class="bi bi-clock me-2"></i>
                                <span id="realtimeClock" class="font-monospace">--:--:--</span>
                            </div>
                        </div>
                        <h2 class="display-6 fw-bold mb-2 text-white">Selamat Datang di Exclusive Panel</h2>
                        <p class="text-white-50 mb-0" style="max-width: 600px;">
                            Pantau kedatangan tamu VVIP secara real-time, kelola database, dan cetak laporan kehadiran dalam satu sistem terintegrasi.
                        </p>
                    </div>
                    {{-- Weather Widget (Simulasi) --}}
                    <div class="col-lg-4 mt-4 mt-lg-0 text-lg-end">
                        <div class="d-inline-flex align-items-center bg-white bg-opacity-10 rounded-4 p-3 backdrop-blur border border-white border-opacity-10">
                            <i class="bi bi-cloud-sun-fill text-gold display-4 me-3"></i>
                            <div class="text-start text-white">
                                <h3 class="fw-bold mb-0">32°C</h3>
                                <span class="small text-white-50">Jakarta, Cerah Berawan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. STATISTIK UTAMA (Grid 4) --}}
    <div class="row g-3 mb-4">
        @php
            $cards = [
                ['title' => 'Total Undangan', 'val' => $totalTamu, 'icon' => 'bi-envelope', 'color' => 'primary', 'desc' => 'Database Terdaftar'],
                ['title' => 'Tamu Hadir', 'val' => $tamuHadir, 'icon' => 'bi-qr-code-scan', 'color' => 'success', 'desc' => 'Check-in Sukses'],
                ['title' => 'Belum Hadir', 'val' => $tamuBelumHadir, 'icon' => 'bi-hourglass', 'color' => 'warning', 'desc' => 'Menunggu...'],
                ['title' => 'Tingkat Kehadiran', 'val' => $persenKehadiran.'%', 'icon' => 'bi-pie-chart', 'color' => 'info', 'desc' => 'Okupansi Venue'],
            ];
        @endphp
        @foreach($cards as $key => $c)
        <div class="col-md-6 col-lg-3 animate-up" style="animation-delay: {{ 0.15 + ($key * 0.1) }}s">
            <div class="stat-card h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-muted text-uppercase small fw-bold ls-1 mb-1">{{ $c['title'] }}</p>
                        <h2 class="fw-black mb-0 text-dark counter" data-target="{{ (int)$c['val'] }}">{{ $c['val'] }}</h2>
                    </div>
                    <div class="stat-icon">
                        <i class="bi {{ $c['icon'] }}"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center small text-muted">
                    <i class="bi bi-info-circle me-1"></i> {{ $c['desc'] }}
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- 3B. STATISTIK KATEGORI UNDANGAN --}}
    <div class="row g-3 mb-4 animate-up" style="animation-delay: 0.3s">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 py-3 px-4 rounded-top-4">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Statistik Kategori Undangan</h5>
                        <small class="text-muted">Breakdown kehadiran berdasarkan kategori acara</small>
                    </div>
                </div>
                <div class="card-body px-4 pb-0">
                    <div class="table-responsive">
                        <table class="table table-hover border-0 mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="fw-bold text-uppercase text-muted ls-1" style="font-size: 0.8rem;">Kategori Undangan</th>
                                    <th class="fw-bold text-uppercase text-muted ls-1 text-center" style="font-size: 0.8rem;">Total Undangan</th>
                                    <th class="fw-bold text-uppercase text-muted ls-1 text-center" style="font-size: 0.8rem;">Hadir</th>
                                    <th class="fw-bold text-uppercase text-muted ls-1 text-center" style="font-size: 0.8rem;">Belum Hadir</th>
                                    <th class="fw-bold text-uppercase text-muted ls-1 text-center" style="font-size: 0.8rem;">% Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($statistikKategori as $stat)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge badge-gold me-2" style="min-width: 30px;">{{ $loop->index + 1 }}</span>
                                            <strong class="text-dark">{{ $stat->kategori->nama_kategori ?? 'N/A' }}</strong>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark fw-bold">{{ $stat->total }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success bg-opacity-10 text-success fw-bold">{{ $stat->hadir }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-warning bg-opacity-10 text-warning fw-bold">{{ $stat->total - $stat->hadir }}</span>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $persenKat = $stat->total > 0 ? round(($stat->hadir / $stat->total) * 100, 1) : 0;
                                        @endphp
                                        <div class="d-flex align-items-center justify-content-center">
                                            <div class="progress me-2" style="width: 60px; height: 8px; background-color: #eee;">
                                                <div class="progress-bar" role="progressbar"
                                                     style="width: {{ $persenKat }}%; background-color: var(--primary-gold);"
                                                     aria-valuenow="{{ $persenKat }}" aria-valuemin="0" aria-valuemax="100">
                                                </div>
                                            </div>
                                            <span class="fw-bold text-gold" style="min-width: 45px;">{{ $persenKat }}%</span>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox display-6 mb-2"></i>
                                        <p class="mb-0">Belum ada data kategori</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3C. INSIGHTS CARDS --}}
    <div class="row g-3 mb-4 animate-up" style="animation-delay: 0.4s">
        {{-- Top Kategori --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-muted text-uppercase small fw-bold ls-1 mb-1">Kategori Terbanyak</p>
                            <h4 class="fw-black mb-0 text-dark">
                                {{ $kategoriTerbanyak?->kategori->nama_kategori ?? 'N/A' }}
                            </h4>
                        </div>
                        <div class="stat-icon">
                            <i class="bi bi-star-fill text-gold"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center small text-muted">
                        <i class="bi bi-people-fill me-1"></i>
                        <strong>{{ $kategoriTerbanyak?->total ?? 0 }} undangan</strong> dari kategori ini
                    </div>
                </div>
            </div>
        </div>

        {{-- Hari Ini Summary --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-muted text-uppercase small fw-bold ls-1 mb-1">Aktivitas Hari Ini</p>
                            <h4 class="fw-black mb-0 text-dark">{{ $tamuHadirHariIni }} / {{ $tamuHariIni }}</h4>
                        </div>
                        <div class="stat-icon" style="background: rgba(40, 167, 69, 0.1); color: #28a745;">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                    </div>
                    <div class="d-flex align-items-center small text-muted">
                        <i class="bi bi-clock-history me-1"></i>
                        <strong>{{ $tamuHadirHariIni }} hadir</strong> dari {{ $tamuHariIni }} undangan hari ini
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 4. CHART & LIVE FEED (Split Layout) --}}
    <div class="row g-4 mb-4">
        {{-- Left: Main Traffic Chart --}}
        <div class="col-lg-8 animate-up" style="animation-delay: 0.5s">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 py-3 px-4 rounded-top-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold mb-0 text-dark">Statistik Kedatangan</h5>
                        <small class="text-muted">Visualisasi traffic tamu per jam</small>
                    </div>
                    {{-- Interactive Filters --}}
                    <div class="d-flex bg-light rounded-pill p-1">
                        <button class="btn-filter active" onclick="updateChart('day', this)">Hari Ini</button>
                        <button class="btn-filter" onclick="updateChart('week', this)">Minggu</button>
                        <button class="btn-filter" onclick="updateChart('month', this)">Bulan</button>
                    </div>
                </div>
                <div class="card-body px-4">
                    <div style="height: 350px; width: 100%;">
                        <canvas id="trafficChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Recent Activity & Donut --}}
        <div class="col-lg-4 animate-up" style="animation-delay: 0.6s">
            {{-- Donut Mini --}}
            <div class="card border-0 shadow-sm rounded-4 mb-3">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center mb-3">
                        <div style="width: 80px; height: 80px;">
                            <canvas id="miniDonut"></canvas>
                        </div>
                        <div class="ms-3">
                            <h5 class="fw-bold mb-0 text-dark">{{ $persenKehadiran }}%</h5>
                            <p class="small text-muted mb-0">Total Kursi Terisi</p>
                        </div>
                    </div>
                    {{-- Waktu Check-in Info --}}
                    @if($waktCheckIn && $waktCheckIn->waktu_pertama)
                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <small class="text-muted fw-semibold">
                                <i class="bi bi-clock-history me-1 text-gold"></i>Check-in Pertama
                            </small>
                            <span class="badge bg-light text-dark">
                                {{ \Carbon\Carbon::parse($waktCheckIn->waktu_pertama)->format('H:i') }} WIB
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted fw-semibold">
                                <i class="bi bi-clock me-1 text-gold"></i>Check-in Terakhir
                            </small>
                            <span class="badge bg-light text-dark">
                                {{ \Carbon\Carbon::parse($waktCheckIn->waktu_terakhir)->format('H:i') }} WIB
                            </span>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Activity Feed --}}
            <div class="card border-0 shadow-sm rounded-4 h-auto">
                <div class="card-header bg-white border-0 py-3 px-4 rounded-top-4">
                    <h6 class="fw-bold mb-0 text-dark">Aktivitas Terbaru (Check-in)</h6>
                </div>
                <div class="card-body px-4 pt-0 pb-2">
                    <div class="activity-list">
                        {{-- Real Data from Database --}}
                        @if($recentCheckIn && count($recentCheckIn) > 0)
                            @foreach($recentCheckIn as $item)
                            <div class="activity-item">
                                <div class="avatar-circle bg-success bg-opacity-10 text-success">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0 text-dark fw-bold fs-6">{{ $item->nama }}</h6>
                                    <small class="text-muted">
                                        {{ $item->kategori->nama_kategori ?? 'Umum' }} •
                                        <i class="bi bi-people-fill me-1"></i>{{ $item->jumlah_tamu }} Pax
                                    </small>
                                </div>
                                <small class="text-muted fw-bold">
                                    {{ $item->updated_at->diffForHumans() }}
                                </small>
                            </div>
                            @endforeach
                        @else
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-inbox display-6 mb-2"></i>
                                <p class="small mb-0">Belum ada tamu yang hadir hari ini</p>
                            </div>
                        @endif

                         <div class="mt-3 text-center pb-2">
                            <a href="{{ route('dashboard.datatamudatang') }}" class="text-decoration-none small fw-bold text-maroon">Lihat Semua Aktivitas</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 5. QUICK MENU GRID --}}
    <h6 class="text-uppercase text-muted fw-bold ls-1 mb-3 animate-up" style="animation-delay: 0.7s">Akses Cepat</h6>
   <div class="row g-3 animate-up" style="animation-delay: 0.8s">
    {{-- Database --}}
    <div class="col-6 col-md-3">
        <a href="{{ route('dashboard.daftartamu') }}"
           class="btn btn-white w-100 p-3 shadow-sm border rounded-4 d-flex align-items-center justify-content-center gap-2 text-dark text-decoration-none"
           style="transition: 0.3s; border-color: #eee !important;">
            <i class="bi bi-database fs-5 text-gold"></i>
            <span class="fw-bold">Database</span>
        </a>
    </div>

    {{-- Scanner --}}
    <div class="col-6 col-md-3">
        <a href="{{ route('dashboard.scanqr') }}"
           class="btn w-100 p-3 shadow-sm rounded-4 d-flex align-items-center justify-content-center gap-2 text-white text-decoration-none"
           style="background: linear-gradient(135deg, #580816 0%, #2b0308 100%); transition: 0.3s;">
            <i class="bi bi-qr-code fs-5 text-gold"></i>
            <span class="fw-bold">Scanner</span>
        </a>
    </div>

    {{-- Laporan --}}
    <div class="col-6 col-md-3">
        <a href="{{ route('dashboard.laporan') }}"
           class="btn btn-white w-100 p-3 shadow-sm border rounded-4 d-flex align-items-center justify-content-center gap-2 text-dark text-decoration-none"
           style="transition: 0.3s; border-color: #eee !important;">
            <i class="bi bi-file-earmark-text fs-5 text-gold"></i>
            <span class="fw-bold">Laporan</span>
        </a>
    </div>

    {{-- Setting --}}
    <div class="col-6 col-md-3">
        <a href="#"
           class="btn btn-white w-100 p-3 shadow-sm border rounded-4 d-flex align-items-center justify-content-center gap-2 text-dark text-decoration-none"
           style="transition: 0.3s; border-color: #eee !important;">
            <i class="bi bi-gear fs-5 text-gold"></i>
            <span class="fw-bold">Setting</span>
        </a>
    </div>
</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // --- 1. Realtime Clock ---
    function updateClock() {
        const now = new Date();
        document.getElementById('realtimeClock').innerText = now.toLocaleTimeString('id-ID', { hour12: false });
    }
    setInterval(updateClock, 1000);
    updateClock();

    // --- 2. Chart Configuration (Main) ---
    const ctx = document.getElementById('trafficChart').getContext('2d');

    // Create Gradient
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(197, 160, 89, 0.3)');
    gradient.addColorStop(1, 'rgba(197, 160, 89, 0)');

    // Data dari server PHP
    const jamLabels = @json($jam_labels);
    const jamData = @json($jam_data);

    let trafficChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: jamLabels,
            datasets: [{
                label: 'Tamu Hadir',
                data: jamData,
                borderColor: '#c5a059',
                backgroundColor: gradient,
                borderWidth: 3,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#c5a059',
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#2b0308',
                    titleColor: '#c5a059',
                    bodyColor: '#fff',
                    padding: 10,
                    cornerRadius: 8
                }
            },
            scales: {
                y: { grid: { borderDash: [5, 5], color: '#f0f0f0' }, beginAtZero: true },
                x: { grid: { display: false } }
            }
        }
    });

    // --- 3. Interactive Filter Logic ---
    // Optimasi: Gunakan event object daripada inline onclick
    function updateChart(period, element) {
        // Hapus kelas active dari semua tombol
        document.querySelectorAll('.btn-filter').forEach(btn => btn.classList.remove('active'));
        // Tambahkan ke tombol yang diklik
        element.classList.add('active');

        // Simulasi perubahan data berdasarkan periode
        let newData = [];
        let newLabels = [];

        if(period === 'day') {
            // Gunakan data real dari server
            newLabels = jamLabels;
            newData = jamData;
        } else if (period === 'week') {
            // Data per hari dalam minggu ini
            newLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
            // Data disimulasikan dari variabel yang ada di server
            newData = [
                {{ \App\Models\Tamu::where('status_datang', 1)->whereBetween('updated_at', [\Carbon\Carbon::now()->startOfWeek()->addDay(0)->startOfDay(), \Carbon\Carbon::now()->startOfWeek()->addDay(0)->endOfDay()])->count() }},
                {{ \App\Models\Tamu::where('status_datang', 1)->whereBetween('updated_at', [\Carbon\Carbon::now()->startOfWeek()->addDay(1)->startOfDay(), \Carbon\Carbon::now()->startOfWeek()->addDay(1)->endOfDay()])->count() }},
                {{ \App\Models\Tamu::where('status_datang', 1)->whereBetween('updated_at', [\Carbon\Carbon::now()->startOfWeek()->addDay(2)->startOfDay(), \Carbon\Carbon::now()->startOfWeek()->addDay(2)->endOfDay()])->count() }},
                {{ \App\Models\Tamu::where('status_datang', 1)->whereBetween('updated_at', [\Carbon\Carbon::now()->startOfWeek()->addDay(3)->startOfDay(), \Carbon\Carbon::now()->startOfWeek()->addDay(3)->endOfDay()])->count() }},
                {{ \App\Models\Tamu::where('status_datang', 1)->whereBetween('updated_at', [\Carbon\Carbon::now()->startOfWeek()->addDay(4)->startOfDay(), \Carbon\Carbon::now()->startOfWeek()->addDay(4)->endOfDay()])->count() }},
                {{ \App\Models\Tamu::where('status_datang', 1)->whereBetween('updated_at', [\Carbon\Carbon::now()->startOfWeek()->addDay(5)->startOfDay(), \Carbon\Carbon::now()->startOfWeek()->addDay(5)->endOfDay()])->count() }},
                {{ \App\Models\Tamu::where('status_datang', 1)->whereBetween('updated_at', [\Carbon\Carbon::now()->startOfWeek()->addDay(6)->startOfDay(), \Carbon\Carbon::now()->startOfWeek()->addDay(6)->endOfDay()])->count() }}
            ];
        } else {
            // Data per minggu dalam bulan ini
            newLabels = ['M1', 'M2', 'M3', 'M4'];
            newData = [150, 230, 180, 320]; // Ganti dengan logika data bulanan yang sebenarnya
        }

        trafficChart.data.labels = newLabels;
        trafficChart.data.datasets[0].data = newData;
        trafficChart.update();
    }

    // --- 4. Mini Donut Chart ---
    const ctxMini = document.getElementById('miniDonut').getContext('2d');
    new Chart(ctxMini, {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Sisa'],
            datasets: [{
                data: [{{ $tamuHadir }}, {{ $tamuBelumHadir }}],
                backgroundColor: ['#c5a059', '#e9ecef'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%',
            plugins: { legend: { display: false }, tooltip: { enabled: false } }
        }
    });
</script>

@endsection
