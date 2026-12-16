@extends('layouts.app')

@section('title', 'Daftar UKM')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Daftar Unit Kegiatan Mahasiswa</h1>
            <p class="page-subtitle">
                Jelajahi UKM dan Lembaga kemahasiswaan yang aktif pada periode 2026/2027.
            </p>
        </div>
    </div>

    <!-- Ringkasan Batas Pendaftaran Mahasiswa -->
    <div class="quota-summary-grid">
        <div class="quota-stat-card">
            <div>
                <div class="quota-stat-label">Pendaftaran Jenis UKM</div>
                <div class="quota-stat-desc">Maksimal 3 UKM aktif (status menunggu atau diterima)</div>
            </div>
            <div class="quota-stat-value" id="statUkmUsage">0 / 3</div>
        </div>
        <div class="quota-stat-card">
            <div>
                <div class="quota-stat-label">Pendaftaran Lembaga (BEM)</div>
                <div class="quota-stat-desc">Maksimal 1 pendaftaran aktif (tidak mengurangi kuota UKM)</div>
            </div>
            <div class="quota-stat-value" id="statLembagaUsage">0 / 1</div>
        </div>
    </div>

    <!-- Kolom Pencarian & Tombol Filter Kategori -->
    <div class="filter-toolbar">
        <div class="search-row">
            <div class="search-input-wrap">
                <span class="search-input-icon" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </span>
                <input
                    type="search"
                    id="searchUkmInput"
                    class="form-control"
                    placeholder="Cari nama UKM atau Lembaga (misal: Badminton, Tax Center, BEM)..."
                    aria-label="Cari nama UKM"
                >
            </div>
            <div style="font-size:0.84rem;color:var(--text-muted);" id="ukmResultCount">Menampilkan 0 organisasi</div>
        </div>

        <div class="category-pills" role="group" aria-label="Filter Kategori UKM">
            <button type="button" class="pill-btn active" data-category="Semua">Semua</button>
            <button type="button" class="pill-btn" data-category="Olahraga">Olahraga</button>
            <button type="button" class="pill-btn" data-category="Seni">Seni</button>
            <button type="button" class="pill-btn" data-category="Keilmuan">Keilmuan</button>
            <button type="button" class="pill-btn" data-category="Alam">Alam</button>
            <button type="button" class="pill-btn" data-category="Lembaga">Lembaga</button>
        </div>
    </div>

    <!-- Grid Kartu UKM -->
    <div id="ukmGrid" class="ukm-grid"></div>
@endsection

