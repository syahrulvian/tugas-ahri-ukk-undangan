@extends('dashboard.template')

@section('title', 'Tambah Undangan Baru')

@section('content')

<style>
    /* --- COLOR PALETTE --- */
    :root {
        --color-jawa: #8a6225;
        --color-jawa-dark: #5a4215;
        --color-jawa-light: #fdf8f0;
    }

    .text-jawa { color: var(--color-jawa); }
    .text-jawa-dark { color: var(--color-jawa-dark); }
    .bg-jawa-light { background-color: var(--color-jawa-light); }

    /* --- BUTTON STYLING --- */
    .btn-primary {
        background: #b88a44;
        border-color: #b88a44;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background: var(--color-jawa);
        border-color: var(--color-jawa);
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    /* --- FORM INPUT STYLING (Override Bootstrap Blue) --- */
    .form-control:focus, .form-select:focus {
        border-color: #b88a44;
        box-shadow: 0 0 0 0.25rem rgba(184, 138, 68, 0.25);
    }
    .input-group-text {
        background-color: #f8f9fa;
        color: var(--color-jawa);
        border-color: #ced4da;
    }

    /* --- ANIMASI CENTANG (Tetap dipertahankan) --- */
    .checkmark {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        border: 4px solid #198754;
        display: inline-block;
        position: relative;
        animation: scaleIn .4s ease-in-out;
    }
    .checkmark::after {
        content: '';
        position: absolute;
        width: 25px;
        height: 45px;
        border-right: 5px solid #198754;
        border-bottom: 5px solid #198754;
        left: 26px;
        top: 14px;
        transform: rotate(45deg);
        opacity: 0;
        animation: draw .4s ease-in-out .4s forwards;
    }
    @keyframes scaleIn {
        from { transform: scale(0); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    @keyframes draw {
        to { opacity: 1; }
    }
</style>

<div class="container-fluid py-3">

    <div class="mb-4">
        <a href="{{ route('dashboard.admin.undangan') }}" class="btn btn-outline-secondary rounded-pill px-4 shadow-sm">
            <i class="bi bi-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="mb-0 fw-bold text-jawa-dark d-flex align-items-center">
                <i class="bi bi-envelope-plus me-2 fs-4"></i> Tambah Undangan Baru
            </h5>
        </div>

        <div class="card-body p-4 p-md-5">
            <form id="formUndangan" action="{{ route('dashboard.undangan.store') }}" method="POST">
                @csrf

                <div class="row">
                    <div class="col-lg-8 order-2 order-lg-1">

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase"> Nama Pasangan</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-heart"></i></span>
                                <input type="text" name="nama_kategori" class="form-control form-control-lg" placeholder="Contoh: Syahrul & Hestina" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">inisial nama </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                <input type="text" name="nama_mempelai" class="form-control" placeholder="Contoh: SY & HE" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Tanggal Acara</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                    <input type="date" name="tanggal_acara" class="form-control" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold text-secondary small text-uppercase">Jam Mulai</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-clock"></i></span>
                                    <input type="time" name="jam_acara" class="form-control" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Lokasi Acara</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <input type="text" name="lokasi_acara" class="form-control" placeholder="Nama Gedung / Alamat Lengkap" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold text-secondary small text-uppercase">Ucapan / Doa</label>
                            <textarea name="ucapan_harapan" class="form-control" rows="4" placeholder="Tuliskan kata-kata sambutan atau doa..." required></textarea>
                        </div>
                    </div>

                    <div class="col-lg-4 order-1 order-lg-2 mb-4 mb-lg-0">
                        <div class="card bg-jawa-light border-0 rounded-3 text-center p-3 h-100">
                            <div class="card-body d-flex flex-column justify-content-center align-items-center">
                                <h6 class="fw-bold text-jawa-dark mb-3">ID & QR Code</h6>

                                <div class="bg-white p-2 rounded shadow-sm mb-3">
                                    <img id="qr_image" src="" width="160" height="160" alt="QR Code Preview">
                                </div>

                                <div class="input-group input-group-sm w-100">
                                    <span class="input-group-text bg-white border-end-0 text-muted">ID</span>
                                    <input type="text" id="qr_code_input" name="qr_code" class="form-control bg-white border-start-0 text-center fw-bold text-jawa" readonly>
                                </div>
                                <small class="text-muted mt-2 fst-italic">Digunakan untuk check-in tamu</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4 pt-3 border-top">
                    <button type="button" class="btn btn-primary rounded-pill px-5 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#modalValidasi">
                        <i class="bi bi-save2 me-2"></i> Simpan Undangan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL KONFIRMASI --}}
<div class="modal fade" id="modalValidasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 p-3">
            <div class="modal-body text-center">
                <div class="mb-3 text-warning">
                    <i class="bi bi-question-circle-fill" style="font-size: 4rem;"></i>
                </div>
                <h5 class="fw-bold mb-2">Konfirmasi Simpan</h5>
                <p class="text-muted mb-4">Apakah data undangan sudah sesuai dan ingin disimpan?</p>
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Periksa Lagi</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4" id="btnSubmitForm">Ya, Simpan</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL SUKSES --}}
<div class="modal fade" id="modalSuccess" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 p-4">
            <div class="modal-body text-center">
                <div class="checkmark mb-3"></div>
                <h4 class="fw-bold text-success">Berhasil!</h4>
                <p class="text-muted">Undangan baru telah disimpan.</p>
                <p class="small text-muted">Mengalihkan halaman...</p>
            </div>
        </div>
    </div>
</div>

{{-- MODAL ERROR (Tampil X saat gagal/validasi) --}}
<div class="modal fade" id="modalError" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 p-4">
            <div class="modal-body text-center">
                <div class="mb-3 text-danger">
                    <i class="bi bi-x-circle-fill" style="font-size: 4rem;"></i>
                </div>
                <h4 class="fw-bold text-danger">Gagal!</h4>
                <p class="text-muted" id="modalErrorMessage">Terjadi kesalahan. Periksa input yang bertanda merah.</p>
                <div class="d-flex justify-content-center">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>
    // Generate QR Code saat halaman dimuat
    window.addEventListener('load', () => {
        const timestamp = Date.now();
        const code = 'UND-' + timestamp;

        const qrInput = document.getElementById('qr_code_input');
        const qrImage = document.getElementById('qr_image');

        if (qrInput && qrImage) {
            qrInput.value = code;
            qrImage.src = 'https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=' + encodeURIComponent(code);
        }
    });

    // Utility: clear previous validation errors
    function clearValidation() {
        document.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('.invalid-feedback.ajax-error').forEach(el => el.remove());
    }

    function showFieldError(name, message) {
        // handle names like "field" or "field[]"
        const selector = `[name="${name}"]` ;
        let field = document.querySelector(selector);
        if (!field && name.endsWith('[]')) {
            field = document.querySelector(`[name="${name.replace(/\[\]$/,'')}[]"]`) || document.querySelector(`[name="${name.replace(/\[\]$/,'')}"]`);
        }
        if (!field) {
            // try to find by partial name (for array inputs)
            field = document.querySelector(`[name^="${name.replace(/\[\]$/,'')}"]`);
        }
        if (!field) return;

        field.classList.add('is-invalid');

        // place feedback sensibly
        const container = field.closest('.input-group') || field.parentElement || field;
        let feedback = container.querySelector('.invalid-feedback.ajax-error');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback ajax-error';
            container.appendChild(feedback);
        }
        feedback.textContent = message;
    }

    // Handle AJAX Submit with validation handling and modal X on error
    document.getElementById('btnSubmitForm').addEventListener('click', async function () {
        const btn = this;
        const form = document.getElementById('formUndangan');

        // Hide confirmation modal if present
        const modalValidasiEl = document.getElementById('modalValidasi');
        const modalValidasi = bootstrap.Modal.getInstance(modalValidasiEl) || bootstrap.Modal.getOrCreateInstance(modalValidasiEl);
        if (modalValidasi) modalValidasi.hide();

        clearValidation();

        const originalHtml = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Menyimpan...';

        const formData = new FormData(form);
        const tokenInput = document.querySelector('input[name="_token"]');
        const token = tokenInput ? tokenInput.value : (document.querySelector('meta[name="csrf-token"]')?.content || '');

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: formData
            });

            const data = await res.json().catch(() => ({}));

            if (!res.ok) {
                // Validation errors
                if (res.status === 422 && data.errors) {
                    Object.keys(data.errors).forEach(field => {
                        const msg = Array.isArray(data.errors[field]) ? data.errors[field][0] : data.errors[field];
                        showFieldError(field, msg);
                    });
                    const firstInvalid = document.querySelector('.is-invalid');
                    if (firstInvalid) firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });

                    // Show error modal with first message
                    const modalErrorEl = document.getElementById('modalError');
                    const modalError = new bootstrap.Modal(modalErrorEl, { backdrop: 'static', keyboard: false });
                    const firstMsg = Object.values(data.errors)[0];
                    document.getElementById('modalErrorMessage').textContent = Array.isArray(firstMsg) ? firstMsg[0] : firstMsg;
                    modalError.show();
                } else {
                    // General server error
                    const message = data.message || 'Terjadi kesalahan saat menyimpan.';
                    const modalErrorEl = document.getElementById('modalError');
                    const modalError = new bootstrap.Modal(modalErrorEl, { backdrop: 'static', keyboard: false });
                    document.getElementById('modalErrorMessage').textContent = message;
                    modalError.show();
                }

                btn.disabled = false;
                btn.innerHTML = originalHtml;
                return;
            }

            // Success
            const modalSuccessEl = document.getElementById('modalSuccess');
            const modalSuccess = new bootstrap.Modal(modalSuccessEl, { backdrop: 'static', keyboard: false });
            modalSuccess.show();

            setTimeout(() => {
                window.location.href = "{{ route('dashboard.admin.undangan') }}";
            }, 1200);

        } catch (err) {
            console.error(err);
            const modalErrorEl = document.getElementById('modalError');
            const modalError = new bootstrap.Modal(modalErrorEl, { backdrop: 'static', keyboard: false });
            document.getElementById('modalErrorMessage').textContent = 'Gagal menghubungi server. Periksa koneksi dan coba lagi.';
            modalError.show();

            btn.disabled = false;
            btn.innerHTML = originalHtml;
        }
    });
</script>

@endsection
