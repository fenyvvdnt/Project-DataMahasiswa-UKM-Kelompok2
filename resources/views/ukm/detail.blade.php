@extends('layouts.app')

@section('title', 'Detail UKM')

@section('content')
    <div style="margin-bottom:16px;">
        <a href="{{ url('/ukm') }}" class="btn btn-outline btn-sm">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Kembali ke Daftar UKM</span>
        </a>
    </div>

    <div id="detailContainer">
        <div class="card"><div class="card-body">Memuat detail UKM...</div></div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const ukmId = @json($ukmId);
    const container = document.getElementById('detailContainer');

    const STATUS_META = {
        menunggu: { label: 'Menunggu Verifikasi', badge: 'badge-status-menunggu', desc: 'Pendaftaran Anda telah diterima sistem dan sedang dalam peninjauan pengurus.' },
        diterima: { label: 'Diterima', badge: 'badge-status-diterima', desc: 'Selamat! Anda terdaftar sebagai anggota aktif pada periode ini.' },
        ditolak: { label: 'Ditolak', badge: 'badge-status-ditolak', desc: 'Mohon maaf, pendaftaran Anda pada periode ini belum dapat diterima.' },
        dibatalkan: { label: 'Dibatalkan', badge: 'badge-status-dibatalkan', desc: 'Anda telah membatalkan pendaftaran ini pada periode berjalan.' }
    };

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    async function renderDetail() {
        try {
            const res = await window.UkmApi.getUkmDetail(ukmId);
            const u = res.data;
            const usage = res.quota_usage;
            const isFull = u.sisa_kuota <= 0;
            const pct = u.kuota > 0 ? Math.min(100, Math.round((u.terisi / u.kuota) * 100)) : 100;
            const statusKey = u.status_pendaftaran;
            const alreadyRegistered = statusKey === 'menunggu' || statusKey === 'diterima' || statusKey === 'ditolak';

            const limitReached = u.jenis === 'Lembaga'
                ? (usage.lembagaCount >= usage.maxLembaga)
                : (usage.ukmCount >= usage.maxUkm);

            let actionAreaHtml = '';
            if (alreadyRegistered) {
                const meta = STATUS_META[statusKey] || { label: statusKey, badge: 'badge-ukm', desc: '' };
                actionAreaHtml = `
                    <div style="border:1px solid var(--border-color);background:var(--bg-subtle);border-radius:10px;padding:16px;">
                        <div style="font-size:0.76rem;font-weight:700;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.04em;margin-bottom:8px;">
                            Status Pendaftaran Anda
                        </div>
                        <div style="margin-bottom:8px;">
                            <span class="badge ${meta.badge}" style="font-size:0.86rem;padding:5px 12px;">${escapeHtml(meta.label)}</span>
                        </div>
                        <p style="margin:0 0 14px;font-size:0.84rem;color:var(--text-secondary);">
                            ${escapeHtml(meta.desc)}
                        </p>
                        <a href="{{ url('/ukm-saya') }}" class="btn btn-navy btn-sm" style="width:100%;">
                            Kelola di UKM Saya
                        </a>
                    </div>
                `;
            } else if (isFull) {
                actionAreaHtml = `
                    <div class="alert alert-error" style="margin-bottom:12px;">
                        <span>Kuota penerimaan anggota periode ${escapeHtml(res.periode)} telah penuh.</span>
                    </div>
                    <button type="button" class="btn btn-outline btn-lg" style="width:100%;" disabled aria-disabled="true">
                        Penuh — Tidak Dapat Mendaftar
                    </button>
                `;
            } else if (limitReached) {
                const limitMsg = u.jenis === 'Lembaga'
                    ? `Anda sudah memiliki ${usage.lembagaCount}/${usage.maxLembaga} pendaftaran Lembaga aktif.`
                    : `Anda sudah mencapai batas maksimal ${usage.ukmCount}/${usage.maxUkm} UKM aktif.`;
                actionAreaHtml = `
                    <div class="alert alert-warning" style="margin-bottom:12px;">
                        <span>${escapeHtml(limitMsg)}</span>
                    </div>
                    <button type="button" class="btn btn-outline btn-lg" style="width:100%;" disabled aria-disabled="true">
                        Batas Pendaftaran Tercapai
                    </button>
                `;
            } else {
                const cancelledNotice = statusKey === 'dibatalkan'
                    ? `<div class="alert alert-info" style="margin-bottom:12px;"><span>Pendaftaran sebelumnya telah dibatalkan. Anda dapat mengajukan pendaftaran ulang.</span></div>`
                    : '';
                actionAreaHtml = `
                    ${cancelledNotice}
                    <p style="margin:0 0 14px;font-size:0.85rem;color:var(--text-secondary);">
                        Pastikan alasan bergabung diisi dengan jelas. Pendaftaran yang dikirim berstatus <strong>Menunggu</strong> hingga diverifikasi pengurus.
                    </p>
                    <a href="{{ url('/ukm') }}/${u.id}/daftar" class="btn btn-primary btn-lg" style="width:100%;">
                        Daftar Sekarang
                    </a>
                `;
            }

            container.innerHTML = `
                <div class="detail-grid">
                    <section class="card" style="animation:cardPopIn 0.36s cubic-bezier(0.16,1,0.3,1) both;">
                        <div class="card-body">
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:10px;">
                                <span class="badge badge-category">${escapeHtml(u.kategori)}</span>
                                <span class="badge ${u.jenis === 'Lembaga' ? 'badge-lembaga' : 'badge-ukm'}">${escapeHtml(u.jenis)}</span>
                                <span class="badge badge-status-diterima">Aktif • Periode ${escapeHtml(res.periode)}</span>
                                ${isFull ? '<span class="badge badge-penuh">Penuh</span>' : ''}
                            </div>

                            <h1 class="page-title" style="font-size:1.7rem;margin-bottom:14px;">${escapeHtml(u.nama_ukm)}</h1>

                            <div style="font-size:0.82rem;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;color:var(--text-muted);margin-bottom:6px;">
                                Deskripsi Organisasi
                            </div>
                            <p style="margin:0;color:var(--text-primary);font-size:0.95rem;line-height:1.7;">
                                ${escapeHtml(u.deskripsi)}
                            </p>

                            <div class="info-list">
                                <div class="info-item">
                                    <div class="info-item-label">Pembina</div>
                                    <div class="info-item-value">${escapeHtml(u.pembina)}</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-item-label">Aturan Jenis</div>
                                    <div class="info-item-value">
                                        ${u.jenis === 'Lembaga' ? 'Lembaga (Maks. 1 Aktif)' : 'UKM (Maks. 3 UKM Aktif)'}
                                    </div>
                                </div>
                                <div class="info-item">
                                    <div class="info-item-label">Kuota Penerimaan</div>
                                    <div class="info-item-value">${u.kuota} Mahasiswa</div>
                                </div>
                                <div class="info-item">
                                    <div class="info-item-label">Sisa Kuota Saat Ini</div>
                                    <div class="info-item-value" style="color:${isFull ? '#b91c1c' : '#15803d'};">
                                        ${isFull ? 'Penuh (0 tersisa)' : u.sisa_kuota + ' kursi tersisa'}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <aside class="card" style="animation:cardPopIn 0.36s cubic-bezier(0.16,1,0.3,1) 60ms both;">
                        <div class="card-body">
                            <h2 style="margin:0 0 14px;font-size:1.05rem;font-weight:700;color:var(--navy-900);">
                                Kuota &amp; Pendaftaran
                            </h2>

                            <div class="quota-meter" style="margin-top:0;margin-bottom:18px;">
                                <div class="quota-meter-head">
                                    <span style="color:var(--text-secondary);">Anggota Diterima</span>
                                    <span style="font-variant-numeric:tabular-nums;">${u.terisi} / ${u.kuota}</span>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-fill ${isFull ? 'full' : ''}" style="width:${pct}%"></div>
                                </div>
                            </div>

                            ${actionAreaHtml}
                        </div>
                    </aside>
                </div>
            `;
        } catch (err) {
            container.innerHTML = `
                <div class="alert alert-error">
                    <span>${escapeHtml(err.message || 'Data UKM tidak ditemukan.')}</span>
                </div>
            `;
        }
    }

    renderDetail();
})();
</script>
@endpush
