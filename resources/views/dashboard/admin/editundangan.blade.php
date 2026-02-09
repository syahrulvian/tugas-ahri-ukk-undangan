@extends('dashboard.template')

@section('title', 'Edit Undangan')

@section('content')

<style>
    /* --- THEME COLORS --- */
    :root {
        --color-gold: #b88a44;
        --color-gold-dark: #8a6225;
        --color-gold-darker: #5a4215;
        --color-gold-light: #f9f5ef;
    }

    .text-jawa { color: var(--color-gold-dark); }
    .text-jawa-dark { color: var(--color-gold-darker); }

    /* --- BUTTON STYLING --- */
    .btn-primary {
        background: var(--color-gold);
        border-color: var(--color-gold);
        color: #fff;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background: var(--color-gold-dark);
        border-color: var(--color-gold-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    /* --- FORM STYLING --- */
    /* Mengubah warna border saat diklik (focus) agar tidak biru standar */
    .form-control:focus, .form-select:focus {
        border-color: var(--color-gold);
        box-shadow: 0 0 0 0.25rem rgba(184, 138, 68, 0.25);
    }
    .input-group-text {
        background-color: #fff;
        border-right: 0;
        color: var(--color-gold);
    }
    .input-group .form-control {
        border-left: 0;
    }

    /* --- ANIMASI CHECKMARK --- */
    .checkmark {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: block;
        stroke-width: 2;
        stroke: #198754; /* Success Green */
        stroke-miterlimit: 10;
        margin: 10% auto;
        box-shadow: inset 0px 0px 0px #198754;
        animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
    }

    .checkmark-circle {
        stroke-dasharray: 166;
        stroke-dashoffset: 166;
        stroke-width: 2;
        stroke-miterlimit: 10;
        stroke: #198754;
        fill: none;
        animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
    }

    .checkmark-check {
        transform-origin: 50% 50%;
        stroke-dasharray: 48;
        stroke-dashoffset: 48;
        animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
    }

    @keyframes stroke { 100% { stroke-dashoffset: 0; } }
    @keyframes scale { 0%, 100% { transform: none; } 50% { transform: scale3d(1.1, 1.1, 1); } }
    @keyframes fill { 100% { box-shadow: inset 0px 0px 0px 50px #d1e7dd; } }
</style>

<div class="container-fluid py-2">
    <div class="mb-4">
        <a href="{{ route('dashboard.admin.undangan') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold text-jawa-dark d-flex align-items-center">
                <span class="bg-light p-2 rounded-circle me-3 text-jawa shadow-sm">
                    <i class="bi bi-pencil-square fs-5"></i>
                </span>
                Edit Data Undangan
            </h5>
        </div>

        <div class="card-body p-4 p-md-5">

            @if($errors->any())
                <div class="alert alert-danger shadow-sm border-start border-4 border-danger rounded-3 mb-4">
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                        <strong class="fs-6">Terjadi kesalahan input:</strong>
                    </div>
                    <ul class="mb-0 small ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="formEditUndangan" action="{{ route('dashboard.undangan.update', $data->id_kategori) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-5">

                    <div class="col-lg-4 order-lg-2">
                        <div class="card bg-light border-0 rounded-3 h-100">
                            <div class="card-body text-center p-4">
                                <h6 class="fw-bold text-muted mb-3 text-uppercase small ls-1">Kode Undangan (QR)</h6>

                                @if($data->qr_code)
                                    <div class="bg-white p-2 rounded shadow-sm d-inline-block mb-3">
                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode(route('undangan.detail', $data->qr_code)) }}"
                                             width="150" height="150"
                                             alt="QR Code"
                                             class="img-fluid">
                                    </div>
                                @endif

                                <div class="form-group mt-2">
                                    <label class="small text-muted mb-1">ID Unik</label>
                                    <input type="text" name="qr_code"
                                           class="form-control text-center fw-bold text-jawa border-0 shadow-sm"
                                           value="{{ $data->qr_code }}" readonly>
                                </div>
                                <div class="mt-3 small text-muted fst-italic">
                                    <i class="bi bi-info-circle me-1"></i> Kode ini dibuat otomatis dan tidak dapat diubah.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-8 order-lg-1">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-secondary">Kategori Pasangan</label>
                                <input type="text" name="nama_kategori" class="form-control"
                                       value="{{ old('nama_kategori', $data->nama_kategori) }}"
                                       placeholder="Contoh: Romeo & Juliet" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-secondary">Judul / Nama Lengkap</label>
                                <input type="text" name="nama_mempelai" class="form-control"
                                       value="{{ old('nama_mempelai', $data->nama_mempelai) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-secondary">Tanggal Acara</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                    <input type="date" name="tanggal_acara" class="form-control"
                                           value="{{ old('tanggal_acara', $data->tanggal_acara) }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-uppercase text-secondary">Jam Mulai</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-clock"></i></span>
                                    <input type="time" name="jam_acara" class="form-control"
                                           value="{{ substr($data->jam_acara, 0, 5) }}" required>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase text-secondary">Lokasi Acara</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                    <input type="text" name="lokasi_acara" class="form-control"
                                           value="{{ old('lokasi_acara', $data->lokasi_acara) }}"
                                           placeholder="Nama Gedung / Alamat Lengkap" required>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold small text-uppercase text-secondary">Ucapan / Harapan</label>
                                <textarea name="ucapan_harapan" class="form-control" rows="5" required>{{ old('ucapan_harapan', $data->ucapan_harapan) }}</textarea>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-5 pt-3 border-top">
                            <button type="button" class="btn btn-primary rounded-pill px-5 fw-bold"
                                    data-bs-toggle="modal" data-bs-target="#modalValidasi">
                                <i class="bi bi-save2 me-2"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('dashboard.admin.undangan') }}" class="btn btn-light border rounded-pill px-4 text-muted">
                                Batal
                            </a>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI --}}
