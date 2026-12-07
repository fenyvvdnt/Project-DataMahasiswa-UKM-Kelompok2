@extends('layouts.app')

@section('title', 'UKM Saya')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">UKM Saya</h1>
            <p class="page-subtitle">
                Pantau status pendaftaran UKM Anda, batalkan pengajuan yang masih menunggu, atau unduh surat keterangan anggota aktif.
            </p>
        </div>
        <a href="{{ url('/ukm') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            <span>Jelajahi Daftar UKM</span>
        </a>
    </div>

    <!-- Ringkasan Kuota Aktif Mahasiswa -->
    <div class="quota-summary-grid">
        <div class="quota-stat-card">
            <div>
                <div class="quota-stat-label">Kuota Jenis UKM Terpakai</div>
                <div class="quota-stat-desc">Menghitung status menunggu dan diterima (maks. 3)</div>
            </div>
            <div class="quota-stat-value" id="myStatUkm">0 / 3</div>
        </div>
        <div class="quota-stat-card">
            <div>
                <div class="quota-stat-label">Kuota Lembaga (BEM)</div>
                <div class="quota-stat-desc">Aturan terpisah untuk lembaga eksekutif (maks. 1)</div>
            </div>
            <div class="quota-stat-value" id="myStatLembaga">0 / 1</div>
        </div>
    </div>

    <!-- Daftar Pendaftaran -->
    <div id="myRegList" class="reg-list"></div>

    <!-- Panel Pengujian Keputusan Pengurus (API PATCH /api/pendaftaran/{id}/keputusan) -->
    <section class="demo-panel" id="demoPengurusPanel">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
            <div>
                <div style="font-size:0.86rem;font-weight:700;color:var(--navy-900);">
                    Simulasi Keputusan Pengurus (API Pengujian)
                </div>
                <div style="font-size:0.8rem;color:var(--text-secondary);">
                    Memanggil <code>PATCH /api/pendaftaran/{id}/keputusan</code> untuk menguji perubahan status ke <strong>diterima/ditolak</strong> dan fitur <strong>Unduh Surat Keterangan</strong>.
                </div>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" id="btnToggleDemoBody" class="btn btn-outline btn-sm">Tampilkan Simulasi</button>
                <button type="button" id="btnResetDemoData" class="btn btn-outline btn-sm">Muat Ulang Data</button>
            </div>
        </div>
        <div id="demoPengurusBody" style="display:none;margin-top:14px;padding-top:14px;border-top:1px solid var(--border-color);"></div>
    </section>

    <!-- Modal Konfirmasi Pembatalan -->
    <div id="cancelModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="cancelModalTitle">
        <div class="modal-panel">
            <div class="modal-header">
                <h3 id="cancelModalTitle" class="modal-title">Konfirmasi Pembatalan Pendaftaran</h3>
            </div>
            <div class="modal-body">
                <p style="margin:0;font-size:0.92rem;color:var(--text-secondary);" id="cancelModalMessage">
                    Apakah Anda yakin ingin membatalkan pendaftaran ini?
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" id="btnCloseCancelModal" class="btn btn-outline">Kembali</button>
                <button type="button" id="btnConfirmCancel" class="btn btn-danger-outline">Ya, Batalkan Pendaftaran</button>
            </div>
        </div>
    </div>

    @include('partials.surat-modal')
@endsection

