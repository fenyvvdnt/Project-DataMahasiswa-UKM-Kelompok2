@extends('layouts.app')

@section('title', 'Form Pendaftaran UKM')

@section('content')
    <div style="margin-bottom:16px;">
        <a href="{{ url('/ukm/' . $ukmId) }}" class="btn btn-outline btn-sm">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Kembali ke Detail UKM</span>
        </a>
    </div>

    <div style="max-width:740px;margin:0 auto;">
        <div class="page-header" style="margin-bottom:16px;">
            <div>
                <h1 class="page-title">Formulir Pendaftaran UKM</h1>
                <p class="page-subtitle">Lengkapi alasan bergabung untuk mengajukan pendaftaran pada periode aktif.</p>
            </div>
        </div>

        <div id="formErrorBox" class="alert alert-error" role="alert" style="display:none;"></div>
        <div id="formGuardBox" style="display:none;"></div>

        <form id="pendaftaranForm" class="card" style="border-radius:24px;animation:cardPopIn 0.38s cubic-bezier(0.16,1,0.3,1) both;">
            <div class="card-body" style="padding:32px 34px;">
                <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding-bottom:14px;margin-bottom:20px;border-bottom:1px solid #f1f5f9;flex-wrap:wrap;">
                    <div>
                        <span class="login-eyebrow" style="margin-bottom:4px;">Identitas Terverifikasi</span>
                        <div style="font-size:0.86rem;color:var(--text-secondary);">
                            Data mahasiswa diambil otomatis dari sesi login Anda.
                        </div>
                    </div>
                    <span class="badge badge-ukm" style="padding:5px 12px;">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                        </svg>
                        <span>Data Terkunci</span>
                    </span>
                </div>

                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;">
                    <div class="form-group">
                        <label for="fieldNpm" class="form-label">NPM</label>
                        <div class="input-soft-wrap">
                            <span class="input-soft-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="16" rx="3"></rect>
                                    <line x1="7" y1="9" x2="17" y2="9"></line>
                                    <line x1="7" y1="13" x2="13" y2="13"></line>
                                </svg>
                            </span>
                            <input type="text" id="fieldNpm" class="input-soft" readonly disabled>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="fieldProdi" class="form-label">Program Studi</label>
                        <div class="input-soft-wrap">
                            <span class="input-soft-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                                </svg>
                            </span>
                            <input type="text" id="fieldProdi" class="input-soft" readonly disabled>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="fieldNama" class="form-label">Nama Lengkap</label>
                    <div class="input-soft-wrap">
                        <span class="input-soft-icon" aria-hidden="true">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                        </span>
                        <input type="text" id="fieldNama" class="input-soft" readonly disabled>
                    </div>
                </div>

                <div style="display:grid;grid-template-columns:2fr 1fr;gap:14px;">
                    <div class="form-group">
                        <label for="fieldUkm" class="form-label">
                            <span>Nama UKM / Lembaga Tujuan</span>
                            <span style="font-size:0.75rem;color:var(--text-muted);font-weight:500;">Terkunci</span>
                        </label>
                        <div class="input-soft-wrap">
                            <span class="input-soft-icon" aria-hidden="true">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 2l7 4v6c0 5-3.5 9-7 10-3.5-1-7-5-7-10V6l7-4z"></path>
                                </svg>
                            </span>
                            <input type="text" id="fieldUkm" class="input-soft" readonly disabled>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="fieldPeriode" class="form-label">Periode</label>
                        <input type="text" id="fieldPeriode" class="input-soft no-icon" readonly disabled>
                    </div>
                </div>

                <div class="form-group" style="margin-top:6px;">
                    <label for="fieldAlasan" class="form-label">
                        <span>Alasan Bergabung <span style="color:#dc2626;">*</span></span>
                        <span id="alasanCounter" style="font-size:0.78rem;font-weight:600;color:var(--text-muted);font-variant-numeric:tabular-nums;">
                            0 / 500 karakter
                        </span>
                    </label>
                    <textarea
                        id="fieldAlasan"
                        name="alasan"
                        class="form-control"
                        rows="5"
                        maxlength="500"
                        placeholder="Tuliskan motivasi, minat, atau pengalaman yang relevan untuk bergabung dengan UKM ini (maksimal 500 karakter)..."
                        required
                    ></textarea>
                    <div class="form-hint">
                        Wajib diisi (minimal 10 karakter, maksimal 500 karakter). Status awal pendaftaran adalah <strong>Menunggu</strong> dengan jabatan <strong>Anggota</strong>.
                    </div>
                </div>

                <div style="display:flex;align-items:center;justify-content:flex-end;gap:10px;padding-top:16px;border-top:1px solid #f1f5f9;">
                    <a href="{{ url('/ukm/' . $ukmId) }}" class="btn btn-outline">Batal</a>
                    <button type="submit" id="btnKirimDaftar" class="btn btn-navy">
                        <span>Kirim Pendaftaran</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const ukmId = @json($ukmId);
    const MAX_CHARS = 500;
    const MIN_CHARS = 10;

    const session = window.UkmApi.getSession();
    if (!session) return;

    const formEl = document.getElementById('pendaftaranForm');
    const errorBox = document.getElementById('formErrorBox');
    const guardBox = document.getElementById('formGuardBox');
    const alasanInput = document.getElementById('fieldAlasan');
    const counterEl = document.getElementById('alasanCounter');
    const btnKirim = document.getElementById('btnKirimDaftar');

    document.getElementById('fieldNpm').value = session.npm;
    document.getElementById('fieldNama').value = session.nama;
    document.getElementById('fieldProdi').value = session.nama_prodi;

    function showError(msg) {
        errorBox.textContent = msg;
        errorBox.style.display = 'flex';
        errorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function updateCounter() {
        const len = alasanInput.value.length;
        counterEl.textContent = `${len} / ${MAX_CHARS} karakter`;
        counterEl.style.color = len >= MAX_CHARS ? '#b91c1c' : 'var(--text-muted)';
    }

    alasanInput.addEventListener('input', updateCounter);

    async function initForm() {
        try {
            const res = await window.UkmApi.getUkmDetail(ukmId);
            const u = res.data;
            const usage = res.quota_usage;

            document.getElementById('fieldUkm').value = `${u.nama_ukm} (${u.kategori})`;
            document.getElementById('fieldPeriode').value = res.periode;

            let blockedReason = '';
            if (u.status_pendaftaran === 'menunggu' || u.status_pendaftaran === 'diterima') {
                blockedReason = `Anda sudah terdaftar pada ${u.nama_ukm} untuk periode ${res.periode} (status: ${u.status_pendaftaran}).`;
            } else if (u.sisa_kuota <= 0) {
                blockedReason = `Kuota penerimaan ${u.nama_ukm} sudah penuh.`;
            } else if (u.jenis === 'Lembaga' && usage.lembagaCount >= usage.maxLembaga) {
                blockedReason = 'Anda sudah mencapai batas maksimal 1 pendaftaran Lembaga aktif.';
            } else if (u.jenis !== 'Lembaga' && usage.ukmCount >= usage.maxUkm) {
                blockedReason = 'Anda sudah mencapai batas maksimal 3 pendaftaran UKM aktif.';
            }

            if (blockedReason) {
                formEl.style.display = 'none';
                guardBox.innerHTML = `
                    <div class="alert alert-warning">
                        <div style="flex:1;">
                            <div style="font-weight:700;margin-bottom:4px;">Pendaftaran Tidak Dapat Dilanjutkan</div>
                            <div>${blockedReason}</div>
                            <div style="margin-top:12px;display:flex;gap:8px;flex-wrap:wrap;">
                                <a href="{{ url('/ukm') }}" class="btn btn-outline btn-sm">Kembali ke Daftar UKM</a>
                                <a href="{{ url('/ukm-saya') }}" class="btn btn-navy btn-sm">Buka UKM Saya</a>
                            </div>
                        </div>
                    </div>
                `;
                guardBox.style.display = 'block';
            }
        } catch (err) {
            formEl.style.display = 'none';
            showError(err.message || 'Data UKM tidak ditemukan.');
        }
    }

    formEl.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorBox.style.display = 'none';

        const check = window.UkmHelpers
            ? window.UkmHelpers.validateAlasan(alasanInput.value)
            : {
                valid: alasanInput.value.trim().length >= MIN_CHARS && alasanInput.value.trim().length <= MAX_CHARS,
                trimmed: alasanInput.value.trim(),
                error: 'Alasan bergabung tidak valid.'
            };

        if (!check.valid) {
            showError(check.error);
            alasanInput.focus();
            return;
        }
        const alasan = check.trimmed;

        btnKirim.disabled = true;
        const labelSpan = btnKirim.querySelector('span');
        if (labelSpan) labelSpan.textContent = 'Mengirim...';

        try {
            const res = await window.UkmApi.createPendaftaran({
                ukm_id: Number(ukmId),
                alasan
            });
            if (typeof window.refreshSubnavCount === 'function') {
                await window.refreshSubnavCount();
            }
            window.UkmApi.setFlash('success', res.message || 'Pendaftaran berhasil dikirim dan berstatus Menunggu.');
            if (typeof window.smoothNavigate === 'function') {
                window.smoothNavigate("{{ url('/ukm-saya') }}");
            } else {
                window.location.href = "{{ url('/ukm-saya') }}";
            }
        } catch (err) {
            showError(err.message || 'Gagal mengirim pendaftaran.');
            btnKirim.disabled = false;
            if (labelSpan) labelSpan.textContent = 'Kirim Pendaftaran';
        }
    });

    initForm();
})();
</script>
@endpush