<div class="modal fade" id="modalValidasi" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 p-3">
            <div class="modal-body text-center">
                <div class="mb-3 text-warning">
                    <i class="bi bi-question-circle-fill" style="font-size: 4rem;"></i>
                </div>
                <h5 class="fw-bold mb-2">Konfirmasi Simpan</h5>
                <p class="text-muted mb-4">Apakah data yang Anda masukkan sudah benar?</p>
                <div class="d-flex justify-content-center gap-2">
                    <button class="btn btn-light rounded-pill px-4 border" data-bs-dismiss="modal">Cek Lagi</button>
                    <button class="btn btn-primary rounded-pill px-4" id="btnSubmitEdit">Ya, Simpan</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL SUKSES --}}
<div class="modal fade" id="modalSuccess" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 p-4 text-center">
            <div class="modal-body">
                <div class="checkmark">
                    <svg viewBox="0 0 52 52">
                        <circle class="checkmark-circle" cx="26" cy="26" r="25" fill="none"/>
                        <path class="checkmark-check" fill="none" d="M14 27l7 7 17-17"/>
                    </svg>
                </div>
                <h4 class="fw-bold text-success mt-3">Berhasil Disimpan!</h4>
                <p class="text-muted">Mengalihkan kembali ke dashboard...</p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('btnSubmitEdit').addEventListener('click', function () {
    const btn = this;
    const form = document.getElementById('formEditUndangan');
    const formData = new FormData(form);

    // Disable button to prevent double submit
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

    fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value
        },
        body: formData
    })
    .then(res => {
        if (!res.ok) throw new Error();

        // Hide Confirm Modal
        const validasiModalEl = document.getElementById('modalValidasi');
        const validasiModal = bootstrap.Modal.getInstance(validasiModalEl);
        validasiModal.hide();

        // Show Success Modal
        const successModal = new bootstrap.Modal(document.getElementById('modalSuccess'));
        successModal.show();

        // Redirect after delay
        setTimeout(() => {
            window.location.href = "{{ route('dashboard.dataakun') }}";
        }, 1800);
    })
    .catch(() => {
        alert('Gagal menyimpan data. Silakan coba lagi.');
        // Reset button state
        btn.disabled = false;
        btn.innerHTML = 'Ya, Simpan';

        // Close modal manually if needed
        bootstrap.Modal.getInstance(document.getElementById('modalValidasi')).hide();
    });
});
</script>

@endsection
