@php
    $nama_tamu = request()->get('tamu', 'Tamu Spesial');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Wedding of {{ $undangan->nama_mempelai }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&family=Great+Vibes&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* --- THEME VARIABLES --- */
        :root {
            --primary-gold: #aa8453;
            --accent-gold: #d4af37;
            --dark-text: #2b2b2b;
            --cream-bg: #fdfcf8;
            --glass-bg: rgba(255, 255, 255, 0.15);
            --glass-border: rgba(255, 255, 255, 0.3);
        }

        body {
            font-family: 'Montserrat', sans-serif;
            background: var(--cream-bg);
            color: var(--dark-text);
            overflow-x: hidden;
        }

        /* --- TYPOGRAPHY --- */
        .font-serif { font-family: 'Cormorant Garamond', serif; }
        .font-script { font-family: 'Great Vibes', cursive; }
        .text-gold { color: var(--primary-gold); }
        .ls-1 { letter-spacing: 1px; }
        .ls-3 { letter-spacing: 3px; }

        /* --- PRELOADER --- */
        #preloader {
            position: fixed; top: 0; left: 0; right: 0; bottom: 0;
            background: #fff; z-index: 99999;
            display: flex; justify-content: center; align-items: center;
            transition: opacity 0.8s ease-out;
        }
        .heart-beat {
            color: var(--primary-gold); font-size: 3rem;
            animation: heartBeat 1.5s infinite;
        }
        @keyframes heartBeat {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        /* --- COVER SECTION --- */
        .cover-section {
            background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1515934751635-c81c6bc9a2d8?q=80&w=2070&auto=format&fit=crop');
            background-size: cover; background-position: center;
            min-height: 100vh; position: relative;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden;
        }

        /* Falling Petals Effect */
        #petals-container {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            overflow: hidden; pointer-events: none; z-index: 1;
        }
        .petal {
            position: absolute; background: rgba(255, 255, 255, 0.8);
            border-radius: 150% 0 150% 0; animation: fall linear infinite;
        }
        @keyframes fall {
            0% { opacity: 0; top: -10%; transform: translateX(0) rotate(0deg); }
            10% { opacity: 1; }
            100% { opacity: 0; top: 100%; transform: translateX(100px) rotate(360deg); }
        }

        /* Sticky Desktop Cover */
        @media (min-width: 992px) {
            .cover-section { position: sticky; top: 0; height: 100vh; z-index: 10; }
        }

        /* --- COMPONENTS --- */
        .glass-card {
            background: var(--glass-bg); backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid var(--glass-border);
            border-radius: 24px; box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }
        .glass-card:hover { transform: translateY(-5px); }

        .detail-wrapper {
            background: #fff; min-height: 100vh;
            border-radius: 40px 0 0 40px; position: relative; z-index: 20;
            box-shadow: -15px 0 40px rgba(0,0,0,0.08);
            background-image: radial-gradient(#d4af37 0.5px, transparent 0.5px);
            background-size: 20px 20px;
        }

        .content-box {
            background: rgba(255, 255, 255, 0.96);
            border-radius: 20px; padding: 30px;
        }

        .btn-gold {
            background: linear-gradient(135deg, var(--primary-gold), #8a6a3d);
            color: white; border: none; padding: 14px 45px;
            border-radius: 50px; text-transform: uppercase;
            letter-spacing: 1.5px; font-size: 0.8rem; font-weight: 600;
            box-shadow: 0 10px 20px rgba(170, 132, 83, 0.3);
            transition: all 0.3s;
        }
        .btn-gold:hover {
            transform: translateY(-3px); box-shadow: 0 15px 25px rgba(170, 132, 83, 0.4);
            color: #fff;
        }

        /* --- MUSIC FAB --- */
        .music-fab {
            position: fixed; bottom: 30px; left: 30px;
            width: 50px; height: 50px; background: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15); z-index: 9999;
            cursor: pointer; border: 2px solid var(--primary-gold); color: var(--primary-gold);
            transition: all 0.3s;
        }
        .music-fab:hover { transform: scale(1.1); }
        .spin-animation { animation: spin 4s linear infinite; }
        @keyframes spin { 100% { transform: rotate(360deg); } }

        /* --- FORM & INPUTS --- */
        .form-control {
            padding: 14px; border: 1px solid #eee; background-color: #fdfdfd;
            border-radius: 12px; transition: all 0.3s; font-size: 0.95rem;
        }
        .form-control:focus {
            border-color: var(--primary-gold);
            box-shadow: 0 0 0 4px rgba(170, 132, 83, 0.1);
            background-color: #fff;
        }

        /* --- COUNTDOWN --- */
        .countdown-box {
            background: var(--primary-gold); color: white;
            padding: 10px; border-radius: 10px; min-width: 70px;
            box-shadow: 0 5px 15px rgba(170, 132, 83, 0.2);
        }

        /* --- MOBILE TWEAKS --- */
        @media (max-width: 991px) {
            .detail-wrapper { border-radius: 30px 30px 0 0; margin-top: -50px; }
            .music-fab { bottom: 20px; left: 20px; }
            .display-1 { font-size: 3.5rem; }
        }
    </style>
</head>

<body>

    <div id="preloader">
        <div class="text-center">
            <i class="bi bi-heart-fill heart-beat mb-3 d-block"></i>
            <span class="font-script text-gold fs-2">Loading Invitation...</span>
        </div>
    </div>

    <audio id="bg-music" loop>
        <source src="https://cdn.pixabay.com/audio/2022/03/15/audio_73229b4089.mp3" type="audio/mpeg">
    </audio>
    <div class="music-fab" onclick="toggleMusic()" title="Play/Pause Music">
        <i class="bi bi-disc-fill fs-4" id="music-icon"></i>
    </div>

    <div class="container-fluid p-0">
        <div class="row g-0">

            <div class="col-lg-7 cover-section">
                <div id="petals-container"></div> <div class="text-center text-white p-4 w-100" style="position: relative; z-index: 2;">
                    <div data-aos="fade-down" data-aos-duration="1200">
                        <p class="text-uppercase ls-3 small mb-3 animate__animated animate__fadeInDown">The Wedding of</p>
                        <h1 class="font-script display-1 mb-4 animate__animated animate__zoomIn animate__delay-1s"
                            style="text-shadow: 2px 2px 10px rgba(0,0,0,0.3);">
                            {{ $undangan->nama_mempelai }}
                        </h1>
                    </div>

                    <div class="glass-card p-4 p-md-5 mx-auto mt-5" style="max-width: 450px;" data-aos="fade-up" data-aos-delay="400">
                        <p class="mb-2 text-white-50 small text-uppercase ls-1">Kepada Yth. Bapak/Ibu/Saudara/i</p>
                        <h2 class="fw-bold font-serif mb-4 text-white">{{ $nama_tamu }}</h2>

                        <a href="#detail-content" onclick="playMusicFirst()" class="btn btn-gold w-100 shadow-lg">
                            <i class="bi bi-envelope-open-heart me-2"></i> Buka Undangan
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="detail-wrapper p-3 p-md-2" id="detail-content">
                    <div class="content-box shadow-sm h-100">

                        <div class="text-center mb-5 pt-2" data-aos="fade-up">
                            <a href="{{ url()->previous() }}" class="text-muted text-decoration-none small mb-4 d-inline-block opacity-75">
                                <i class="bi bi-arrow-left me-1"></i> Kembali
                            </a>
                            <h5 class="text-gold text-uppercase ls-3 fw-bold">{{ $undangan->nama_kategori }}</h5>
                            <div class="d-flex justify-content-center align-items-center gap-2 my-3">
                                <span style="height: 1px; width: 30px; background: var(--primary-gold);"></span>
                                <i class="bi bi-heart-fill text-gold small"></i>
                                <span style="height: 1px; width: 30px; background: var(--primary-gold);"></span>
                            </div>
                            <p class="text-muted px-2 fst-italic font-serif fs-5">
                                "Maha Suci Allah yang telah menciptakan makhluk-Nya berpasang-pasangan. Ya Allah rahmatilah pernikahan kami."
                            </p>
                        </div>

                        <div class="card border-0 shadow-sm rounded-4 mb-5 overflow-hidden" data-aos="zoom-in-up">
                            <div class="card-body text-center p-4 p-md-5" style="background: linear-gradient(to bottom right, #fffdf7, #fff);">
                                <div class="mb-4">
                                    <div class="d-inline-block p-3 rounded-circle mb-3" style="background: rgba(170, 132, 83, 0.1);">
                                        <i class="bi bi-calendar-check fs-2 text-gold"></i>
                                    </div>
                                    <h3 class="font-serif fw-bold text-dark mb-1">
                                        {{ \Carbon\Carbon::parse($undangan->tanggal_acara)->format('d F Y') }}
                                    </h3>
                                    <p class="text-muted small text-uppercase ls-1">Pukul {{ $undangan->jam_acara }} WIB - Selesai</p>
                                </div>

                                <input type="hidden" id="event-date" value="{{ \Carbon\Carbon::parse($undangan->tanggal_acara)->format('Y-m-d H:i:s') }}">
                                <div id="countdown" class="d-flex justify-content-center gap-2 gap-md-3 my-4"></div>

                                <div class="border-top my-4 w-50 mx-auto"></div>

                                <div class="mb-2">
                                    <i class="bi bi-geo-alt-fill fs-4 text-danger mb-2 d-block"></i>
                                    <p class="fw-bold mb-3 text-dark">{{ $undangan->lokasi_acara }}</p>
                                    <a href="https://maps.google.com/?q={{ $undangan->lokasi_acara }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-pill px-4">
                                        <i class="bi bi-map me-1"></i> Lihat Google Maps
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="mb-5 px-md-3" data-aos="fade-up">
                            <div class="text-center mb-4">
                                <h4 class="font-serif fw-bold">Konfirmasi Kehadiran</h4>
                                <p class="text-muted small">Mohon mengisi data berikut untuk reservasi tempat.</p>
                            </div>

                            @if(session('success'))
                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        Swal.fire({
                                            icon: 'success', title: 'Berhasil!',
                                            text: "{{ session('success') }}",
                                            confirmButtonColor: '#aa8453'
                                        });
                                    });
                                </script>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger border-0 shadow-sm rounded-3">
                                    <ul class="mb-0 small ps-3">
                                        @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form id="rsvp-form" action="{{ route('undangan.tamu.store', $undangan->id_kategori) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="fw-bold small text-gold mb-1">NAMA LENGKAP</label>
                                    <input type="text" name="nama" class="form-control" placeholder="Nama Tamu Undangan" required>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold small text-gold mb-1">ALAMAT EMAIL</label>
                                    <input type="email" name="email" class="form-control" placeholder="email@address.com" required>
                                </div>
                                <div class="mb-3">
                                    <label class="fw-bold small text-gold mb-1">NO. WHATSAPP</label>
                                    <input type="text" name="no_telp" class="form-control" placeholder="08xxxxxxxxxx" required>
                                </div>
                                <div class="mb-4">
                                    <label class="fw-bold small text-gold mb-1">JUMLAH TAMU</label>
                                    <input type="number" name="jumlah_tamu" class="form-control" placeholder="1" value="1" min="1" required>
                                </div>
                                <input type="hidden" name="id_kategori" value="{{ $undangan->id_kategori }}">

                                <button class="btn btn-gold w-100 fw-bold py-3 shadow-sm">
                                    <i class="bi bi-send-fill me-2"></i> KIRIM KONFIRMASI
                                </button>
                            </form>

                            @if(session('tamu_barcode'))
                            <div class="mt-5 text-center" id="qr-result" data-aos="zoom-in">
                                <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                                    <div class="card-header bg-gradient bg-warning text-white py-3" style="background: linear-gradient(135deg, #aa8453, #d4af37);">
                                        <h5 class="fw-bold mb-0 font-serif"><i class="bi bi-ticket-perforated me-2"></i>Akses Masuk</h5>
                                    </div>
                                    <div class="card-body p-4 bg-white">
                                        <p class="small text-muted mb-1 text-uppercase fw-bold ls-1">Nama Tamu</p>
                                        <h4 class="font-serif fw-bold mb-3">{{ session('tamu_nama') }}</h4>

                                        <div class="p-3 d-inline-block rounded-4 border bg-light mb-3">
                                            <img id="qrImage"
                                                 src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ urlencode(session('tamu_barcode')) }}"
                                                 alt="QR Code" class="img-fluid" style="max-width: 180px;">
                                        </div>

                                        <p class="small text-muted fst-italic mb-3">Tunjukkan QR Code ini di meja penerima tamu.</p>

                                        <button onclick="downloadQR()" class="btn btn-outline-dark rounded-pill w-100">
                                            <i class="bi bi-download me-1"></i> Simpan Tiket (PDF)
                                        </button>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <footer class="text-center mt-auto pt-5 pb-3 border-top">
                            <h2 class="font-script text-gold mb-1">{{ $undangan->nama_mempelai }}</h2>
                            <small class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 2px;">Wedding Invitation Series</small>
                            <div class="mt-2 text-muted" style="font-size: 0.65rem;">© {{ date('Y') }} All Rights Reserved</div>
                        </footer>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
