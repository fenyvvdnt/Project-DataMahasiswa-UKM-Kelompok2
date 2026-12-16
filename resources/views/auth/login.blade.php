<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk Mahasiswa — Portal UKM Kampus</title>
    @include('partials.styles')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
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
                            Pembinaan bakat olahraga mahasiswa, latihan rutin, dan kompetisi antar perguruan tinggi.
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

        <!-- Sisi Kanan: Form Login Non-Kaku & Google reCAPTCHA -->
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
                                placeholder="Contoh: 11523026"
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
                                @if (!empty($prodiList) && count($prodiList) > 0)
                                    @foreach ($prodiList as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama_prodi }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="login-field-group" id="kelasFieldGroup" style="display:none;">
                        <label for="kelas" class="login-label">Kelas</label>
                        <div class="input-soft-wrap">
                            <span class="input-soft-icon" aria-hidden="true">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                                </svg>
                            </span>
                            <input
                                type="text"
                                id="kelas"
                                name="kelas"
                                class="input-soft"
                                placeholder="Terisi otomatis"
                                readonly
                            >
                        </div>
                    </div>

                    <div class="login-field-group">
                        <label class="login-label">Verifikasi Keamanan (reCAPTCHA)</label>
                        <div style="background:#f1f5f9;border-radius:13px;padding:10px 12px;display:flex;justify-content:center;overflow-x:auto;">
                            <div class="g-recaptcha" data-sitekey="{{ $recaptchaSiteKey }}"></div>
                        </div>
                        @if (empty($recaptchaSiteKey))
                            <div class="form-hint" style="margin-top:6px;color:#b91c1c;">
                                <code>RECAPTCHA_SITE_KEY</code> belum diatur di file <code>.env</code>.
                            </div>
                        @endif
                    </div>

                    <button type="submit" id="btnSubmitLogin" class="btn-login-submit">
                        <span id="btnLoginLabel">Masuk ke Portal</span>
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                </form>

                <div class="login-demo-row">
                    <span>Data uji mahasiswa:</span>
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

            // Form Login, Autofill Lookup & Google reCAPTCHA
            const npmInput = document.getElementById('npm');
            const namaInput = document.getElementById('nama');
            const prodiSelect = document.getElementById('prodi_id');
            const kelasGroup = document.getElementById('kelasFieldGroup');
            const kelasInput = document.getElementById('kelas');
            const loginForm = document.getElementById('loginForm');
            const errorBox = document.getElementById('loginErrorBox');
            const errorText = document.getElementById('loginErrorText');
            const demoAccountList = document.getElementById('demoAccountList');
            const btnSubmit = document.getElementById('btnSubmitLogin');
            const btnLoginLabel = document.getElementById('btnLoginLabel');

            let npmTimer = null;
            let namaTimer = null;
            let isAutofilling = false;

            function selectProdiByStudent(student) {
                const matchedOpt = Array.from(prodiSelect.options).find(
                    (opt) => (student.nama_prodi && opt.textContent.trim().toLowerCase() === student.nama_prodi.toLowerCase())
                        || opt.value === String(student.prodi_id)
                );
                if (matchedOpt) {
                    prodiSelect.value = matchedOpt.value;
                }
            }

            // 1) Jika memasukkan NPM -> Nama dan Prodi muncul otomatis
            async function handleNpmLookup() {
                if (isAutofilling) return;
                const val = npmInput.value.trim();
                if (val.length < 4) return;
                try {
                    const student = await window.UkmApi.lookupMahasiswa({ npm: val });
                    if (!student) return;
                    isAutofilling = true;
                    namaInput.value = student.nama;
                    selectProdiByStudent(student);
                    kelasInput.value = '';
                    kelasGroup.style.display = 'none';
                    isAutofilling = false;
                } catch (e) {
                    isAutofilling = false;
                }
            }

            // 2) Jika memasukkan Nama -> NPM dan Kelas muncul otomatis
            async function handleNamaLookup() {
                if (isAutofilling) return;
                const val = namaInput.value.trim();
                if (val.length < 3) return;
                try {
                    const student = await window.UkmApi.lookupMahasiswa({ nama: val });
                    if (!student) return;
                    isAutofilling = true;
                    npmInput.value = student.npm;
                    kelasInput.value = student.kelas || '-';
                    kelasGroup.style.display = 'block';
                    isAutofilling = false;
                } catch (e) {
                    isAutofilling = false;
                }
            }

            npmInput.addEventListener('input', () => {
                clearTimeout(npmTimer);
                npmTimer = setTimeout(handleNpmLookup, 260);
            });
            npmInput.addEventListener('blur', handleNpmLookup);

            namaInput.addEventListener('input', () => {
                clearTimeout(namaTimer);
                namaTimer = setTimeout(handleNamaLookup, 260);
            });
            namaInput.addEventListener('blur', handleNamaLookup);

            // 3) Jika memilih Prodi -> Nama dan NPM tidak otomatis dimunculkan
            prodiSelect.addEventListener('change', () => {
                // Tidak melakukan lookup mahasiswa berdasarkan prodi
            });

            // Sinkronkan prodi dari API jika dropdown belum terisi
            async function ensureProdiOptions() {
                if (prodiSelect.options.length > 1) return;
                try {
                    const list = await window.UkmApi.getProdiList();
                    list.forEach((p) => {
                        const opt = document.createElement('option');
                        opt.value = String(p.id);
                        opt.textContent = p.nama_prodi;
                        prodiSelect.appendChild(opt);
                    });
                } catch (e) {
                    // ignore
                }
            }
            ensureProdiOptions();

            // Tautan cepat isi NPM mahasiswa dari database agar autofill langsung terlihat
            const demoAccounts = @json($demoMahasiswa ?? []);
            const demoRow = demoAccountList.closest('.login-demo-row');
            if (demoAccounts.length === 0 && demoRow) {
                demoRow.style.display = 'none';
            }
            demoAccounts.forEach((acc) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'login-demo-link';
                btn.textContent = acc.nama.split(' ')[0];
                btn.title = `${acc.nama} (${acc.npm} - ${acc.nama_prodi})`;
                btn.addEventListener('click', () => {
                    npmInput.value = acc.npm;
                    handleNpmLookup();
                });
                demoAccountList.appendChild(btn);
            });

            function showLoginError(message) {
                errorText.textContent = message;
                errorBox.style.display = 'flex';
            }

            function hideLoginError() {
                errorBox.style.display = 'none';
            }

            function resetRecaptcha() {
                if (window.grecaptcha && typeof window.grecaptcha.reset === 'function') {
                    window.grecaptcha.reset();
                }
            }

            loginForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                hideLoginError();

                const npm = document.getElementById('npm').value.trim();
                const nama = document.getElementById('nama').value.trim();
                const prodi_id = prodiSelect.value;
                const selectedOption = prodiSelect.options[prodiSelect.selectedIndex];
                const prodi = selectedOption ? selectedOption.textContent.trim() : '';

                let captcha_token = '';
                if (window.grecaptcha && typeof window.grecaptcha.getResponse === 'function') {
                    captcha_token = window.grecaptcha.getResponse();
                }

                if (!captcha_token) {
                    showLoginError('Silakan selesaikan verifikasi reCAPTCHA terlebih dahulu.');
                    return;
                }

                if (!npm || !nama || !prodi_id) {
                    showLoginError('Data tidak cocok');
                    resetRecaptcha();
                    return;
                }

                btnSubmit.disabled = true;
                btnLoginLabel.textContent = 'Memverifikasi...';

                try {
                    await window.UkmApi.login({
                        npm,
                        nama,
                        prodi_id: Number(prodi_id),
                        prodi,
                        captcha_token
                    });
                    window.location.href = "{{ url('/ukm') }}";
                } catch (err) {
                    showLoginError(err.message || 'Data tidak cocok');
                    resetRecaptcha();
                } finally {
                    btnSubmit.disabled = false;
                    btnLoginLabel.textContent = 'Masuk ke Portal';
                }
            });
        })();
    </script>
</body>
</html>
