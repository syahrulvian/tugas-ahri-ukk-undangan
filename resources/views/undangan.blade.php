@php
    $nama_tamu = request()->get('tamu', 'Tamu Spesial');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Wedding of Syahrul & Hestina</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Great+Vibes&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary-gold: #b88a44;
            --dark-gold: #8a6225;
            --accent-cream: #fbfbf9;
            --dark-text: #2c2c2c;
            --glass-bg: rgba(255, 255, 255, 0.85);
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--accent-cream);
            color: var(--dark-text);
            overflow-x: hidden;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23b88a44' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        /* Tipografi */
        .font-serif { font-family: 'Cormorant Garamond', serif; }
        .font-script { font-family: 'Great Vibes', cursive; }
        .text-gold { color: var(--primary-gold); }

        /* Navbar Glassmorphism */
        .navbar-glass {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(184, 138, 68, 0.2);
            transition: all 0.3s ease;
        }
        .navbar-brand { font-size: 1.8rem; color: var(--primary-gold) !important; }

        /* Buttons */
        .btn-custom-outline {
            border: 1px solid var(--primary-gold);
            color: var(--primary-gold);
            border-radius: 50px;
            padding: 8px 25px;
            transition: 0.3s;
            font-size: 0.9rem;
        }
        .btn-custom-outline:hover {
            background: var(--primary-gold);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(184, 138, 68, 0.3);
        }
        .btn-custom-gold {
            background: linear-gradient(45deg, var(--primary-gold), #d4af37);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 8px 25px;
            transition: 0.3s;
        }
        .btn-custom-gold:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(184, 138, 68, 0.4);
            color: white;
        }

        /* Hero Section */
        .hero {
            position: relative;
            height: 80vh;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.5)),
                        url('https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed; /* Parallax */
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }
        .hero::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 100px;
            background: linear-gradient(to top, var(--accent-cream), transparent);
        }

        /* Card Invitation */
        .card-invitation {
            background: white;
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .card-invitation:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(184, 138, 68, 0.15);
        }
        .card-invitation::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-gold), #e6c88b, var(--primary-gold));
        }

        /* Hiasan Batik Halus di Card */
        .pattern-overlay {
            position: absolute;
            top: 0; right: 0;
            width: 100px; height: 100px;
            opacity: 0.1;
            background-image: url("data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1h2v2H1V1zm4 0h2v2H5V1zm4 0h2v2H9V1zm4 0h2v2h-2V1zm4 0h2v2h-2V1zM1 5h2v2H1V5zm4 0h2v2H5V5zm4 0h2v2H9V5zm4 0h2v2h-2V5zm4 0h2v2h-2V5zM1 9h2v2H1V9zm4 0h2v2H5V9zm4 0h2v2H9V9zm4 0h2v2h-2V9zm4 0h2v2h-2V9zM1 13h2v2H1v-2zm4 0h2v2H5v-2zm4 0h2v2H9v-2zm4 0h2v2h-2v-2zm4 0h2v2h-2v-2zM1 17h2v2H1v-2zm4 0h2v2H5v-2zm4 0h2v2H9v-2zm4 0h2v2h-2v-2zm4 0h2v2h-2v-2z' fill='%23b88a44' fill-opacity='1' fill-rule='evenodd'/%3E%3C/svg%3E");
            mask-image: linear-gradient(to bottom left, black, transparent);
            -webkit-mask-image: linear-gradient(to bottom left, black, transparent);
        }

        .badge-category {
            background-color: rgba(184, 138, 68, 0.1);
            color: var(--primary-gold);
            font-size: 0.75rem;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 5px 12px;
            border-radius: 4px;
            font-weight: 600;
        }

        /* Divider Cantik */
        .divider-custom {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 1.5rem 0;
        }
        .divider-custom::before, .divider-custom::after {
            content: "";
            flex: 1;
            border-top: 1px solid #e0e0e0;
        }
        .divider-custom i {
            margin: 0 10px;
            color: var(--primary-gold);
        }

        footer {
            background: #1a1a1a;
            color: #d4af37;
            position: relative;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-glass fixed-top">
        <div class="container">
            <a class="navbar-brand font-script" href="{{ route('undangan') }}">S & H</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-2">
                    <li class="nav-item"><a class="nav-link small text-uppercase fw-bold" href="{{ route('undangan') }}">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link small text-uppercase fw-bold active" href="{{ route('undangan') }}#undangan">Undangan</a></li>

                    @auth
                        <!-- Profile Dropdown (Logged In) -->
                        <li class="nav-item dropdown ms-lg-3">
                            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="profile-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 36px; height: 36px; font-weight: bold;">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="d-none d-lg-inline small text-uppercase fw-bold">{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-person-circle me-2"></i>Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="dropdown-item p-0">
                                        @csrf
                                        <button type="submit" class="btn btn-link dropdown-item w-100 text-start"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <!-- Login/Sign In Buttons (Not Logged In) -->
                        <li class="nav-item ms-lg-3"><a href="{{ route('login') }}" class="btn btn-custom-outline">Login</a></li>
                        <li class="nav-item"><a href="{{ route('signin') }}" class="btn btn-custom-gold">Sign In</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero">
        <div class="container" data-aos="fade-up" data-aos-duration="1500">
            <p class="text-uppercase letter-spacing-2 mb-2">The Wedding of</p>
            <h1 class="font-script display-1 mb-4">Syahrul & Hestina</h1>
            <div class="d-flex justify-content-center">
                <div style="height: 2px; width: 100px; background: white;"></div>
            </div>
            <p class="mt-4 fst-italic opacity-75">"Menciptakan kenangan indah bersama orang-orang terkasih"</p>
            <a href="#undangan" class="btn btn-outline-light rounded-pill px-4 mt-3">Lihat Acara</a>
        </div>
    </section>

    <section id="undangan" class="py-5" style="margin-top: -50px; position: relative; z-index: 2;">
        <div class="container">

            <div class="row mb-5 text-center" data-aos="fade-up">
                <div class="col-lg-8 mx-auto">
                    <span class="text-gold font-script fs-3">Our Events</span>
                    <h2 class="font-serif fw-bold display-6 mt-1">Daftar Acara Pernikahan</h2>
                    <p class="text-muted small">Silakan pilih kartu undangan di bawah ini untuk melihat detail lengkap acara.</p>
                </div>
            </div>

            <div class="row g-4">
                @forelse($undangan as $row)
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <div class="card card-invitation h-100">
                        <div class="pattern-overlay"></div>

                        <div class="card-body p-4 text-center">
                            <div class="d-flex justify-content-center mb-3">
                                <span class="badge-category">{{ $row->nama_kategori }}</span>
                            </div>

                            <h3 class="font-script text-dark display-6 mb-3">{{ $row->nama_mempelai }}</h3>

                            <div class="divider-custom">
                                <i class="bi bi-heart-fill small"></i>
                            </div>

                            <div class="row mt-4">
                                <div class="col-6 border-end">
                                    <i class="bi bi-calendar4-week text-gold fs-5 mb-2 d-block"></i>
                                    <h6 class="font-serif fw-bold mb-0">{{ \Carbon\Carbon::parse($row->tanggal_acara)->format('d M') }}</h6>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($row->tanggal_acara)->format('Y') }}</small>
                                </div>
                                <div class="col-6">
                                    <i class="bi bi-clock text-gold fs-5 mb-2 d-block"></i>
                                    <h6 class="font-serif fw-bold mb-0">{{ $row->jam_acara }}</h6>
                                    <small class="text-muted">WIB</small>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-top border-light">
                                <p class="small text-muted mb-1"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Lokasi:</p>
                                <p class="fw-bold text-dark small mb-0">{{ Str::limit($row->lokasi_acara, 30) }}</p>
                            </div>

                            <div class="bg-light p-3 mt-4 rounded-3 fst-italic text-muted small position-relative">
                                <i class="bi bi-quote fs-3 position-absolute top-0 start-0 translate-middle text-gold opacity-25"></i>
                                "{{ Str::limit($row->ucapan_harapan, 60) }}"
                            </div>
                        </div>

                        <div class="card-footer bg-white border-0 p-4 pt-0">
                            <a href="{{ route('undangan.detail', $row->id_kategori) }}" class="btn btn-custom-gold w-100 shadow-sm">
                                Buka Undangan <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                            <div class="text-center mt-3">
                                <small class="text-muted" style="font-size: 10px;">
                                    Dibuat pada: {{ \Carbon\Carbon::parse($row->created_at)->format('d F Y') }}
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12" data-aos="zoom-in">
                    <div class="text-center py-5 bg-white rounded-4 shadow-sm">
                        <div class="mb-3">
                            <i class="bi bi-envelope-paper fs-1 text-gold opacity-50"></i>
                        </div>
                        <h5 class="font-serif fw-bold">Belum Ada Undangan</h5>
                        <p class="text-muted">Saat ini belum ada daftar acara yang tersedia.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </section>

    <footer class="py-5">
        <div class="container text-center">
            <h2 class="font-script mb-3 display-5">Syahrul & Hestina</h2>
            <div class="d-flex justify-content-center gap-3 mb-4">
                <a href="#" class="text-white-50 hover-gold"><i class="bi bi-instagram fs-5"></i></a>
                <a href="#" class="text-white-50 hover-gold"><i class="bi bi-facebook fs-5"></i></a>
                <a href="#" class="text-white-50 hover-gold"><i class="bi bi-whatsapp fs-5"></i></a>
            </div>
            <p class="small text-white-50 mb-0">&copy; 2026 Wedding Invitation System. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Init Animation
        AOS.init({
            once: true,
            offset: 100,
            duration: 800,
        });

        // Navbar Scroll Effect
        window.addEventListener('scroll', function() {
            const nav = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                nav.classList.add('shadow-sm');
                nav.style.background = "rgba(255, 255, 255, 0.95)";
            } else {
                nav.classList.remove('shadow-sm');
                nav.style.background = "rgba(255, 255, 255, 0.85)";
            }
        });
    </script>
</body>
</html>