@if(session('success') || session('tamu_barcode'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // 2. Logika Scroll Otomatis ke QR Code
            // Kita cek apakah elemen qr-result ada di halaman
            const qrElement = document.getElementById('qr-result');

            if (qrElement) {
                // Kita beri jeda sedikit (setTimeout) agar Preloader selesai dulu
                // dan animasi elemen QR code (AOS) siap ditampilkan
                setTimeout(() => {
                    qrElement.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                    // Opsional: Tambahkan efek highlight agar tamu fokus
                    qrElement.classList.add('animate__animated', 'animate__pulse');
                }, 1500); // 1.5 detik (menunggu preloader hilang)
            }
        });
    </script>
@endif
    <script>
        // 1. PRELOADER & AOS
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            setTimeout(() => {
                preloader.style.opacity = '0';
                setTimeout(() => {
                    preloader.style.display = 'none';
                    AOS.refresh();
                }, 800);
            }, 1000);
        });

        // 2. PETALS ANIMATION
        function createPetals() {
            const container = document.getElementById('petals-container');
            for (let i = 0; i < 15; i++) {
                const petal = document.createElement('div');
                petal.classList.add('petal');
                petal.style.width = petal.style.height = (Math.random() * 10 + 5) + 'px';
                petal.style.left = (Math.random() * 100) + '%';
                petal.style.animationDuration = (Math.random() * 5 + 5) + 's';
                petal.style.animationDelay = (Math.random() * 5) + 's';
                container.appendChild(petal);
            }
        }
        createPetals();

        // 3. MUSIC PLAYER
        const audio = document.getElementById('bg-music');
        const fab = document.querySelector('.music-fab');
        const icon = document.getElementById('music-icon');
        let isPlaying = false;

        function toggleMusic() {
            if (isPlaying) {
                audio.pause();
                fab.classList.remove('spin-animation');
                icon.className = 'bi bi-disc-fill fs-4';
            } else {
                audio.play();
                fab.classList.add('spin-animation');
                icon.className = 'bi bi-pause-fill fs-4';
            }
            isPlaying = !isPlaying;
        }

        function playMusicFirst() {
            if (!isPlaying) toggleMusic();
        }

        AOS.init({ once: true, duration: 1000, offset: 50 });

        // 4. COUNTDOWN
        const eventDateStr = document.getElementById('event-date').value;
        if(eventDateStr) {
            const eventTime = new Date(eventDateStr).getTime();
            const timer = setInterval(() => {
                const now = new Date().getTime();
                const diff = eventTime - now;

                if (diff < 0) {
                    clearInterval(timer);
                    document.getElementById("countdown").innerHTML = "<div class='badge bg-dark py-2 px-4'>Acara Selesai</div>";
                    return;
                }
                const d = Math.floor(diff / (1000 * 60 * 60 * 24));
                const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const s = Math.floor((diff % (1000 * 60)) / 1000);

                const template = (val, label) => `
                    <div class="countdown-box text-center">
                        <h4 class="fw-bold mb-0 font-serif">${val}</h4><small style="font-size:0.6rem">${label}</small>
                    </div>`;

                document.getElementById("countdown").innerHTML =
                    template(d, 'HARI') + template(h, 'JAM') + template(m, 'MENIT') + template(s, 'DETIK');
            }, 1000);
        }

        // 5. PDF GENERATOR
        function downloadQR() {
            const img = document.getElementById('qrImage');
            if (!img) return;

            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF('p', 'mm', 'a6');
            const image = new Image();
            image.crossOrigin = "anonymous";
            image.src = img.src;

            image.onload = function () {
                pdf.setFillColor(255, 253, 247);
                pdf.rect(0, 0, 105, 148, 'F');
                pdf.setFont("helvetica", "bold");
                pdf.setTextColor(170, 132, 83);
                pdf.setFontSize(14);
                pdf.text("TICKET ACCESS", 52.5, 20, { align: 'center' });

                pdf.setTextColor(0, 0, 0);
                pdf.setFontSize(10);
                pdf.setFont("helvetica", "normal");
                pdf.text("Nama Tamu:", 52.5, 35, { align: 'center' });
                pdf.setFontSize(12);
                pdf.setFont("helvetica", "bold");
                pdf.text("{{ session('tamu_nama') }}", 52.5, 42, { align: 'center' });

                pdf.addImage(image, 'PNG', 27.5, 50, 50, 50);
                pdf.setFontSize(8);
                pdf.setTextColor(150, 150, 150);
                pdf.text("Tunjukkan tiket ini saat masuk", 52.5, 120, { align: 'center' });
                pdf.save("TIKET-MASUK.pdf");
            };
        }
    </script>
</body>
</html>
