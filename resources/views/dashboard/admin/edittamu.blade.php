@extends('dashboard.template')

@section('title', 'Edit Tamu')

@section('content')

<style>
    /* --- THEME COLORS --- */
    :root {
        --color-gold: #b88a44;
        --color-gold-dark: #8a6225;
        --color-gold-darker: #5a4215;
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
    .form-control:focus, .form-select:focus, .form-check-input:focus {
        border-color: var(--color-gold);
        box-shadow: 0 0 0 0.25rem rgba(184, 138, 68, 0.25);
    }
    .input-group-text {
        background-color: #f8f9fa;
        color: var(--color-gold);
        border-right: 0;
    }
    .input-group .form-control, .input-group .form-select {
        border-left: 0;
    }

    /* Error State */
    .is-invalid {
        border-color: #dc3545 !important;
    }

    /* --- ANIMASI SUKSES (CENTANG) --- */
    .checkmark {
        width: 80px; height: 80px; border-radius: 50%; display: block;
        stroke-width: 2; stroke: #198754; stroke-miterlimit: 10;
        margin: 10% auto; box-shadow: inset 0px 0px 0px #198754;
        animation: fillSuccess .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
    }
    .checkmark-circle {
        stroke-dasharray: 166; stroke-dashoffset: 166; stroke-width: 2;
        stroke-miterlimit: 10; stroke: #198754; fill: none;
        animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
    }
    .checkmark-check {
        transform-origin: 50% 50%; stroke-dasharray: 48; stroke-dashoffset: 48;
        animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
    }

    /* --- ANIMASI GAGAL (SILANG/X) --- */
    .crossmark {
        width: 80px; height: 80px; border-radius: 50%; display: block;
        stroke-width: 2; stroke: #dc3545; stroke-miterlimit: 10;
        margin: 10% auto; box-shadow: inset 0px 0px 0px #dc3545;
        animation: fillError .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
    }
    .crossmark-circle {
        stroke-dasharray: 166; stroke-dashoffset: 166; stroke-width: 2;
        stroke-miterlimit: 10; stroke: #dc3545; fill: none;
        animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
    }
    .crossmark-path {
        transform-origin: 50% 50%; stroke-dasharray: 48; stroke-dashoffset: 48;
        animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
    }

    @keyframes stroke { 100% { stroke-dashoffset: 0; } }
    @keyframes scale { 0%, 100% { transform: none; } 50% { transform: scale3d(1.1, 1.1, 1); } }
    @keyframes fillSuccess { 100% { box-shadow: inset 0px 0px 0px 50px #d1e7dd; } }
    @keyframes fillError { 100% { box-shadow: inset 0px 0px 0px 50px #f8d7da; } }
</style>

<div class="container-fluid py-3">

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <div class="mb-4">
                <a href="{{ route('dashboard.daftartamu') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                </a>
            </div>

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold text-jawa-dark d-flex align-items-center">
                        <span class="bg-light p-2 rounded-circle me-3 text-jawa shadow-sm">
                            <i class="bi bi-person-gear fs-5"></i>
                        </span>
                        Edit Data Tamu
                    </h5>
                </div>

                <div class="card-body p-4 p-md-5">

                    {{-- Info Alert --}}
                    <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Edit Data Tamu</strong> - Perbarui informasi tamu termasuk status kehadiran mereka.
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>

                    <div id="alertErrorContainer" class="d-none alert alert-danger shadow-sm border-start border-4 border-danger rounded-3 mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                            <strong>Gagal Memperbarui:</strong>
                        </div>
                        <ul class="mb-0 small ps-3" id="errorList"></ul>
                    </div>

                    <form id="formEditTamu" action="{{ route('dashboard.tamu.update', $tamu->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-secondary">Nama Tamu</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="nama" class="form-control" value="{{ old('nama', $tamu->nama) }}" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold small text-uppercase text-secondary">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $tamu->email) }}" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold small text-uppercase text-secondary">No. WhatsApp</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                                    <input type="text" name="no_telp" class="form-control" value="{{ old('no_telp', $tamu->no_telp) }}" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row align-items-center mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label fw-bold small text-uppercase text-secondary">Jumlah Tamu (Pax)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-people"></i></span>
                                    <input type="number" name="jumlah_tamu" class="form-control" value="{{ old('jumlah_tamu', $tamu->jumlah_tamu) }}" min="1" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label fw-bold small text-uppercase text-secondary">Kategori Undangan</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-tag"></i></span>
                                    <select name="id_kategori" class="form-select">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($kategoriAcara as $kategori)
                                            <option value="{{ $kategori->id_kategori }}" {{ old('id_kategori', $tamu->id_kategori) == $kategori->id_kategori ? 'selected' : '' }}>
                                                {{ $kategori->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row align-items-center mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <div class="card bg-light border-0 p-3 rounded-3">
                                    <div class="form-check form-switch d-flex justify-content-between align-items-center ps-0">
                                        <label class="form-check-label fw-bold text-jawa-dark" for="status_datang">Status Kehadiran</label>
                                        <input class="form-check-input ms-3" type="checkbox" role="switch" id="status_datang" name="status_datang" value="1"
                                            style="width: 3em; height: 1.5em; cursor: pointer;"
                                            {{ old('status_datang', $tamu->status_datang) ? 'checked' : '' }}>
                                    </div>
                                    <small class="text-muted d-block mt-1 fst-italic">Aktifkan jika tamu sudah hadir.</small>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-secondary">Kode Barcode (Unik)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-qr-code"></i></span>
                                <input type="text" class="form-control bg-light text-muted border-start-0 fw-bold font-monospace" value="{{ $tamu->barcode }}" disabled>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5 pt-3 border-top">
                            <a href="{{ route('dashboard.daftartamu') }}" class="btn btn-light border rounded-pill px-4 text-muted">Batal</a>
                            <button type="button" class="btn btn-primary rounded-pill px-5 fw-bold" data-bs-toggle="modal" data-bs-target="#modalValidasi">
                                <i class="bi bi-save2 me-2"></i> Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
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
                <h5 class="fw-bold mb-2">Simpan Perubahan?</h5>
                <p class="text-muted mb-4">Pastikan data tamu sudah sesuai.</p>
                <div class="d-flex justify-content-center gap-2">
                    <button class="btn btn-light rounded-pill px-4 border" data-bs-dismiss="modal">Cek Lagi</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4" id="btnSubmitForm">
                        <span id="btnTextSimpan">Ya, Simpan</span>
                        <div id="btnLoadingSimpan" class="spinner-border spinner-border-sm d-none" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL SUKSES (Centang) --}}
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
                <h4 class="fw-bold text-success mt-3">Berhasil Diperbarui!</h4>
                <p class="text-muted">Data tamu telah berhasil diupdate.</p>
            </div>
        </div>
    </div>
</div>

{{-- MODAL ERROR (Silang X) --}}
<div class="modal fade" id="modalError" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 p-4 text-center">
            <div class="modal-body">
                <div class="crossmark">
                    <svg viewBox="0 0 52 52">
                        <circle class="crossmark-circle" cx="26" cy="26" r="25" fill="none"/>
                        <path class="crossmark-path" fill="none" d="M16 16 36 36 M36 16 16 36"/>
                    </svg>
                </div>
                <h4 class="fw-bold text-danger mt-3">Gagal!</h4>
                <p class="text-muted" id="modalErrorMessage">Terjadi kesalahan saat menyimpan data.</p>
                <button type="button" class="btn btn-light border rounded-pill px-4 mt-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT AJAX --}}
<script>
    document.getElementById('btnSubmitForm').addEventListener('click', function () {
        const btn = this;
        const btnText = document.getElementById('btnTextSimpan');
        const btnLoading = document.getElementById('btnLoadingSimpan');
        const form = document.getElementById('formEditTamu');

        // Modal Instances
        const modalValidasi = bootstrap.Modal.getInstance(document.getElementById('modalValidasi'));
        const modalSuccess = new bootstrap.Modal(document.getElementById('modalSuccess'));
        const modalError = new bootstrap.Modal(document.getElementById('modalError'));

        // 1. Reset Error
        resetFormErrors();

        // 2. Loading State
        btn.disabled = true;
        btnText.classList.add('d-none');
        btnLoading.classList.remove('d-none');

        // 3. Persiapkan Data
        const formData = new FormData(form);

        // 4. Fetch Request
        fetch(form.action, {
            method: 'POST', // Gunakan POST karena FormData, tapi Laravel akan baca _method: PUT
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(async response => {
            // Reset Button
            btn.disabled = false;
            btnText.classList.remove('d-none');
            btnLoading.classList.add('d-none');
            modalValidasi.hide();

            if (response.ok) {
                // SUKSES
                modalSuccess.show();
                setTimeout(() => {
                    window.location.href = "{{ route('dashboard.daftartamu') }}";
                }, 1500);
            } else if (response.status === 422) {
                // ERROR VALIDASI
                const data = await response.json();
                document.getElementById('modalErrorMessage').innerText = "Mohon periksa kembali inputan Anda.";
                modalError.show();
                showFormErrors(data.errors);
            } else {
                // ERROR LAINNYA
                document.getElementById('modalErrorMessage').innerText = "Terjadi kesalahan internal server.";
                modalError.show();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            btn.disabled = false;
            btnText.classList.remove('d-none');
            btnLoading.classList.add('d-none');
            modalValidasi.hide();

            document.getElementById('modalErrorMessage').innerText = "Gagal terhubung ke server.";
            modalError.show();
        });
    });

    // Helpers
    function resetFormErrors() {
        document.getElementById('alertErrorContainer').classList.add('d-none');
        document.getElementById('errorList').innerHTML = '';
        document.querySelectorAll('.form-control, .form-select').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('.invalid-feedback').forEach(el => el.innerText = '');
    }

    function showFormErrors(errors) {
        const alertContainer = document.getElementById('alertErrorContainer');
        const errorList = document.getElementById('errorList');
        alertContainer.classList.remove('d-none');

        for (const [fieldName, messages] of Object.entries(errors)) {
            // List Error Atas
            const li = document.createElement('li');
            li.innerText = messages[0];
            errorList.appendChild(li);

            // Error bawah input
            const inputElement = document.querySelector(`[name="${fieldName}"]`);
            if (inputElement) {
                inputElement.classList.add('is-invalid');
                const feedbackElement = inputElement.nextElementSibling || inputElement.closest('.input-group').nextElementSibling;
                if (feedbackElement && feedbackElement.classList.contains('invalid-feedback')) {
                    feedbackElement.innerText = messages[0];
                    feedbackElement.style.display = 'block';
                }
            }
        }
    }
</script>

@endsection