@push('scripts')
<script>
(function () {
    const searchInput = document.getElementById('searchUkmInput');
    const filterButtons = document.querySelectorAll('.pill-btn[data-category]');
    const gridEl = document.getElementById('ukmGrid');
    const resultCountEl = document.getElementById('ukmResultCount');
    const statUkmEl = document.getElementById('statUkmUsage');
    const statLembagaEl = document.getElementById('statLembagaUsage');

    let selectedCategory = 'Semua';
    let searchQuery = '';

    const STATUS_LABELS = {
        menunggu: 'Menunggu',
        diterima: 'Diterima',
        ditolak: 'Ditolak',
        dibatalkan: 'Dibatalkan'
    };

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    async function loadUkm() {
        try {
            const res = await window.UkmApi.getUkmList({
                kategori: selectedCategory,
                q: searchQuery
            });

            if (res.quota_usage) {
                statUkmEl.textContent = `${res.quota_usage.ukmCount} / ${res.quota_usage.maxUkm}`;
                statLembagaEl.textContent = `${res.quota_usage.lembagaCount} / ${res.quota_usage.maxLembaga}`;
            }

            const items = res.data || [];
            resultCountEl.textContent = `Menampilkan ${items.length} organisasi`;

            if (items.length === 0) {
                gridEl.className = '';
                gridEl.innerHTML = `
                    <div class="empty-state">
                        <div style="font-size:1.05rem;font-weight:700;color:var(--navy-900);margin-bottom:6px;">
                            UKM Tidak Ditemukan
                        </div>
                        <p style="margin:0 0 14px;font-size:0.88rem;color:var(--text-secondary);">
                            Tidak ada UKM aktif yang sesuai dengan kata kunci atau kategori yang dipilih.
                        </p>
                        <button type="button" id="btnResetFilter" class="btn btn-outline btn-sm">Tampilkan Semua UKM</button>
                    </div>
                `;
                document.getElementById('btnResetFilter').addEventListener('click', () => {
                    selectedCategory = 'Semua';
                    searchQuery = '';
                    searchInput.value = '';
                    filterButtons.forEach(b => b.classList.toggle('active', b.dataset.category === 'Semua'));
                    loadUkm();
                });
                return;
            }

            gridEl.className = 'ukm-grid';
            gridEl.innerHTML = items.map((u, idx) => {
                const isFull = u.sisa_kuota <= 0;
                const pct = u.kuota > 0 ? Math.min(100, Math.round((u.terisi / u.kuota) * 100)) : 100;
                const alreadyReg = u.status_pendaftaran === 'menunggu' || u.status_pendaftaran === 'diterima' || u.status_pendaftaran === 'ditolak';
                const jenisBadge = u.jenis === 'Lembaga'
                    ? '<span class="badge badge-lembaga">Lembaga</span>'
                    : '<span class="badge badge-ukm">UKM</span>';

                const limitReached = u.jenis === 'Lembaga'
                    ? (res.quota_usage && res.quota_usage.lembagaCount >= res.quota_usage.maxLembaga)
                    : (res.quota_usage && res.quota_usage.ukmCount >= res.quota_usage.maxUkm);

                let actionButtonHtml = '';
                if (alreadyReg) {
                    const label = STATUS_LABELS[u.status_pendaftaran] || u.status_pendaftaran;
                    actionButtonHtml = `
                        <button type="button" class="btn btn-outline btn-sm" disabled title="Anda sudah terdaftar pada periode ini">
                            ${escapeHtml(label)}
                        </button>
                    `;
                } else if (isFull) {
                    actionButtonHtml = `
                        <button type="button" class="btn btn-outline btn-sm" disabled aria-disabled="true">
                            Penuh
                        </button>
                    `;
                } else if (limitReached) {
                    actionButtonHtml = `
                        <button type="button" class="btn btn-outline btn-sm" disabled title="Batas maksimal pendaftaran tercapai">
                            Batas Tercapai
                        </button>
                    `;
                } else {
                    actionButtonHtml = `
                        <a href="{{ url('/ukm') }}/${u.id}/daftar" class="btn btn-primary btn-sm">
                            Daftar
                        </a>
                    `;
                }

                return `
                    <article class="ukm-card" style="animation-delay:${Math.min(idx * 45, 360)}ms;">
                        <div>
                            <div class="ukm-card-top">
                                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                    <span class="badge badge-category">${escapeHtml(u.kategori)}</span>
                                    ${jenisBadge}
                                </div>
                                ${isFull ? '<span class="badge badge-penuh">Penuh</span>' : ''}
                            </div>

                            <h2 class="ukm-card-title">${escapeHtml(u.nama_ukm)}</h2>
                            <p class="ukm-card-desc">${escapeHtml(u.deskripsi)}</p>

                            <div class="quota-meter">
                                <div class="quota-meter-head">
                                    <span style="color:var(--text-secondary);">Sisa Kuota</span>
                                    <span style="color:${isFull ? '#b91c1c' : 'var(--navy-900)'};font-variant-numeric:tabular-nums;">
                                        ${isFull ? 'Penuh (0 / ' + u.kuota + ')' : u.sisa_kuota + ' / ' + u.kuota + ' kursi'}
                                    </span>
                                </div>
                                <div class="progress-track">
                                    <div class="progress-fill ${isFull ? 'full' : ''}" style="width:${pct}%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="ukm-card-actions">
                            <a href="{{ url('/ukm') }}/${u.id}" class="btn btn-outline btn-sm">
                                Lihat Detail
                            </a>
                            ${actionButtonHtml}
                        </div>
                    </article>
                `;
            }).join('');
        } catch (err) {
            window.showFlash('error', err.message || 'Gagal memuat daftar UKM.');
        }
    }

    searchInput.addEventListener('input', (e) => {
        searchQuery = e.target.value;
        loadUkm();
    });

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            selectedCategory = btn.dataset.category;
            filterButtons.forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            loadUkm();
        });
    });

    loadUkm();
})();
</script>
@endpush