@push('scripts')
<script>
(function () {
    const listEl = document.getElementById('myRegList');
    const statUkmEl = document.getElementById('myStatUkm');
    const statLembagaEl = document.getElementById('myStatLembaga');

    const cancelModal = document.getElementById('cancelModal');
    const cancelMsgEl = document.getElementById('cancelModalMessage');
    const btnCloseCancel = document.getElementById('btnCloseCancelModal');
    const btnConfirmCancel = document.getElementById('btnConfirmCancel');

    const suratModal = document.getElementById('suratModal');
    const btnCloseSuratTop = document.getElementById('btnCloseSuratTop');
    const btnCloseSuratBottom = document.getElementById('btnCloseSuratBottom');
    const btnPrintSurat = document.getElementById('btnPrintSurat');

    const btnToggleDemoBody = document.getElementById('btnToggleDemoBody');
    const demoBody = document.getElementById('demoPengurusBody');
    const btnResetDemoData = document.getElementById('btnResetDemoData');

    let pendingCancelId = null;

    const STATUS_MAP = {
        menunggu: { label: 'Menunggu', cls: 'badge-status-menunggu' },
        diterima: { label: 'Diterima', cls: 'badge-status-diterima' },
        ditolak: { label: 'Ditolak', cls: 'badge-status-ditolak' },
        dibatalkan: { label: 'Dibatalkan', cls: 'badge-status-dibatalkan' }
    };

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function openCancelModal(id, namaUkm) {
        pendingCancelId = id;
        cancelMsgEl.innerHTML = `Apakah Anda yakin ingin membatalkan pendaftaran ke <strong>${escapeHtml(namaUkm)}</strong>? Status akan berubah menjadi <strong>Dibatalkan</strong>.`;
        cancelModal.classList.add('open');
    }

    function closeCancelModal() {
        pendingCancelId = null;
        cancelModal.classList.remove('open');
    }

    function closeSuratModal() {
        suratModal.classList.remove('open');
    }

    async function openSuratModal(id) {
        try {
            const data = await window.UkmApi.getSuratData(id);
            if (!data) return;

            document.getElementById('suratNomor').textContent = data.nomor_surat;
            document.getElementById('suratNama').textContent = data.nama;
            document.getElementById('suratNpm').textContent = data.npm;
            document.getElementById('suratProdi').textContent = data.nama_prodi;
            document.getElementById('suratUkm').textContent = `${data.nama_ukm} (${data.kategori})`;
            document.getElementById('suratJabatan').textContent = data.jabatan || 'Anggota';
            document.getElementById('suratPeriode').textContent = data.periode;
            document.getElementById('suratTanggal').textContent = window.UkmApi.formatTanggalId(data.tanggal_diputuskan);
            document.getElementById('suratPembina').textContent = data.pembina;

            suratModal.classList.add('open');
            // Refresh daftar agar nomor_surat yang baru dibuat langsung tampak pada kartu
            await loadMyRegistrations();
        } catch (err) {
            window.showFlash('error', err.message || 'Gagal membuka surat keterangan.');
        }
    }

    function renderDemoControls(items) {
        const waiting = items.filter((i) => i.status === 'menunggu');
        if (waiting.length === 0) {
            demoBody.innerHTML = '<div style="font-size:0.84rem;color:var(--text-muted);">Tidak ada pendaftaran berstatus menunggu untuk disimulasikan.</div>';
            return;
        }
        demoBody.innerHTML = waiting.map((item) => `
            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 12px;background:#fff;border:1px solid var(--border-color);border-radius:8px;margin-bottom:8px;flex-wrap:wrap;">
                <div>
                    <strong style="font-size:0.88rem;color:var(--navy-900);">${escapeHtml(item.nama_ukm)}</strong>
                    <span style="font-size:0.8rem;color:var(--text-muted);margin-left:6px;">(${escapeHtml(item.periode)})</span>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="button" class="btn btn-success btn-sm" data-decide-id="${item.id}" data-decide-status="diterima">
                        Simulasikan Diterima
                    </button>
                    <button type="button" class="btn btn-danger-outline btn-sm" data-decide-id="${item.id}" data-decide-status="ditolak">
                        Simulasikan Ditolak
                    </button>
                </div>
            </div>
        `).join('');

        demoBody.querySelectorAll('[data-decide-id]').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const id = Number(btn.dataset.decideId);
                const status = btn.dataset.decideStatus;
                try {
                    const res = await window.UkmApi.decidePendaftaran(id, status);
                    window.showFlash('success', res.message);
                    await loadMyRegistrations();
                } catch (err) {
                    window.showFlash('error', err.message || 'Gagal memproses keputusan.');
                }
            });
        });
    }

    async function loadMyRegistrations() {
        try {
            const res = await window.UkmApi.getMyPendaftaran();
            const items = res.data || [];

            if (res.quota_usage) {
                statUkmEl.textContent = `${res.quota_usage.ukmCount} / ${res.quota_usage.maxUkm}`;
                statLembagaEl.textContent = `${res.quota_usage.lembagaCount} / ${res.quota_usage.maxLembaga}`;
            }

            if (typeof window.refreshSubnavCount === 'function') {
                window.refreshSubnavCount();
            }

            renderDemoControls(items);

            if (items.length === 0) {
                listEl.innerHTML = `
                    <div class="empty-state">
                        <div style="font-size:1.05rem;font-weight:700;color:var(--navy-900);margin-bottom:6px;">
                            Belum Ada Pendaftaran UKM
                        </div>
                        <p style="margin:0 0 16px;font-size:0.88rem;color:var(--text-secondary);">
                            Anda belum mengajukan pendaftaran UKM atau Lembaga pada periode aktif ini.
                        </p>
                        <a href="{{ url('/ukm') }}" class="btn btn-primary btn-sm">Lihat Daftar UKM</a>
                    </div>
                `;
                return;
            }

            listEl.innerHTML = items.map((item, idx) => {
                const st = STATUS_MAP[item.status] || { label: item.status, cls: 'badge-ukm' };
                const jenisBadge = item.jenis === 'Lembaga'
                    ? '<span class="badge badge-lembaga">Lembaga</span>'
                    : '<span class="badge badge-ukm">UKM</span>';

                // Tombol Batalkan hanya di status menunggu
                // Tombol Unduh Surat Keterangan hanya di status diterima
                let actionButtons = '';
                if (item.status === 'menunggu') {
                    actionButtons = `
                        <button type="button" class="btn btn-danger-outline btn-sm" data-cancel-id="${item.id}" data-cancel-name="${escapeHtml(item.nama_ukm)}">
                            Batalkan
                        </button>
                    `;
                } else if (item.status === 'diterima') {
                    actionButtons = `
                        <button type="button" class="btn btn-success btn-sm" data-surat-id="${item.id}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="7 10 12 15 17 10"></polyline>
                                <line x1="12" y1="15" x2="12" y2="3"></line>
                            </svg>
                            <span>Unduh Surat Keterangan</span>
                        </button>
                    `;
                }

                return `
                    <article class="reg-card" style="animation-delay:${Math.min(idx * 55, 330)}ms;">
                        <div class="reg-card-header">
                            <div>
                                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:6px;">
                                    <span class="badge badge-category">${escapeHtml(item.kategori)}</span>
                                    ${jenisBadge}
                                    <span class="badge ${st.cls}">${escapeHtml(st.label)}</span>
                                </div>
                                <h2 style="margin:0;font-size:1.18rem;font-weight:700;color:var(--navy-900);">
                                    ${escapeHtml(item.nama_ukm)}
                                </h2>
                            </div>
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                <a href="{{ url('/ukm') }}/${item.ukm_id}" class="btn btn-outline btn-sm">Detail UKM</a>
                                ${actionButtons}
                            </div>
                        </div>

                        <div class="reg-meta-grid">
                            <div>
                                <div class="reg-meta-label">Periode</div>
                                <div class="reg-meta-val">${escapeHtml(item.periode)}</div>
                            </div>
                            <div>
                                <div class="reg-meta-label">Jabatan</div>
                                <div class="reg-meta-val">${escapeHtml(item.jabatan || 'Anggota')}</div>
                            </div>
                            <div>
                                <div class="reg-meta-label">Tanggal Daftar</div>
                                <div class="reg-meta-val">${escapeHtml(window.UkmApi.formatTanggalId(item.tanggal_daftar))}</div>
                            </div>
                            <div>
                                <div class="reg-meta-label">Nomor Surat</div>
                                <div class="reg-meta-val" style="font-variant-numeric:tabular-nums;">
                                    ${item.nomor_surat ? escapeHtml(item.nomor_surat) : '<span style="color:var(--text-muted);font-weight:500;">Belum diterbitkan</span>'}
                                </div>
                            </div>
                        </div>

                        <div class="reg-reason-box">
                            <strong style="color:var(--text-primary);">Alasan Bergabung:</strong>
                            <span>${escapeHtml(item.alasan)}</span>
                        </div>

                        <div class="reg-card-footer">
                            <span style="font-size:0.8rem;color:var(--text-muted);">
                                ${item.tanggal_diputuskan
                                    ? 'Diputuskan pada ' + escapeHtml(window.UkmApi.formatTanggalId(item.tanggal_diputuskan))
                                    : 'Menunggu keputusan pengurus UKM'}
                            </span>
                            <span style="font-size:0.8rem;color:var(--text-muted);">
                                Pembina: ${escapeHtml(item.pembina)}
                            </span>
                        </div>
                    </article>
                `;
            }).join('');

            listEl.querySelectorAll('[data-cancel-id]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    openCancelModal(Number(btn.dataset.cancelId), btn.dataset.cancelName);
                });
            });

            listEl.querySelectorAll('[data-surat-id]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    openSuratModal(Number(btn.dataset.suratId));
                });
            });
        } catch (err) {
            window.showFlash('error', err.message || 'Gagal memuat pendaftaran Anda.');
        }
    }

    btnCloseCancel.addEventListener('click', closeCancelModal);
    cancelModal.addEventListener('click', (e) => {
        if (e.target === cancelModal) closeCancelModal();
    });

    btnConfirmCancel.addEventListener('click', async () => {
        if (!pendingCancelId) return;
        try {
            const res = await window.UkmApi.cancelPendaftaran(pendingCancelId);
            closeCancelModal();
            window.showFlash('success', res.message || 'Pendaftaran berhasil dibatalkan.');
            await loadMyRegistrations();
        } catch (err) {
            closeCancelModal();
            window.showFlash('error', err.message || 'Gagal membatalkan pendaftaran.');
        }
    });

    btnCloseSuratTop.addEventListener('click', closeSuratModal);
    btnCloseSuratBottom.addEventListener('click', closeSuratModal);
    suratModal.addEventListener('click', (e) => {
        if (e.target === suratModal) closeSuratModal();
    });
    btnPrintSurat.addEventListener('click', () => {
        window.print();
    });

    btnToggleDemoBody.addEventListener('click', () => {
        const isOpen = demoBody.style.display === 'block';
        demoBody.style.display = isOpen ? 'none' : 'block';
        btnToggleDemoBody.textContent = isOpen ? 'Tampilkan Simulasi' : 'Sembunyikan Simulasi';
    });

    btnResetDemoData.addEventListener('click', () => {
        if (window.APP_CONFIG.useMockApi) {
            window.UkmApi.resetDemoData();
        }
        window.showFlash('success', 'Daftar pendaftaran berhasil dimuat ulang dari server.');
        loadMyRegistrations();
    });

    loadMyRegistrations();
})();
</script>
@endpush
