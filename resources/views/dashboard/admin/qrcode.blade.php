@extends('dashboard.template')

@section('title', 'QR Code Kategori')

@section('content')

<style>
    :root {
        --color-gold: #b88a44;
        --color-gold-dark: #8a6225;
        --color-gold-light: #f3e9d9;
        --color-gold-gradient: linear-gradient(135deg, #b88a44 0%, #8a6225 100%);
    }

    .text-gold-dark { color: var(--color-gold-dark) !important; }
    .bg-gold-subtle { background-color: var(--color-gold-light) !important; }
    .bg-gold-gradient { background: var(--color-gold-gradient) !important; }

    .qr-card {
        border-radius: 20px;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        border: 1px solid rgba(184, 138, 68, 0.1) !important;
    }

    .qr-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(138, 98, 37, 0.15) !important;
    }

    .qr-wrapper {
        background: #fdfcf9;
        padding: 1.5rem;
        border-radius: 15px;
        border: 2px dashed var(--color-gold-light);
        position: relative;
    }

    .badge-date {
        background-color: var(--color-gold-light);
        color: var(--color-gold-dark);
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.8rem;
    }

    .btn-gold {
        background: var(--color-gold-gradient);
        color: white;
        border: none;
        transition: opacity 0.3s;
    }

    .btn-gold:hover {
        color: white;
        opacity: 0.9;
    }

    .info-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #adb5bd;
        margin-bottom: 2px;
        display: block;
    }
</style>

<div class="container-fluid py-4">
    <div class="row mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 20px;">
                <div class="card-body p-0">
                    <div class="d-flex align-items-center">
                        <div class="bg-gold-gradient p-4 d-flex align-items-center justify-content-center" style="min-width: 100px;">
                            <i class="bi bi-qr-code text-white fs-1"></i>
                        </div>
                        <div class="p-4">
                            <h3 class="fw-bold mb-1 text-dark">Manajemen QR Code</h3>
                            <p class="text-muted mb-0">Kelola dan unduh QR Code akses untuk setiap kategori tamu undangan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        @forelse($kategoriUndangan as $kategori)
        <div class="col-md-6 col-xl-4" data-category-id="{{ $kategori->id_kategori }}">
            <div class="card qr-card h-100 shadow-sm">
                <div class="card-body p-4">
                    {{-- Header --}}
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h5 class="fw-bold text-dark mb-1">{{ $kategori->nama_kategori }}</h5>
                            <span class="badge-date">
                                <i class="bi bi-calendar3 me-2"></i>{{ \Carbon\Carbon::parse($kategori->tanggal_acara)->format('d M Y') }}
                            </span>
                        </div>
                    </div>

                    {{-- QR Code Display --}}
                    <div class="qr-wrapper mb-4 text-center">
                        @if($kategori->qr_code)
                            <div class="my-3 text-center">
                                <img
                                    src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode(route('undangan.detail', $kategori->id_kategori)) }}"
                                    alt="QR Undangan"
                                    width="120"
                                    height="120"
                                    class="rounded-2"
                                        >
                            </div>
                        @endif
                    </div>

                    {{-- Info Details --}}
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <span class="info-label">Mempelai</span>
                            <span class="fw-semibold text-dark small text-truncate d-block">{{ $kategori->nama_mempelai }}</span>
                        </div>
                        <div class="col-6">
                            <span class="info-label">Waktu</span>
                            <span class="fw-semibold text-dark small d-block"><i class="bi bi-clock me-1"></i>{{ $kategori->jam_acara }}</span>
                        </div>
                        <div class="col-12">
                            <span class="info-label">Lokasi</span>
                            <span class="fw-semibold text-dark small d-block text-truncate">
                                <i class="bi bi-geo-alt me-1 text-danger"></i>{{ $kategori->lokasi_acara }}
                            </span>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="row g-2">
                        <div class="col-6">
                            <button class="btn btn-gold w-100 rounded-pill py-2 small fw-bold"
                                    onclick="downloadQR('{{ $kategori->id_kategori }}', '{{ $kategori->nama_kategori }}')">
                                <i class="bi bi-download me-1"></i> Simpan
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-outline-secondary w-100 rounded-pill py-2 small fw-bold"
                                    onclick="printQR('{{ $kategori->id_kategori }}')">
                                <i class="bi bi-printer me-1"></i> Cetak
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-dashed">
                <img src="https://illustrations.popsy.co/amber/no-messages.svg" alt="Empty" style="width: 200px;" class="mb-4">
                <h5 class="text-gold-dark fw-bold">Belum Ada Kategori</h5>
                <p class="text-muted">Data kategori undangan Anda akan muncul di sini.</p>
            </div>
        </div>
        @endforelse
    </div>
</div>

<script>
    function downloadQR(categoryId, categoryName) {
        const qrContainer = document.querySelector(`[data-category-id="${categoryId}"]`);
        const qrImg = qrContainer.querySelector('.qr-wrapper img');
        if (!qrImg) return;

        const link = document.createElement('a');
        link.href = qrImg.src;
        link.download = `QR-${categoryName.replace(/\s+/g, '-')}.png`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    function printQR(categoryId) {
        const qrContainer = document.querySelector(`[data-category-id="${categoryId}"]`);
        const categoryName = qrContainer.querySelector('h5').innerText;
        const qrImgHtml = qrContainer.querySelector('.qr-wrapper').innerHTML;

        const printWindow = window.open('', '', 'height=600,width=800');
        printWindow.document.write(`
            <html>
                <head>
                    <title>Print QR - ${categoryName}</title>
                    <style>
                        body { font-family: sans-serif; text-align: center; padding: 50px; }
                        .print-card { border: 2px solid #eee; padding: 30px; display: inline-block; border-radius: 20px; }
                        h2 { color: #8a6225; margin-bottom: 5px; }
                        img { max-width: 300px; margin: 20px 0; }
                    </style>
                </head>
                <body>
                    <div class="print-card">
                        <h2>${categoryName}</h2>
                        ${qrImgHtml}
                        <p>Scan untuk akses undangan</p>
                    </div>
                </body>
            </html>
        `);
        printWindow.document.close();
        printWindow.focus();
        setTimeout(() => {
            printWindow.print();
            printWindow.close();
        }, 500);
    }
</script>

@endsection
