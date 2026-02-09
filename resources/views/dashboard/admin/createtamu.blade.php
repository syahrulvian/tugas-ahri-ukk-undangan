@extends('dashboard.template')

@section('title', 'Tambah Tamu Baru')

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

    /* --- BUTTONS --- */
    .btn-primary {
        background: var(--color-gold);
        border-color: var(--color-gold);
        color: white;
        transition: all 0.3s ease;
    }
    .btn-primary:hover {
        background: var(--color-gold-dark);
        border-color: var(--color-gold-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    /* --- FORM INPUTS --- */
    .form-control:focus, .form-select:focus {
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
    /* Tambahan untuk state error Bootstrap */
    .is-invalid {
        border-color: #dc3545 !important;
    }

    /* --- ANIMASI SUKSES (CENTANG/CHECKMARK) --- */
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

    /* --- ANIMASI GAGAL (SILANG/CROSSMARK) --- */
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
                            <i class="bi bi-person-plus-fill fs-5"></i>
                        </span>
                        Tambah Tamu Baru
                    </h5>
                </div>

                <div class="card-body p-4 p-md-5">

                    <div id="alertErrorContainer" class="d-none alert alert-danger shadow-sm border-start border-4 border-danger rounded-3 mb-4">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                            <strong>Gagal Menyimpan:</strong>
                        </div>
                        <ul class="mb-0 small ps-3" id="errorList"></ul>
                    </div>

                    {{-- Fallback untuk error server-side rendering (opsional jika full AJAX) --}}
                    @if($errors->any())
                        <div class="alert alert-danger shadow-sm border-start border-4 border-danger rounded-3 mb-4">
                            <ul class="mb-0 small ps-3">
                                @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                            </ul>
                        </div>
                    @endif

                    <form id="formTambahTamu" action="{{ route('dashboard.tamu.store') }}" method="POST">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-bold small text-uppercase text-secondary">Nama Lengkap</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="nama" id="inputNama" class="form-control" placeholder="Masukkan nama tamu..." required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold small text-uppercase text-secondary">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                    <input type="email" name="email" id="inputEmail" class="form-control" placeholder="contoh@email.com" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-bold small text-uppercase text-secondary">No. WhatsApp</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                                    <input type="text" name="no_telp" id="inputNoTelp" class="form-control" placeholder="08xxxxxxxx" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-8 mb-4">
                                <label class="form-label fw-bold small text-uppercase text-secondary">Kategori Acara</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                    <select name="id_kategori" id="inputKategori" class="form-select" required>
                                        <option value="" selected disabled>-- Pilih Acara --</option>
                                        @foreach($kategoriAcara as $ka)
                                            <option value="{{ $ka->id_kategori }}">{{ $ka->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-bold small text-uppercase text-secondary">Jml. Tamu</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-people"></i></span>
                                    <input type="number" name="jumlah_tamu" id="inputJumlah" class="form-control" value="1" min="1" required>
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4 pt-3 border-top">
                            <a href="{{ route('dashboard.daftartamu') }}" class="btn btn-light border rounded-pill px-4 text-muted">
                                Batal
                            </a>
                            <button type="button" class="btn btn-primary rounded-pill px-5 fw-bold" data-bs-toggle="modal" data-bs-target="#modalValidasi">
                                <i class="bi bi-save2 me-2"></i> Simpan Data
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
                <h5 class="fw-bold mb-2">Konfirmasi Simpan</h5>
                <p class="text-muted mb-4">Apakah data tamu yang Anda masukkan sudah benar?</p>

                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4 border" data-bs-dismiss="modal">Cek Lagi</button>
                    <button type="button" class="btn btn-primary rounded-pill px-4" id="btnSubmitTamu">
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

{{-- MODAL SUKSES (Animasi Centang) --}}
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
                <h4 class="fw-bold text-success mt-3">Berhasil!</h4>
                <p class="text-muted">Data tamu telah berhasil disimpan.</p>
            </div>
        </div>
    </div>
</div>

{{-- MODAL ERROR (Animasi Silang X) --}}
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

{{-- SCRIPT AJAX HANDLING --}}
<script>
    document.getElementById('btnSubmitTamu').addEventListener('click', function () {
        // 1. Inisialisasi Elemen
        const btn = this;
        const btnText = document.getElementById('btnTextSimpan');
        const btnLoading = document.getElementById('btnLoadingSimpan');
        const form = document.getElementById('formTambahTamu');

        // Instance Modals
        const modalValidasiElem = document.getElementById('modalValidasi');
        const modalValidasi = bootstrap.Modal.getInstance(modalValidasiElem);
        const modalSuccess = new bootstrap.Modal(document.getElementById('modalSuccess'));
        const modalError = new bootstrap.Modal(document.getElementById('modalError'));

        // 2. Reset tampilan error sebelumnya
        resetFormErrors();

        // 3. Tampilkan State Loading
        btn.disabled = true;
        btnText.classList.add('d-none');
        btnLoading.classList.remove('d-none');

        // 4. Persiapkan Data Form
        const formData = new FormData(form);

        // 5. Kirim via Fetch (AJAX)
        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                // Header wajib agar Laravel mengenali ini request AJAX dan mengembalikan JSON jika validasi gagal
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(async response => {
            // Kembalikan state tombol
            btn.disabled = false;
            btnText.classList.remove('d-none');
            btnLoading.classList.add('d-none');

            // Tutup modal konfirmasi
            modalValidasi.hide();

            // --- HANDLE RESPON ---
            if (response.ok) {
                // === SUKSES (Status 200) ===
                modalSuccess.show();
                // Redirect setelah 1.5 detik
                setTimeout(() => {
                    window.location.href = "{{ route('dashboard.daftartamu') }}";
                }, 1500);

            } else if (response.status === 422) {
                // === ERROR VALIDASI (Status 422) ===
                const data = await response.json();
                document.getElementById('modalErrorMessage').innerText = "Mohon periksa kembali inputan yang berwarna merah.";
                modalError.show(); // Tampilkan modal X
                showFormErrors(data.errors); // Tampilkan error di form

            } else {
                // === ERROR SERVER LAINNYA (500, dll) ===
                document.getElementById('modalErrorMessage').innerText = "Terjadi kesalahan internal server.";
                modalError.show(); // Tampilkan modal X
            }
        })
        .catch(error => {
            // Handle Error Koneksi
            console.error('Error:', error);
            btn.disabled = false;
            btnText.classList.remove('d-none');
            btnLoading.classList.add('d-none');
            modalValidasi.hide();

            document.getElementById('modalErrorMessage').innerText = "Gagal terhubung ke server. Periksa koneksi internet Anda.";
            modalError.show();
        });
    });

    // --- FUNGSI PEMBANTU ---

    // Menghapus semua pesan error di form
    function resetFormErrors() {
        document.getElementById('alertErrorContainer').classList.add('d-none');
        document.getElementById('errorList').innerHTML = '';

        // Hapus class is-invalid dan sembunyikan pesan di bawah input
        document.querySelectorAll('.form-control, .form-select').forEach(el => el.classList.remove('is-invalid'));
        document.querySelectorAll('.invalid-feedback').forEach(el => el.innerText = '');
    }

    // Menampilkan error validasi dari JSON Larevel
    function showFormErrors(errors) {
        // Tampilkan alert box di atas
        const alertContainer = document.getElementById('alertErrorContainer');
        const errorList = document.getElementById('errorList');
        alertContainer.classList.remove('d-none');

        for (const [fieldName, messages] of Object.entries(errors)) {
            // Tambah ke list alert atas
            const li = document.createElement('li');
            li.innerText = messages[0];
            errorList.appendChild(li);

            // Tambah class merah ke input yang sesuai
            const inputElement = document.querySelector(`[name="${fieldName}"]`);
            if (inputElement) {
                inputElement.classList.add('is-invalid');
                // Isi pesan di div .invalid-feedback saudaranya
                const feedbackElement = inputElement.nextElementSibling;
                if (feedbackElement && feedbackElement.classList.contains('invalid-feedback')) {
                    feedbackElement.innerText = messages[0];
                } else {
                     // Fallback jika input di dalam input-group (mencari parent terdekat)
                    const parentFeedback = inputElement.closest('.input-group').nextElementSibling;
                    if(parentFeedback && parentFeedback.classList.contains('invalid-feedback')){
                         parentFeedback.innerText = messages[0];
                         parentFeedback.style.display = 'block'; // Bootstrap terkadang menyembunyikannya di luar input group
                    }
                }
            }
        }
    }
</script>

@endsection
