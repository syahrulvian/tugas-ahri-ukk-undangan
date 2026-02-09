@extends('dashboard.template')

@section('title','Scan QR Code')

@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
    /* --- INTEGRASI TEMA BATIK --- */
    :root {
        --c-gold: #c5a059;
        --c-gold-light: #e6dace;
        --c-brown: #5d4037;
        --c-dark: #2b2b2b;
        --c-bg-soft: #fcfcfc;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: var(--c-bg-soft);
    }

    .font-playfair { font-family: 'Playfair Display', serif; }

    /* Main Container */
    .scanner-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        background-image: radial-gradient(#8B4513 0.5px, transparent 0.5px); /* Pola Parang Halus */
        background-size: 20px 20px;
        background-color: #f8f9fa;
        padding: 20px;
    }

    /* Card Styling - Mirip Invitation Card */
    .scanner-card {
        background: white;
        width: 100%;
        max-width: 450px; /* Sedikit diperlebar agar proporsional */
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(62, 39, 35, 0.1); /* Shadow warna coklat tipis */
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(197, 160, 89, 0.2); /* Border gold tipis */
    }

    /* Aksen Atas Card */
    .card-motif-top {
        height: 8px;
        width: 100%;
        background: linear-gradient(90deg, var(--c-brown), var(--c-gold), var(--c-brown));
    }

    .card-content {
        padding: 40px 30px;
    }

    /* Typography */
    .scanner-card h1 {
        font-family: 'Playfair Display', serif;
        font-size: 28px;
        font-weight: 700;
        color: var(--c-brown);
        margin-bottom: 10px;
    }

    .scanner-card p.subtitle {
        color: #795548;
        font-size: 14px;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .scanner-card p.subtitle::before,
    .scanner-card p.subtitle::after {
        content: '';
        height: 1px;
        width: 30px;
        background-color: var(--c-gold);
        display: block;
    }

    /* Scanner Box Customization */
    #reader {
        width: 100%;
        border-radius: 15px;
        overflow: hidden;
        margin: 0 auto 25px auto;
        border: 3px solid var(--c-gold); /* Border Gold */
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    #reader video {
        object-fit: cover;
        border-radius: 12px;
    }

    /* Alert Boxes (Result & Info) - Styled Theme */
    #result, #info {
        margin-top: 20px;
        transition: all 0.3s ease;
    }

    .alert-box {
        padding: 20px;
        border-radius: 12px;
        margin-top: 15px;
        font-size: 15px;
        text-align: left;
        border-left: 5px solid;
    }

    /* Success Theme */
    .alert-success {
        background-color: #f1f8e9;
        color: #33691e;
        border-color: #7cb342; /* Green leaf */
    }

    /* Warning Theme */
    .alert-warning {
        background-color: #fff8e1;
        color: #8d6e63;
        border-color: var(--c-gold);
    }

    /* Error Theme */
    .alert-error {
        background-color: #ffebee;
        color: #c62828;
        border-color: #ef5350;
    }

    /* User Detail Styling */
    .user-details h4 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        color: var(--c-brown);
    }

    .user-details p {
        margin: 5px 0;
        font-size: 15px;
        color: #424242;
    }

    /* Button Styling - Jawa Premium Style */
    .btn-reload {
        display: inline-block;
        margin-top: 15px;
        padding: 10px 25px;
        background: linear-gradient(135deg, #5d4037 0%, #3e2723 100%);
        color: #fff4e6;
        border-radius: 50px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        border: 1px solid #3e2723;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(93, 64, 55, 0.2);
    }

    .btn-reload:hover {
        background: linear-gradient(135deg, #795548 0%, #5d4037 100%);
        transform: translateY(-2px);
        color: white;
    }
</style>

<div class="scanner-wrapper">
    <div class="scanner-card">
        <div class="card-motif-top"></div>

        <div class="card-content">
            <h1>Scan Tamu</h1>
            <p class="subtitle">
                <i class="bi bi-qr-code-scan"></i> Arahkan kamera ke QR Code
            </p>

            <div id="reader"></div>

            <p id="result"></p>
            <div id="info"></div>
        </div>

        <div style="position: absolute; bottom: -20px; right: -20px; width: 100px; height: 100px; opacity: 0.05; background-image: radial-gradient(#3e2723 1px, transparent 1px); background-size: 10px 10px; transform: rotate(45deg);"></div>
    </div>
</div>

<audio id="beep">
    <source src="https://actions.google.com/sounds/v1/cartoon/clang_and_wobble.ogg">
</audio>

<script src="https://unpkg.com/html5-qrcode"></script>

<script>
const resultText = document.getElementById('result');
const info = document.getElementById('info');
const beep = document.getElementById('beep');

let scanner;
let scanned = false;

function onScanSuccess(decodedText) {
    if (scanned) return; // anti double scan
    scanned = true;

    // Tampilkan loading state dengan gaya font baru
    resultText.innerHTML = "<i class='bi bi-hourglass-split'></i> Memproses data...";
    resultText.style.color = "#c5a059";
    resultText.style.fontStyle = "italic";
    resultText.className = ""; // Reset class

    fetch("{{ route('dashboard.scanqr.form') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ barcode: decodedText })
    })
    .then(res => res.json())
    .then(data => {

        // Reset tampilan awal
        info.className = "alert-box animate slideIn"; // Tambahkan animasi jika ada di template utama
        resultText.style.display = 'block';
        resultText.innerHTML = ""; // Bersihkan loading

        if (data.status === 'success') {
            beep.play();

            // Styling Success
            info.classList.add('alert-success');
            resultText.style.display = 'none';

            info.innerHTML = `
                <div class="user-details text-center">
                    <div style="font-size: 3rem; color: #7cb342; margin-bottom: 10px;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                    <h4 style="margin:0 0 5px 0;">Sugeng Rawuh</h4>
                    <p style="font-size: 1.2rem; font-weight: bold; color: #3e2723;">${data.nama}</p>
                    <p class="text-muted small"><i class="bi bi-clock"></i> ${data.waktu}</p>
                    <button class="btn-reload" onclick="location.reload()">
                        <i class="bi bi-camera-fill me-2"></i> Scan Tamu Berikutnya
                    </button>
                </div>
            `;

            scanner.stop();

        } else if (data.status === 'info') {
            // Styling Info / Warning
            info.classList.add('alert-warning');
            resultText.style.display = 'none';

            info.innerHTML = `
                <div class="user-details text-center">
                    <div style="font-size: 3rem; color: #c5a059; margin-bottom: 10px;">
                        <i class="bi bi-exclamation-circle-fill"></i>
                    </div>
                    <p><b>${data.nama}</b></p>
                    <p class="fst-italic">"${data.message}"</p>
                    <button class="btn-reload" onclick="location.reload()">Scan Ulang</button>
                </div>
            `;

        } else {
            // Styling Error
            info.classList.add('alert-error');
            resultText.style.display = 'none';

            info.innerHTML = `
                <div class="user-details text-center">
                     <div style="font-size: 3rem; color: #ef5350; margin-bottom: 10px;">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>
                    <p><b>Gagal Memproses</b></p>
                    <p>${data.message}</p>
                </div>
            `;

            setTimeout(() => {
                scanned = false;
                info.innerHTML = "";
                info.className = "";
            }, 3000);
        }
    })
    .catch(err => {
        console.error(err);
        scanned = false;
        resultText.innerText = "Terjadi kesalahan koneksi.";
        resultText.className = "alert-box alert-error";
    });
}

scanner = new Html5Qrcode("reader");
scanner.start(
    { facingMode: "environment" },
    {
        fps: 10,
        qrbox: { width: 250, height: 250 }
    },
    onScanSuccess
);
</script>

@endsection
