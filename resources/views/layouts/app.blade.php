<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Portal UKM Mahasiswa') — Sistem Informasi Akademik</title>
    @include('partials.styles')
    @stack('styles')
</head>
<body class="app-shell">
    <!-- Top Academic Header -->
    <header class="academic-topbar">
        <div class="container topbar-inner">
            <div class="topbar-left">
                <a href="{{ url('/ukm') }}" class="brand">
                    <div class="brand-emblem" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                        </svg>
                    </div>
                    <div>
                        <div class="brand-title">Portal Kemahasiswaan</div>
                        <div class="brand-subtitle">Sistem Pendaftaran UKM</div>
                    </div>
                </a>
            </div>

            <div class="topbar-right">
                <!-- Notifikasi Status Pendaftaran -->
                <div class="topbar-dropdown-wrap" id="notifWrap">
                    <button
                        type="button"
                        id="btnNotifications"
                        class="topbar-icon-btn"
                        aria-label="Notifikasi"
                        aria-expanded="false"
                        aria-controls="notifPopover"
                        title="Notifikasi"
                    >
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                        <span class="notif-badge" id="notifBadge" style="display:none;">0</span>
                    </button>

                    <div id="notifPopover" class="topbar-popover notif-popover" role="region" aria-label="Daftar Notifikasi">
                        <div class="popover-head">
                            <span class="popover-title">Notifikasi</span>
                            <button type="button" id="btnMarkAllRead" class="popover-action-link">Tandai sudah dibaca</button>
                        </div>
                        <div id="notifList" class="notif-list">
                            <div style="padding:20px 16px;text-align:center;font-size:0.84rem;color:var(--text-muted);">
                                Memuat notifikasi...
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Logo User (Klik untuk Profil & Tombol Keluar) -->
                <div class="topbar-dropdown-wrap" id="userWrap">
                    <button
                        type="button"
                        id="btnUserMenu"
                        class="topbar-icon-btn"
                        aria-label="Profil Mahasiswa"
                        aria-expanded="false"
                        aria-controls="userPopover"
                        title="Profil Akun"
                    >
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </button>

                    <div id="userPopover" class="topbar-popover" role="region" aria-label="Profil Mahasiswa">
                        <div class="profile-popover-header">
                            <div class="student-avatar" id="headerStudentAvatar">M</div>
                            <div style="min-width:0;">
                                <div style="font-size:0.9rem;font-weight:700;color:var(--navy-900);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" id="popoverUserName">Memuat...</div>
                                <div style="font-size:0.76rem;color:var(--text-muted);" id="popoverUserProdi">-</div>
                            </div>
                        </div>
                        <div class="profile-popover-body">
                            <div class="profile-detail-row">
                                <div>
                                    <div class="profile-detail-label">Nama Lengkap</div>
                                    <div class="profile-detail-val" id="popoverDetailNama">-</div>
                                </div>
                                <div>
                                    <div class="profile-detail-label">NPM</div>
                                    <div class="profile-detail-val" id="popoverDetailNpm">-</div>
                                </div>
                            </div>
                            <button type="button" id="btnLogout" class="popover-logout-btn">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                                <span>Keluar</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Sub-navigasi Halaman UKM -->
    <div class="workspace-subnav">
        <div class="container subnav-inner">
            <div class="subnav-tabs" role="navigation" aria-label="Navigasi UKM">
                <a href="{{ url('/ukm') }}" class="subnav-tab {{ request()->is('ukm') || request()->is('ukm/*') ? 'active' : '' }}">
                    Daftar UKM
                </a>
                <a href="{{ url('/ukm-saya') }}" class="subnav-tab {{ request()->is('ukm-saya') ? 'active' : '' }}">
                    <span>UKM Saya</span>
                    <span class="subnav-count" id="subnavMyCount">0</span>
                </a>
            </div>
            <div class="periode-pill">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                    <line x1="16" y1="2" x2="16" y2="6"></line>
                    <line x1="8" y1="2" x2="8" y2="6"></line>
                    <line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
                <span>Periode Aktif: <strong id="subnavPeriode">2026/2027</strong></span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="app-main" id="appMain">
        <div class="container">
            <div id="globalFlash" style="display:none;"></div>
            @yield('content')
        </div>
    </main>

    <!-- Footer Akademik -->
    <footer class="academic-footer">
        <div class="container footer-inner">
            <span>&copy; {{ date('Y') }} Bagian Kemahasiswaan &amp; Akademik — Sistem Informasi Unit Kegiatan Mahasiswa</span>
            <span>Mode Frontend (Data Simulasi Terintegrasi Kontrak API)</span>
        </div>
    </footer>

    @include('partials.mock-api')
    <script>
        (function () {
            const session = window.UkmApi.getSession();
            if (!session) {
                window.location.replace("{{ url('/login') }}");
                return;
            }

            const NOTIF_READ_KEY = `sim_ukm_read_notifs_${session.npm}`;

            function getReadSet() {
                try {
                    const raw = localStorage.getItem(NOTIF_READ_KEY);
                    return new Set(raw ? JSON.parse(raw) : []);
                } catch (e) {
                    return new Set();
                }
            }

            function saveReadSet(set) {
                localStorage.setItem(NOTIF_READ_KEY, JSON.stringify(Array.from(set)));
            }

            function escapeHtml(str) {
                return String(str || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;');
            }

            // Isi profil mahasiswa pada popover logo user
            const avatarEl = document.getElementById('headerStudentAvatar');
            const popName = document.getElementById('popoverUserName');
            const popProdi = document.getElementById('popoverUserProdi');
            const popDetailNama = document.getElementById('popoverDetailNama');
            const popDetailNpm = document.getElementById('popoverDetailNpm');
            const periodeEl = document.getElementById('subnavPeriode');

            if (popName) popName.textContent = session.nama;
            if (popProdi) popProdi.textContent = session.nama_prodi;
            if (popDetailNama) popDetailNama.textContent = session.nama;
            if (popDetailNpm) popDetailNpm.textContent = session.npm;
            if (avatarEl) {
                const initials = String(session.nama || 'M')
                    .split(/\s+/)
                    .slice(0, 2)
                    .map(w => w.charAt(0).toUpperCase())
                    .join('');
                avatarEl.textContent = initials || 'M';
            }
            if (periodeEl) periodeEl.textContent = window.UkmApi.PERIODE_AKTIF;

            // Popover controls
            const btnNotif = document.getElementById('btnNotifications');
            const notifPopover = document.getElementById('notifPopover');
            const notifBadge = document.getElementById('notifBadge');
            const notifListEl = document.getElementById('notifList');
            const btnMarkAllRead = document.getElementById('btnMarkAllRead');

            const btnUserMenu = document.getElementById('btnUserMenu');
            const userPopover = document.getElementById('userPopover');

            function closeAllPopovers() {
                notifPopover.classList.remove('open');
                btnNotif.setAttribute('aria-expanded', 'false');
                userPopover.classList.remove('open');
                btnUserMenu.setAttribute('aria-expanded', 'false');
            }

            btnNotif.addEventListener('click', (e) => {
                e.stopPropagation();
                const willOpen = !notifPopover.classList.contains('open');
                closeAllPopovers();
                if (willOpen) {
                    notifPopover.classList.add('open');
                    btnNotif.setAttribute('aria-expanded', 'true');
                }
            });

            btnUserMenu.addEventListener('click', (e) => {
                e.stopPropagation();
                const willOpen = !userPopover.classList.contains('open');
                closeAllPopovers();
                if (willOpen) {
                    userPopover.classList.add('open');
                    btnUserMenu.setAttribute('aria-expanded', 'true');
                }
            });

            notifPopover.addEventListener('click', (e) => e.stopPropagation());
            userPopover.addEventListener('click', (e) => e.stopPropagation());
            document.addEventListener('click', closeAllPopovers);
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') closeAllPopovers();
            });

            let latestNotifKeys = [];

            window.refreshNotifications = async function () {
                try {
                    const res = await window.UkmApi.getMyPendaftaran();
                    const items = (res && Array.isArray(res.data)) ? res.data : [];
                    const readSet = getReadSet();

                    // Prioritaskan pemberitahuan diterima & ditolak (hasil keputusan), lalu menunggu
                    const notifs = items
                        .filter((p) => p.status === 'diterima' || p.status === 'ditolak' || p.status === 'menunggu')
                        .sort((a, b) => {
                            const order = { diterima: 0, ditolak: 1, menunggu: 2 };
                            return (order[a.status] ?? 9) - (order[b.status] ?? 9);
                        });

                    latestNotifKeys = notifs
                        .filter((p) => p.status === 'diterima' || p.status === 'ditolak')
                        .map((p) => `${p.id}:${p.status}`);

                    const unreadCount = latestNotifKeys.filter((k) => !readSet.has(k)).length;
                    if (unreadCount > 0) {
                        notifBadge.textContent = unreadCount;
                        notifBadge.style.display = 'inline-flex';
                    } else {
                        notifBadge.style.display = 'none';
                    }

                    if (notifs.length === 0) {
                        notifListEl.innerHTML = `
                            <div style="padding:24px 16px;text-align:center;font-size:0.84rem;color:var(--text-muted);">
                                Belum ada pemberitahuan pendaftaran UKM.
                            </div>
                        `;
                        return;
                    }

                    notifListEl.innerHTML = notifs.map((p) => {
                        const key = `${p.id}:${p.status}`;
                        const isDecided = p.status === 'diterima' || p.status === 'ditolak';
                        const isUnread = isDecided && !readSet.has(key);

                        let iconClass = 'waiting';
                        let iconSvg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>';
                        let titleText = `Menunggu Verifikasi — ${escapeHtml(p.nama_ukm)}`;
                        let bodyText = `Pendaftaran Anda pada periode ${escapeHtml(p.periode)} sedang ditinjau pengurus.`;

                        if (p.status === 'diterima') {
                            iconClass = 'accepted';
                            iconSvg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>';
                            titleText = `Pendaftaran Diterima — ${escapeHtml(p.nama_ukm)}`;
                            bodyText = `Selamat! Anda resmi diterima sebagai anggota. Surat keterangan sudah dapat diunduh.`;
                        } else if (p.status === 'ditolak') {
                            iconClass = 'rejected';
                            iconSvg = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>';
                            titleText = `Pendaftaran Ditolak — ${escapeHtml(p.nama_ukm)}`;
                            bodyText = `Pendaftaran Anda pada periode ${escapeHtml(p.periode)} belum dapat diterima.`;
                        }

                        return `
                            <a href="{{ url('/ukm-saya') }}" class="notif-item ${isUnread ? 'unread' : ''}" data-notif-key="${isDecided ? key : ''}">
                                <div class="notif-item-icon ${iconClass}">${iconSvg}</div>
                                <div style="min-width:0;flex:1;">
                                    <div style="font-size:0.83rem;font-weight:700;color:var(--navy-900);margin-bottom:2px;">${titleText}</div>
                                    <div style="font-size:0.78rem;color:var(--text-secondary);line-height:1.4;">${bodyText}</div>
                                </div>
                            </a>
                        `;
                    }).join('');

                    notifListEl.querySelectorAll('[data-notif-key]').forEach((el) => {
                        el.addEventListener('click', () => {
                            const k = el.getAttribute('data-notif-key');
                            if (k) {
                                const set = getReadSet();
                                set.add(k);
                                saveReadSet(set);
                            }
                        });
                    });
                } catch (e) {
                    // ignore
                }
            };

            btnMarkAllRead.addEventListener('click', () => {
                const set = getReadSet();
                latestNotifKeys.forEach((k) => set.add(k));
                saveReadSet(set);
                window.refreshNotifications();
            });

            // Update jumlah pendaftaran di tab UKM Saya & sinkronkan notifikasi
            window.refreshSubnavCount = async function () {
                try {
                    const res = await window.UkmApi.getMyPendaftaran();
                    const countEl = document.getElementById('subnavMyCount');
                    if (countEl && res && Array.isArray(res.data)) {
                        countEl.textContent = res.data.length;
                    }
                    window.refreshNotifications();
                } catch (e) {
                    // ignore
                }
            };
            window.refreshSubnavCount();

            // Tampilkan flash message jika ada
            window.showFlash = function (type, message) {
                const box = document.getElementById('globalFlash');
                if (!box) return;
                const cls = type === 'error' ? 'alert-error' : (type === 'warning' ? 'alert-warning' : 'alert-success');
                box.className = `alert ${cls}`;
                box.innerHTML = `
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px;">
                        ${type === 'error'
                            ? '<circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line>'
                            : '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline>'}
                    </svg>
                    <div style="flex:1;">${message}</div>
                `;
                box.style.display = 'flex';
            };

            const flash = window.UkmApi.consumeFlash();
            if (flash && flash.message) {
                window.showFlash(flash.type || 'success', flash.message);
            }

            // Tombol Keluar di dalam Popover Profil User
            const btnLogout = document.getElementById('btnLogout');
            if (btnLogout) {
                btnLogout.addEventListener('click', function () {
                    window.UkmApi.clearSession();
                    window.smoothNavigate("{{ url('/login') }}");
                });
            }

            // Transisi halus saat berpindah halaman atau membuka form
            window.smoothNavigate = function (url) {
                const mainEl = document.getElementById('appMain');
                if (!mainEl || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    window.location.href = url;
                    return;
                }
                mainEl.classList.add('page-leaving');
                setTimeout(() => {
                    window.location.href = url;
                }, 150);
            };

            document.addEventListener('click', function (e) {
                const link = e.target.closest('a[href]');
                if (!link) return;
                if (e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || link.target === '_blank') return;
                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
                try {
                    const targetUrl = new URL(href, window.location.origin);
                    if (targetUrl.origin !== window.location.origin) return;
                    if (targetUrl.href === window.location.href) return;
                    e.preventDefault();
                    window.smoothNavigate(targetUrl.href);
                } catch (err) {
                    // fallback normal navigation
                }
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
