<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | Undangan Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Cinzel:wght@400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            /* --- COLOR PALETTE PREMIUM --- */
            --primary-gold: #c5a059;       /* Emas yang lebih soft/mewah */
            --primary-gold-light: #e6c88b;
            --sidebar-gradient-start: #580816; /* Merah Maroon Gelap */
            --sidebar-gradient-end: #2b0308;   /* Mendekati Hitam */
            --bg-body: #fdfbf7;            /* Cream Kertas Mewah */
            --glass-white: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(255, 255, 255, 0.4);
            --text-dark: #2c3e50;
            --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.05);
            --shadow-gold: 0 5px 15px rgba(197, 160, 89, 0.2);
        }

        body {
            background-color: var(--bg-body);
            /* Pattern Halus */
            background-image:
                radial-gradient(var(--primary-gold) 0.5px, transparent 0.5px),
                radial-gradient(var(--primary-gold) 0.5px, var(--bg-body) 0.5px);
            background-size: 30px 30px;
            font-family: 'Lato', sans-serif;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* --- Typography Upgrade --- */
        h1, h2, h3, h4, h5, h6, .brand-text {
            font-family: 'Playfair Display', serif;
        }

        .clock-font {
            font-family: 'Cinzel', serif; /* Font baru untuk jam */
            font-weight: 700;
        }

        /* --- Sidebar Mewah --- */
        .sidebar {
            position: fixed;
            top: 0; bottom: 0; left: 0;
            z-index: 1050;
            padding: 0;
            /* Gradient Deep Maroon */
            background: linear-gradient(180deg, var(--sidebar-gradient-start) 0%, var(--sidebar-gradient-end) 100%);
            color: white;
            box-shadow: 10px 0 30px rgba(88, 8, 22, 0.3);
            border-right: 1px solid rgba(197, 160, 89, 0.1);
            overflow-y: auto;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            overflow-x: hidden;
        }

        /* Scrollbar Sidebar Custom */
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-track { background: transparent; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(197, 160, 89, 0.3); border-radius: 10px; }

        /* --- LOGO AREA --- */
        .logo-container {
            position: relative;
            padding: 2.5rem 1rem 1.5rem 1rem;
            background: rgba(0,0,0,0.1); /* Sedikit gelap di area logo */
            margin-bottom: 10px;
        }

        .brand-text {
            background: linear-gradient(to right, #e6c88b, #fff, #e6c88b);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-weight: 700;
            letter-spacing: 1px;
            text-shadow: 0 2px 10px rgba(197, 160, 89, 0.3);
        }

        /* Burung */
        .bird-wrapper {
            position: absolute;
            top: 20%;
            left: -50px;
            width: 30px;
            opacity: 0.6;
            animation: flyAcross 15s linear infinite;
            pointer-events: none;
            z-index: 1;
        }
        .bird-svg { fill: var(--primary-gold); }

        @keyframes flyAcross {
            0% { transform: translateX(-50px) translateY(0) scale(0.5); opacity: 0; }
            10% { opacity: 0.8; }
            50% { transform: translateX(150px) translateY(-10px) scale(0.6); }
            100% { transform: translateX(350px) translateY(0) scale(0.4); opacity: 0; }
        }

        /* --- Navigation Links --- */
        .sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            margin: 4px 12px;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 2;
        }

        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.05);
            transform: translateX(3px);
        }

        .sidebar .nav-link.active {
            color: #fff;
            /* Efek Active Glassy Gold */
            background: linear-gradient(90deg, rgba(197, 160, 89, 0.25), transparent);
            border-left: 3px solid var(--primary-gold);
            box-shadow: var(--shadow-gold);
        }

        .sidebar .nav-link i {
            font-size: 1.1rem;
            color: var(--primary-gold-light);
            transition: 0.3s;
        }

        .sidebar .nav-link.active i {
            color: #fff;
            filter: drop-shadow(0 0 5px var(--primary-gold));
        }

        /* Tombol Kembali */
        .nav-link.home-btn {
            background: rgba(197, 160, 89, 0.1);
            border: 1px dashed rgba(197, 160, 89, 0.4);
            margin-bottom: 2rem;
            justify-content: center;
        }
        .nav-link.home-btn:hover {
            background: var(--primary-gold);
            border-color: var(--primary-gold);
            color: #380005;
        }
        .nav-link.home-btn:hover i { color: #380005; }

        /* --- Main Content Layout --- */
        .main-content {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            width: 100%;
            transition: margin-left 0.4s ease;
            position: relative;
        }


        .sidebar-overlay.show { display: block; opacity: 1; }

        @media (min-width: 992px) {
            .sidebar { left: 0; width: 260px; }
            .main-content { margin-left: 260px; width: calc(100% - 260px); }
        }

        /* --- Top Navbar (Glassmorphism) --- */
        .top-navbar {
            background: var(--glass-white);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            padding: 15px 30px;
            margin: 0;
            border-bottom: 1px solid rgba(255,255,255,0.5);
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            z-index: 1000;
        }

        .date-time-widget { line-height: 1.1; }
        .live-clock { color: var(--sidebar-gradient-start); font-size: 1.6rem; letter-spacing: 1px; }
        .live-date { font-size: 0.75rem; color: #888; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; }

        .user-profile {
            padding: 5px 15px;
            border-radius: 50px;
            border: 1px solid rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        .user-profile:hover {
            background: white;
            box-shadow: var(--shadow-soft);
        }

        /* --- Card Content (Kertas Mewah) --- */

        .content-card::after {
            content: '';
            position: absolute;
            top: 0; left: 20px; right: 20px; height: 1px;
            background: linear-gradient(90deg, transparent, var(--primary-gold), transparent);
            opacity: 0.5;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* --- Buttons Custom --- */
        .btn-danger-custom {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255,255,255,0.1);
            color: #ffcccc;
            border-radius: 50px; /* Fully rounded */
            transition: 0.3s;
        }
        .btn-danger-custom:hover {
            background: #a71d2a;
            color: white;
            box-shadow: 0 4px 15px rgba(167, 29, 42, 0.4);
            border-color: transparent;
        }

        /* Alerts Polish */
        .alert {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .alert-info { background-color: #e3f2fd; border-left: 4px solid #2196f3; color: #0c5460; }
        .alert-success { background-color: #e8f5e9; border-left: 4px solid #4caf50; color: #1b5e20; }

        /* Sparkle Particle */
        .sparkle {
            position: absolute;
            width: 4px; height: 4px;
            border-radius: 50%;
            background-color: var(--primary-gold);
            pointer-events: none;
            z-index: 9999;
            animation: sparkleFade 1s linear forwards;
        }
        @keyframes sparkleFade {
            0% { transform: scale(1); opacity: 1; }
            100% { transform: scale(3); opacity: 0; }
        }
    </style>
</head>
<body>

<div id="sidebarOverlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>

<div class="container-fluid p-0">
    <nav id="sidebarMenu" class="sidebar d-flex flex-column">

        <div class="logo-container text-center">
            <div class="bird-wrapper">
                <svg class="bird-svg" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg">
                    <path d="M496.2 34.6c-21.6-18.1-54.5-13.6-76 4.3l-59 49.2c-5.8 4.8-12.7 8.3-20.2 10.1l-108.6 25.5c-30.7 7.2-57 26.2-72.9 53.3L122.9 240H40c-22.1 0-40 17.9-40 40s17.9 40 40 40h201.2l-33.8 63.4c-9.5 17.7-10.7 38.7-3.3 57.5s22.4 32.2 41.7 36.5l140.4 31.2c22 4.9 44.4-7.2 52.8-28.2 1.4-3.5 2.3-7.2 2.7-11L482.3 84.7c1.7-19.1-8-38.1-25.1-50.1zM348 320c-13.3 0-24-10.7-24-24s10.7-24 24-24 24 10.7 24 24-10.7 24-24 24z"/>
                </svg>
            </div>

            <div class="mb-2 position-relative" style="z-index: 10;">
                <i class="bi bi-gem" style="color: var(--primary-gold); font-size: 2.2rem; filter: drop-shadow(0 0 15px rgba(197, 160, 89, 0.6));"></i>
            </div>

            <h6 class="brand-text mb-0 fs-4">The Wedding</h6>
            <small style="color: rgba(255,255,255,0.5); font-size: 0.65rem; letter-spacing: 3px; text-transform: uppercase;">Digital Invitation</small>

            <div class="mt-3 mx-auto" style="width: 50px; height: 1px; background: linear-gradient(90deg, transparent, var(--primary-gold), transparent);"></div>
        </div>

        <ul class="nav flex-column mb-auto px-2 mt-2">
            <li class="nav-item">
                <a class="nav-link home-btn" href="{{ url('/') }}">
                    <i class="bi bi-arrow-left"></i> <span>Kembali ke Beranda</span>
                </a>
            </li>

            {{-- ================= ADMIN ================= --}}
            @if(auth()->user()->role === 'admin')
                <li class="nav-item"><a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-grid-1x2"></i> <span>Dashboard</span></a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard.daftartamu') ? 'active' : '' }}" href="{{ route('dashboard.daftartamu') }}"><i class="bi bi-people"></i> <span>Data Tamu</span></a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard.dataakun') ? 'active' : '' }}" href="{{ route('dashboard.dataakun') }}"><i class="bi bi-envelope-paper-heart"></i> <span>Undangan</span></a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard.datastaf') ? 'active' : '' }}" href="{{ route('dashboard.datastaf') }}"><i class="bi bi-person-badge"></i> <span>Data Staf</span></a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard.datatamudatang') ? 'active' : '' }}" href="{{ route('dashboard.datatamudatang') }}"><i class="bi bi-check-circle"></i> <span>Tamu Hadir</span></a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard.datatamubelumdatang') ? 'active' : '' }}" href="{{ route('dashboard.datatamubelumdatang') }}"><i class="bi bi-clock-history"></i> <span>Belum Hadir</span></a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard.qrcode') ? 'active' : '' }}" href="{{ route('dashboard.qrcode') }}"><i class="bi bi-qr-code"></i> <span>Generate QR</span></a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard.scanqr') ? 'active' : '' }}" href="{{ route('dashboard.scanqr') }}"><i class="bi bi-qr-code-scan"></i> <span>Scan QR</span></a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard.laporan') ? 'active' : '' }}" href="{{ route('dashboard.laporan') }}"><i class="bi bi-file-earmark-bar-graph"></i> <span>Laporan</span></a></li>
            @endif

            {{-- ================= STAF ================= --}}
            @if(auth()->user()->role === 'staf')
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard.staf') ? 'active' : '' }}" href="{{ route('dashboard.staf') }}"><i class="bi bi-speedometer2"></i> <span>Dashboard Staf</span></a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard.scanqr') ? 'active' : '' }}" href="{{ route('dashboard.scanqr') }}"><i class="bi bi-qr-code-scan"></i> <span>Scan QR</span></a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard.datatamudatang') ? 'active' : '' }}" href="{{ route('dashboard.datatamudatang') }}"><i class="bi bi-person-check"></i> <span>Tamu Datang</span></a></li>
            @endif

            {{-- ================= TAMU ================= --}}
            @if(auth()->user()->role === 'tamu')
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard.tamu') ? 'active' : '' }}" href="{{ route('dashboard.tamu') }}"><i class="bi bi-house-heart"></i> <span>Beranda Tamu</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-qr-code"></i> <span>QR Undangan</span></a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-person"></i> <span>Profil Saya</span></a></li>
            @endif
        </ul>

        <div class="mt-4 px-4 mb-5">
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger-custom w-100 py-2">
                    <i class="bi bi-power"></i> <span class="ms-2">Logout</span>
                </button>
            </form>
        </div>
    </nav>

    <main class="main-content">
        <div class="top-navbar d-flex justify-content-between align-items-center sticky-top">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none border-0 shadow-sm rounded-circle" onclick="toggleSidebar()" style="width: 40px; height: 40px;">
                    <i class="bi bi-list fs-5" style="color: var(--sidebar-gradient-start)"></i>
                </button>

                <div class="d-flex flex-column">
                    <h4 class="mb-0" style="color: var(--sidebar-gradient-start); font-weight: 700;">@yield('title')</h4>
                    <small id="greeting-text" class="text-muted" style="font-size: 0.8rem; font-style: italic;">Selamat Datang...</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-4">
                <div class="date-time-widget text-end d-none d-md-flex flex-column">
                    <span id="live-clock" class="live-clock clock-font">00:00:00</span>
                    <span id="live-date" class="live-date">Memuat Tanggal...</span>
                </div>

                <div class="d-flex align-items-center gap-2 user-profile cursor-pointer">
                    <div class="text-end lh-1 d-none d-md-block">
                        <span class="d-block text-dark fw-bold" style="font-size: 0.9rem;">{{ auth()->user()->name ?? 'Pengguna' }}</span>
                        <span class="text-uppercase text-muted" style="font-size: 0.65rem; letter-spacing: 1px;">{{ auth()->user()->role ?? 'Role' }}</span>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name ?? 'User' }}&background=580816&color=c5a059&size=128" class="rounded-circle shadow-sm" width="42" height="42" alt="Avatar" style="border: 2px solid #fff;">
                </div>
            </div>
        </div>

        <div class="p-3 p-md-4">
            {{-- Impersonate Alert --}}
            @if(session('impersonate'))
            <div class="alert alert-info alert-dismissible fade show mb-4 d-flex align-items-center" role="alert">
                <i class="bi bi-shield-lock fs-4 me-3"></i>
                <div>
                    <strong>Mode Impersonate Aktif</strong>
                    <div class="small">Login sebagai: <strong>{{ auth()->user()->name }}</strong></div>
                </div>
                <form action="{{ route('dashboard.impersonate.exit') }}" method="POST" class="ms-auto">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">Keluar</button>
                </form>
            </div>
            @endif

            {{-- Flash Messages --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <div class="bg-success text-white rounded-circle p-2 me-3 d-flex justify-content-center align-items-center" style="width: 30px; height: 30px;">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <div>{!! session('success') !!}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-info-circle me-2"></i> {!! session('info') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="content-card p-4">
                @yield('content')
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // 1. Sidebar Toggle Logic
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebarMenu');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.toggle('mobile-open');
        overlay.classList.toggle('show');
    }

    // 2. Realtime Clock Logic
    function updateClock() {
        const now = new Date();
        const optionsDate = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };

        const timeString = now.toLocaleTimeString('id-ID', { hour12: false });
        const dateString = now.toLocaleDateString('id-ID', optionsDate);

        document.getElementById('live-clock').textContent = timeString;
        document.getElementById('live-date').textContent = dateString;

        const hour = now.getHours();
        let greeting = 'Selamat Pagi';
        if (hour >= 11 && hour < 15) greeting = 'Selamat Siang';
        else if (hour >= 15 && hour < 18) greeting = 'Selamat Sore';
        else if (hour >= 18) greeting = 'Selamat Malam';

        const userName = "{{ auth()->user()->name ?? 'Admin' }}";
        const displayName = (window.innerWidth < 768 && userName.length > 10) ? userName.substring(0, 10) + '...' : userName;

        document.getElementById('greeting-text').textContent = `${greeting}, ${displayName}`;
    }

    setInterval(updateClock, 1000);
    updateClock();

    // 3. Sparkle Effect on Mouse Move
    document.addEventListener('mousemove', function(e) {
        // Frekuensi partikel dikurangi agar tidak berat
        if(Math.random() > 0.92) {
            createSparkle(e.clientX, e.clientY);
        }
    });

    function createSparkle(x, y) {
        const sparkle = document.createElement('div');
        sparkle.classList.add('sparkle');

        // Randomize size
        const size = Math.random() * 4 + 2;
        sparkle.style.width = `${size}px`;
        sparkle.style.height = `${size}px`;
        sparkle.style.left = `${x}px`;
        sparkle.style.top = `${y}px`;

        document.body.appendChild(sparkle);

        setTimeout(() => { sparkle.remove(); }, 1000);
    }
</script>

</body>
</html>
