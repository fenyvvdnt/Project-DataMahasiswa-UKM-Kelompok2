<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Mahasiswa — Portal UKM Kampus</title>
    @include('partials.styles')
</head>
<body>
    <main class="login-split">
        <!-- Sisi Kiri: Foto Kampus & Animasi Showcase UKM -->
        <section class="login-visual" aria-label="Suasana Kampus dan Sorotan UKM">
            <img
                src="{{ asset('images/kampus.jpg') }}"
                alt="Gedung Utama Kampus"
                class="login-visual-img"
            >
            <div class="login-visual-overlay">
                <div class="login-visual-top">
                    <div class="login-visual-brand" style="margin-bottom:0;">
                        <div class="brand-emblem" style="width:40px;height:40px;background:rgba(255,255,255,0.16);border-color:rgba(255,255,255,0.3);">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                            </svg>
                        </div>
                        <span style="font-size:0.95rem;font-weight:700;letter-spacing:-0.01em;">Portal Kemahasiswaan</span>
                    </div>
                    <div class="login-status-pill">
                        <span class="beacon-dot" aria-hidden="true"></span>
                        <span>Periode 2026/2027 Aktif</span>
                    </div>
                </div>

                <!-- Animasi Floating Chips & Sorotan UKM -->
                <div class="ukm-float-stage">
                    <div class="ukm-float-row" id="ukmFloatChips">
                        <span class="ukm-float-chip is-highlighted" data-spot="0">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"></circle>
                                <path d="M12 3a9 9 0 0 0 0 18M3 12h18"></path>
                            </svg>
                            <span>Olahraga</span>
                        </span>
                        <span class="ukm-float-chip" data-spot="1">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 18V5l12-2v13"></path>
                                <circle cx="6" cy="18" r="3"></circle>
                                <circle cx="18" cy="16" r="3"></circle>
                            </svg>
                            <span>Seni</span>
                        </span>
                        <span class="ukm-float-chip" data-spot="2">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                            </svg>
                            <span>Keilmuan</span>
                        </span>
                        <span class="ukm-float-chip" data-spot="3">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M3 20h18L14 6l-4 7-3-4-4 11z"></path>
                            </svg>
                            <span>Alam</span>
                        </span>
                        <span class="ukm-float-chip" data-spot="4">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2l7 4v6c0 5-3.5 9-7 10-3.5-1-7-5-7-10V6l7-4z"></path>
                            </svg>
                            <span>Lembaga BEM</span>
                        </span>
                    </div>

                    <div class="ukm-spotlight-card" id="ukmSpotlightCard" aria-live="polite">
                        <div style="font-size:0.72rem;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#fcd34d;margin-bottom:4px;" id="spotCategory">
                            Kategori Olahraga • UKM
                        </div>
                        <div style="font-size:1.05rem;font-weight:700;color:#ffffff;margin-bottom:3px;" id="spotTitle">
                            Badminton &amp; Futsal
                        </div>
                        <div style="font-size:0.83rem;color:rgba(226,232,240,0.92);line-height:1.45;" id="spotDesc">
                            Pembinaan bakat olahraga mahasiswa dan kompetisi antar perguruan tinggi.
                        </div>
                    </div>
                </div>

                <div>
                    <h1 class="login-visual-title">Sistem Pendaftaran UKM</h1>
                    <p class="login-visual-sub">
                        Temukan komunitas minat bakat, daftar secara daring, dan kelola surat keterangan anggota aktif Anda.
                    </p>
                </div>
            </div>
        </section>

        <!-- Sisi Kanan: Form Login Non-Kaku & Tipografi Modern -->
        <section class="login-panel">
            <div class="login-box">
                <span class="login-eyebrow">Portal Mahasiswa</span>
                <h2 class="login-heading">Selamat Datang</h2>
                <p class="login-subheading">Silakan masuk menggunakan data akademik Anda.</p>

                <!-- Pesan error tampil di atas form -->
                <div id="loginErrorBox" class="alert alert-error" role="alert" style="display:none;border-radius:12px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;margin-top:2px;">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="12" y1="8" x2="12" y2="12"></line>
                        <line x1="12" y1="16" x2="12.01" y2="16"></line>
                    </svg>
                    <span id="loginErrorText">Data tidak cocok</span>
                </div>

                <form id="loginForm" novalidate>
                    <div class="login-field-group">
                        <label for="npm" class="login-label">NPM</label>
                        <div class="input-soft-wrap">
                            <span class="input-soft-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="16" rx="3"></rect>
                                    <line x1="7" y1="9" x2="17" y2="9"></line>
                                    <line x1="7" y1="13" x2="13" y2="13"></line>
                                </svg>
                            </span>
                            <input
                                type="text"
                                id="npm"
                                name="npm"
                                class="input-soft"
                                placeholder="Contoh: 2410110042"
                                autocomplete="username"
                                required
                            >
                        </div>
                    </div>

                    <div class="login-field-group">
                        <label for="nama" class="login-label">Nama Lengkap</label>
                        <div class="input-soft-wrap">
                            <span class="input-soft-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </span>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                class="input-soft"
                                placeholder="Nama sesuai kartu mahasiswa"
                                autocomplete="name"
                                required
                            >
                        </div>
                    </div>

                    <div class="login-field-group">
                        <label for="prodi_id" class="login-label">Program Studi</label>
                        <div class="input-soft-wrap">
                            <span class="input-soft-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                                </svg>
                            </span>
                            <select id="prodi_id" name="prodi_id" class="input-soft" required>
                                <option value="">Pilih program studi</option>
                            </select>
                        </div>
                    </div>

                    <div class="login-field-group">
                        <label for="captcha_input" class="login-label">Kode Keamanan</label>
                        <div class="captcha-surface">
                            <canvas id="captchaCanvas" class="captcha-canvas" width="158" height="42" aria-label="Gambar kode CAPTCHA"></canvas>
                            <button type="button" id="btnRefreshCaptcha" class="btn-captcha-refresh" title="Muat ulang CAPTCHA" aria-label="Muat ulang CAPTCHA">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="23 4 23 10 17 10"></polyline>
                                    <polyline points="1 20 1 14 7 14"></polyline>
                                    <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
                                </svg>
                                <span>Muat Ulang</span>
                            </button>
                        </div>
                        <div class="input-soft-wrap">
                            <span class="input-soft-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="3"></rect>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                                </svg>
                            </span>
                            <input
                                type="text"
                                id="captcha_input"
                                name="captcha_input"
                                class="input-soft"
                                placeholder="Ketik 6 karakter pada gambar"
                                autocomplete="off"
                                maxlength="6"
                                required
                            >
                        </div>
                    </div>

                    <button type="submit" id="btnSubmitLogin" class="btn-login-submit">
                        <span>Masuk ke Portal</span>
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                </form>

                <div class="login-demo-row">
                    <span>Akun demo:</span>
                    <div id="demoAccountList" class="login-demo-links"></div>
                </div>
            </div>
        </section>
    </main>

    @include('partials.mock-api')
    <script>
        (function () {
            if (window.UkmApi.getSession()) {
                window.location.replace("{{ url('/ukm') }}");
                return;
            }

            // Animasi Spotlight UKM di Panel Kampus
            const SPOTLIGHTS = [
                {
                    category: 'Kategori Olahraga • UKM',
                    title: 'Badminton & Futsal',
                    desc: 'Pembinaan bakat olahraga mahasiswa, latihan rutin, dan kompetisi antar perguruan tinggi.'
                },
                {
                    category: 'Kategori Seni • UKM',
                    title: 'Paduan Suara, Musik & Seni Tari',
                    desc: 'Ekspresi kreativitas seni suara, musik modern, serta pelestarian tari Nusantara di panggung kampus.'
                },
                {
                    category: 'Kategori Keilmuan • UKM',
                    title: 'Tax Center & BKMI',
                    desc: 'Pengembangan kompetensi akademik, relawan pajak, dan kajian kepemimpinan mahasiswa.'
                },
                {
                    category: 'Kategori Alam • UKM',
                    title: 'Bimapala',
                    desc: 'Bina Mahasiswa Pecinta Alam untuk kegiatan konservasi, ekspedisi, dan aksi tanggap bencana.'
                },
                {
                    category: 'Kategori Lembaga • Eksekutif',
                    title: 'Badan Eksekutif Mahasiswa (BEM)',
                    desc: 'Wadah aspirasi, advokasi kebijakan mahasiswa, dan penggerak program pengabdian kampus.'
                }
            ];

            const spotCard = document.getElementById('ukmSpotlightCard');
            const spotCategory = document.getElementById('spotCategory');
            const spotTitle = document.getElementById('spotTitle');
            const spotDesc = document.getElementById('spotDesc');
            const floatChips = document.querySelectorAll('#ukmFloatChips .ukm-float-chip');
            let spotIndex = 0;

            function setSpotlight(idx) {
                spotIndex = idx % SPOTLIGHTS.length;
                const item = SPOTLIGHTS[spotIndex];
                floatChips.forEach((chip, i) => {
                    chip.classList.toggle('is-highlighted', i === spotIndex);
                });
                spotCard.classList.add('switching');
                setTimeout(() => {
                    spotCategory.textContent = item.category;
                    spotTitle.textContent = item.title;
                    spotDesc.textContent = item.desc;
                    spotCard.classList.remove('switching');
                }, 220);
            }

            floatChips.forEach((chip, idx) => {
                chip.style.cursor = 'pointer';
                chip.addEventListener('click', () => setSpotlight(idx));
            });

            setInterval(() => {
                setSpotlight(spotIndex + 1);
            }, 3800);

            // Form Login & CAPTCHA
            const prodiSelect = document.getElementById('prodi_id');
            const captchaCanvas = document.getElementById('captchaCanvas');
            const captchaInput = document.getElementById('captcha_input');
            const btnRefreshCaptcha = document.getElementById('btnRefreshCaptcha');
            const loginForm = document.getElementById('loginForm');
            const errorBox = document.getElementById('loginErrorBox');
            const errorText = document.getElementById('loginErrorText');
            const demoAccountList = document.getElementById('demoAccountList');

            let currentCaptcha = '';

            const prodiList = window.UkmApi.getProdiList();
            prodiList.forEach((p) => {
                const opt = document.createElement('option');
                opt.value = String(p.id);
                opt.textContent = p.nama_prodi;
                prodiSelect.appendChild(opt);
            });

            const demoAccounts = window.UkmApi.getDemoAccounts();
            demoAccounts.forEach((acc) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'login-demo-link';
                btn.textContent = acc.nama.split(' ')[0];
                btn.title = `${acc.nama} (${acc.npm} - ${acc.nama_prodi})`;
                btn.addEventListener('click', () => {
                    document.getElementById('npm').value = acc.npm;
                    document.getElementById('nama').value = acc.nama;
                    prodiSelect.value = String(acc.prodi_id);
                    captchaInput.focus();
                });
                demoAccountList.appendChild(btn);
            });

            function generateCaptchaCode() {
                const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
                let code = '';
                for (let i = 0; i < 6; i++) {
                    code += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                return code;
            }

            function drawCaptcha() {
                currentCaptcha = generateCaptchaCode();
                const ctx = captchaCanvas.getContext('2d');
                const w = captchaCanvas.width;
                const h = captchaCanvas.height;

                ctx.clearRect(0, 0, w, h);
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, w, h);

                for (let i = 0; i < 5; i++) {
                    ctx.strokeStyle = `rgba(15, 41, 66, ${0.12 + Math.random() * 0.14})`;
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    ctx.moveTo(Math.random() * w, Math.random() * h);
                    ctx.lineTo(Math.random() * w, Math.random() * h);
                    ctx.stroke();
                }

                for (let i = 0; i < 18; i++) {
                    ctx.fillStyle = 'rgba(37, 99, 235, 0.2)';
                    ctx.fillRect(Math.random() * w, Math.random() * h, 2, 2);
                }

                ctx.textBaseline = 'middle';
                const startX = 16;
                const stepX = 22;
                for (let i = 0; i < currentCaptcha.length; i++) {
                    ctx.save();
                    const x = startX + i * stepX;
                    const y = h / 2 + (Math.random() * 6 - 3);
                    const angle = (Math.random() - 0.5) * 0.26;
                    ctx.translate(x, y);
                    ctx.rotate(angle);
                    ctx.font = '700 19px "Plus Jakarta Sans", Consolas, monospace';
                    ctx.fillStyle = i % 2 === 0 ? '#0f2942' : '#1d4ed8';
                    ctx.fillText(currentCaptcha[i], 0, 0);
                    ctx.restore();
                }
            }

            function showLoginError(message) {
                errorText.textContent = message;
                errorBox.style.display = 'flex';
            }

            function hideLoginError() {
                errorBox.style.display = 'none';
            }

            btnRefreshCaptcha.addEventListener('click', () => {
                drawCaptcha();
                captchaInput.value = '';
                captchaInput.focus();
            });

            loginForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                hideLoginError();

                const npm = document.getElementById('npm').value.trim();
                const nama = document.getElementById('nama').value.trim();
                const prodi_id = prodiSelect.value;
                const captcha_input = captchaInput.value.trim();

                if (!npm || !nama || !prodi_id) {
                    showLoginError('Data tidak cocok');
                    drawCaptcha();
                    captchaInput.value = '';
                    return;
                }

                try {
                    await window.UkmApi.login({
                        npm,
                        nama,
                        prodi_id,
                        captcha_input,
                        captcha_expected: currentCaptcha
                    });
                    window.location.href = "{{ url('/ukm') }}";
                } catch (err) {
                    showLoginError(err.message || 'Data tidak cocok');
                    drawCaptcha();
                    captchaInput.value = '';
                }
            });

            drawCaptcha();
        })();
    </script>
</body>
</html>
