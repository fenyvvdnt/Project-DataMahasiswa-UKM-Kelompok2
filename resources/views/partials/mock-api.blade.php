<script>
(function () {
    const STORAGE_KEY = 'sim_ukm_mock_db_v3';
    const SESSION_KEY = 'sim_ukm_session_v2';
    const FLASH_KEY = 'sim_ukm_flash_v1';
    const PERIODE_AKTIF = '2026/2027';

<<<<<<< HEAD
    // Terhubung langsung ke Backend API Laravel (/api/*)
    window.APP_CONFIG = {
        useMockApi: false,
        apiBaseUrl: "{{ url('/api') }}",
=======
    // Mode API Backend Laravel aktif
    window.APP_CONFIG = {
        useMockApi: false,
        apiBaseUrl: '/api',
>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d
        periodeAktif: PERIODE_AKTIF,
        maxUkm: 3,
        maxLembaga: 1
    };

    const INITIAL_PRODI = [
        { id: 1, nama_prodi: 'Sistem Informasi' },
        { id: 2, nama_prodi: 'Teknik Informatika' },
        { id: 3, nama_prodi: 'Akuntansi' },
        { id: 4, nama_prodi: 'Manajemen' }
    ];

    const INITIAL_MAHASISWA = [
        { npm: '11523026', nama: 'Tesa Sulistia', prodi_id: 2, nama_prodi: 'Teknik Informatika', kelas: 'TI-A', email: 'tesul@example.ac.id' },
        { npm: '11523029', nama: 'Feny Widianti', prodi_id: 1, nama_prodi: 'Sistem Informasi', kelas: 'SI-A', email: 'fenywidianti@example.ac.id' },
        { npm: '11523050', nama: 'Azra Deliana Pratiwi', prodi_id: 1, nama_prodi: 'Sistem Informasi', kelas: 'SI-A', email: 'azradp@example.ac.id' }
    ];

    const INITIAL_UKM = [
        {
            id: 1,
            nama_ukm: 'Badminton',
            kategori: 'Olahraga',
            jenis: 'UKM',
            deskripsi: 'Unit kegiatan mahasiswa bidang bulutangkis dan turnamen internal/eksternal.',
            pembina: 'Rajib Ghaniy, S.Kom, M.Kom (Kepala Prodi Teknologi Informasi)',
            kuota: 30,
            status_aktif: true
        },
        {
            id: 2,
            nama_ukm: 'Futsal',
            kategori: 'Olahraga',
            jenis: 'UKM',
            deskripsi: 'Unit kegiatan mahasiswa cabang olahraga futsal putra dan putri.',
            pembina: 'Derman Janer Lubis, S.Kom, M.Kom (Dosen Tetap Sistem Informasi)',
            kuota: 25,
            status_aktif: true
        },
        {
            id: 3,
            nama_ukm: 'Paduan Suara',
            kategori: 'Seni',
            jenis: 'UKM',
            deskripsi: 'Wadah pengembangan vokal grup dan paduan suara kampus.',
            pembina: 'Lis Utari, SE., M.Kom (Dosen Tetap Teknik Informatika)',
            kuota: 35,
            status_aktif: true
        },
        {
            id: 4,
            nama_ukm: 'Musik',
            kategori: 'Seni',
            jenis: 'UKM',
            deskripsi: 'Unit kegiatan mahasiswa untuk latihan band, akustik, dan produksi musik.',
            pembina: 'Julio Warmansyah, S.Kom, MSSI (Dosen Tetap Sistem Informasi)',
            kuota: 30,
            status_aktif: true
        },
        {
            id: 5,
            nama_ukm: 'Seni Tari',
            kategori: 'Seni',
            jenis: 'UKM',
            deskripsi: 'Pelestarian tari tradisional dan eksplorasi tari kreasi modern.',
            pembina: 'Irmayansyah, S.Kom, M.Kom (Dosen Tetap Sistem Informasi)',
            kuota: 25,
            status_aktif: true
        },
        {
            id: 6,
            nama_ukm: 'Tax Center',
            kategori: 'Keilmuan',
            jenis: 'UKM',
            deskripsi: 'Pusat studi perpajakan, pelatihan brevet, dan edukasi wajib pajak.',
            pembina: 'Dadang Junaedi, S.E, M.M (Dosen Tetap Manajemen)',
            kuota: 40,
            status_aktif: true
        },
        {
            id: 7,
            nama_ukm: 'BKMI',
            kategori: 'Keilmuan',
            jenis: 'UKM',
            deskripsi: 'Badan Kerohanian Mahasiswa Islam dan kajian keilmuan kampus.',
            pembina: 'R. Joko Sarjonoko, S.Kom, MSSI (Dosen Tetap Sistem Informasi)',
            kuota: 50,
            status_aktif: true
        },
        {
            id: 8,
            nama_ukm: 'Bimapala',
            kategori: 'Alam',
            jenis: 'UKM',
            deskripsi: 'Unit kegiatan pecinta alam, pendakian gunung, dan konservasi lingkungan.',
            pembina: 'Rajib Ghaniy, S.Kom, M.Kom (Kepala Prodi Teknologi Informasi)',
            kuota: 20,
            status_aktif: true
        },
        {
            id: 9,
            nama_ukm: 'BEM',
            kategori: 'Lembaga',
            jenis: 'Lembaga',
            deskripsi: 'Badan Eksekutif Mahasiswa sebagai lembaga eksekutif kemahasiswaan.',
            pembina: 'Leny Tritanto Ningrum, S.Kom, M.Kom (Dekan Fakultas Komputer)',
            kuota: 45,
            status_aktif: true
        }
    ];

<<<<<<< HEAD
=======
    function buildInitialPendaftaran() {
        const rows = [
            {
                id: 1,
                npm: '2410110042',
                ukm_id: 1,
                periode: PERIODE_AKTIF,
                alasan: 'Ingin mengembangkan kemampuan bermain bulu tangkis secara rutin serta memperluas relasi antar mahasiswa lintas prodi.',
                jabatan: 'Anggota',
                status: 'diterima',
                tanggal_daftar: '2026-09-02 09:15:00',
                tanggal_diputuskan: '2026-09-05 14:20:00',
                nomor_surat: null
            },
            {
                id: 2,
                npm: '2410110042',
                ukm_id: 6,
                periode: PERIODE_AKTIF,
                alasan: 'Tertarik mendalami literasi perpajakan dan berkontribusi sebagai relawan pajak kampus pada periode mendatang.',
                jabatan: 'Anggota',
                status: 'menunggu',
                tanggal_daftar: '2026-09-10 11:30:00',
                tanggal_diputuskan: null,
                nomor_surat: null
            },
            {
                id: 3,
                npm: '2410110088',
                ukm_id: 3,
                periode: PERIODE_AKTIF,
                alasan: 'Memiliki pengalaman paduan suara sejak SMA dan ingin berpartisipasi pada tim paduan suara wisuda kampus.',
                jabatan: 'Anggota',
                status: 'diterima',
                tanggal_daftar: '2026-09-03 10:05:00',
                tanggal_diputuskan: '2026-09-06 16:00:00',
                nomor_surat: null
            }
        ];

        let nextId = 100;
        for (let i = 1; i <= 15; i++) {
            rows.push({
                id: nextId++,
                npm: '241099' + String(i).padStart(4, '0'),
                ukm_id: 2,
                periode: PERIODE_AKTIF,
                alasan: 'Mengikuti seleksi anggota tim futsal kampus.',
                jabatan: 'Anggota',
                status: 'diterima',
                tanggal_daftar: '2026-09-01 08:00:00',
                tanggal_diputuskan: '2026-09-04 12:00:00',
                nomor_surat: null
            });
        }

        const sampleCounts = { 1: 11, 3: 17, 4: 10, 5: 8, 6: 6, 7: 14, 8: 7, 9: 12 };
        Object.entries(sampleCounts).forEach(([ukmIdStr, count]) => {
            const ukmId = Number(ukmIdStr);
            for (let i = 1; i <= count; i++) {
                rows.push({
                    id: nextId++,
                    npm: '241088' + String(ukmId) + String(i).padStart(3, '0'),
                    ukm_id: ukmId,
                    periode: PERIODE_AKTIF,
                    alasan: 'Pendaftaran anggota periode aktif.',
                    jabatan: 'Anggota',
                    status: 'diterima',
                    tanggal_daftar: '2026-09-01 09:00:00',
                    tanggal_diputuskan: '2026-09-03 15:00:00',
                    nomor_surat: null
                });
            }
        });

        return rows;
    }

>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d
    function loadDb() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (parsed && Array.isArray(parsed.ukm) && Array.isArray(parsed.pendaftaran_ukm)) {
                    return parsed;
                }
            }
        } catch (e) {
            // fallback
        }
        const seeded = {
            prodi: INITIAL_PRODI,
            mahasiswa: INITIAL_MAHASISWA,
            ukm: INITIAL_UKM,
            pendaftaran_ukm: []
        };
        saveDb(seeded);
        return seeded;
    }

    function saveDb(db) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(db));
    }

    function normalizeText(str) {
        return String(str || '').trim().replace(/\s+/g, ' ').toLowerCase();
    }

    function formatDateTimeNow() {
        const now = new Date();
        const pad = (n) => String(n).padStart(2, '0');
        return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())} ${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
    }

    function computeSisaKuota(db, ukm) {
        const diterimaCount = db.pendaftaran_ukm.filter(
            (p) => p.ukm_id === ukm.id && p.periode === PERIODE_AKTIF && p.status === 'diterima'
        ).length;
        return {
            terisi: diterimaCount,
            sisa_kuota: Math.max(0, ukm.kuota - diterimaCount)
        };
    }

    function getStudentQuotaUsage(db, npm) {
        const myActive = db.pendaftaran_ukm.filter(
            (p) => p.npm === npm && p.periode === PERIODE_AKTIF && (p.status === 'menunggu' || p.status === 'diterima')
        );
        let ukmCount = 0;
        let lembagaCount = 0;
        myActive.forEach((p) => {
            const ukm = db.ukm.find((u) => u.id === p.ukm_id);
            if (!ukm) return;
            if (ukm.jenis === 'Lembaga') lembagaCount++;
            else ukmCount++;
        });
        return {
            ukmCount,
            maxUkm: window.APP_CONFIG.maxUkm,
            lembagaCount,
            maxLembaga: window.APP_CONFIG.maxLembaga
        };
    }

    function getSessionRaw() {
        try {
            const raw = localStorage.getItem(SESSION_KEY);
            return raw ? JSON.parse(raw) : null;
        } catch (e) {
            return null;
        }
    }

<<<<<<< HEAD
    function getSession() {
        const raw = getSessionRaw();
        if (!raw) return null;
        return raw.mahasiswa || raw;
    }

    function getAuthToken() {
        const raw = getSessionRaw();
        return raw && raw.token ? raw.token : null;
    }

    function setSession(mahasiswa, token = null) {
        localStorage.setItem(SESSION_KEY, JSON.stringify({
            token,
            mahasiswa
        }));
=======
    function setSession(student) {
        if (!student) return;
        const normalized = {
            ...student,
            nama_prodi: student.nama_prodi || student.prodi || '-'
        };
        localStorage.setItem(SESSION_KEY, JSON.stringify(normalized));
>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d
    }

    function clearSession() {
        localStorage.removeItem(SESSION_KEY);
    }

    function setFlash(type, message) {
        sessionStorage.setItem(FLASH_KEY, JSON.stringify({ type, message }));
    }

    function consumeFlash() {
        try {
            const raw = sessionStorage.getItem(FLASH_KEY);
            if (!raw) return null;
            sessionStorage.removeItem(FLASH_KEY);
            return JSON.parse(raw);
        } catch (e) {
            return null;
        }
    }

    function formatTanggalId(dateStr) {
        if (!dateStr) return '-';
        const d = new Date(String(dateStr).replace(' ', 'T'));
        if (isNaN(d.getTime())) return dateStr;
        return d.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
    }

    function getRomanMonth(date) {
        const romans = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        return romans[date.getMonth()] || 'XII';
    }

    async function apiFetch(path, options = {}) {
        const token = getAuthToken();
        const headers = {
            'Accept': 'application/json',
            ...(options.body ? { 'Content-Type': 'application/json' } : {}),
            ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
            ...(options.headers || {})
        };

        const res = await fetch(`${window.APP_CONFIG.apiBaseUrl}${path}`, {
            ...options,
            headers
        });

        let json = {};
        try {
            json = await res.json();
        } catch (e) {
            json = {};
        }

        if (res.status === 401 && path !== '/login') {
            clearSession();
            window.location.replace("{{ url('/login') }}");
            throw new Error(json.message || 'Sesi berakhir. Silakan login kembali.');
        }

        if (!res.ok) {
            let msg = json.message || 'Terjadi kesalahan pada server.';
            if (json.errors && typeof json.errors === 'object') {
                const firstErr = Object.values(json.errors).flat()[0];
                if (firstErr) msg = firstErr;
            }
            throw new Error(msg);
        }

        return json;
    }

    window.UkmApi = {
        PERIODE_AKTIF,

        resetDemoData() {
            localStorage.removeItem(STORAGE_KEY);
            loadDb();
        },

        async getProdiList() {
            if (!window.APP_CONFIG.useMockApi) {
                const json = await apiFetch('/prodi');
                return json.data || [];
            }
            return loadDb().prodi;
        },

        // GET /api/mahasiswa/lookup?npm=... atau ?nama=...
        async lookupMahasiswa({ npm = '', nama = '' } = {}) {
            if (!window.APP_CONFIG.useMockApi) {
                const params = new URLSearchParams();
                if (npm) params.set('npm', npm);
                if (nama) params.set('nama', nama);
                const res = await fetch(`${window.APP_CONFIG.apiBaseUrl}/mahasiswa/lookup?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) return null;
                const json = await res.json();
                return json.data || null;
            }

            const db = loadDb();
            let found = null;
            if (npm) {
                found = db.mahasiswa.find((m) => m.npm === String(npm).trim());
            } else if (nama) {
                const target = normalizeText(nama);
                found = db.mahasiswa.find((m) => normalizeText(m.nama) === target);
            }
            if (!found) return null;
            const prodiRow = db.prodi.find((p) => p.id === found.prodi_id);
            return {
                ...found,
                nama_prodi: prodiRow ? prodiRow.nama_prodi : '-'
            };
        },

        getDemoAccounts() {
            return INITIAL_MAHASISWA;
        },

        getSession,
        clearSession,
        setFlash,
        consumeFlash,
        formatTanggalId,

        // POST /api/login
<<<<<<< HEAD
        async login({ npm, nama, prodi_id, prodi, captcha_token }) {
=======
        async login({ npm, nama, prodi_id, captcha_input, captcha_expected }) {
>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d
            if (!window.APP_CONFIG.useMockApi) {
                const json = await apiFetch('/login', {
                    method: 'POST',
                    body: JSON.stringify({
                        npm,
                        nama,
                        prodi_id,
                        prodi,
                        captcha_token
                    })
                });
                const payload = json.data || {};
                setSession(payload.mahasiswa || json.mahasiswa, payload.token || null);
                return json;
            }

            if (!captcha_token) {
                throw new Error('Silakan selesaikan verifikasi reCAPTCHA.');
            }

            const db = loadDb();
            const cleanNpm = String(npm || '').trim();
            const cleanNama = normalizeText(nama);
            const cleanProdiId = Number(prodi_id);

            const mhs = db.mahasiswa.find((m) => m.npm === cleanNpm);
            if (!mhs || normalizeText(mhs.nama) !== cleanNama || Number(mhs.prodi_id) !== cleanProdiId) {
                throw new Error('Data tidak cocok');
            }

            const prodiRow = db.prodi.find((p) => p.id === mhs.prodi_id);
            const sessionPayload = {
                npm: mhs.npm,
                nama: mhs.nama,
                prodi_id: mhs.prodi_id,
                nama_prodi: prodiRow ? prodiRow.nama_prodi : '-',
                kelas: mhs.kelas,
                email: mhs.email
            };
            setSession(sessionPayload, 'mock-token');
            return { message: 'Login berhasil', data: { mahasiswa: sessionPayload } };
        },

<<<<<<< HEAD
        // POST /api/logout
        async logout() {
            if (!window.APP_CONFIG.useMockApi) {
                try {
                    await apiFetch('/logout', { method: 'POST' });
                } catch (e) {
                    // ignore
                }
            }
            clearSession();
        },

=======
>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d
        // GET /api/ukm
        async getUkmList({ kategori = 'Semua', q = '' } = {}) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            if (!window.APP_CONFIG.useMockApi) {
                const params = new URLSearchParams();
                if (kategori && kategori !== 'Semua') params.set('kategori', kategori);
                if (q) params.set('q', q);
                const queryString = params.toString();
                return await apiFetch(`/ukm${queryString ? '?' + queryString : ''}`);
            }

            const db = loadDb();
            const search = normalizeText(q);
            const items = db.ukm
                .filter((u) => u.status_aktif)
                .filter((u) => kategori === 'Semua' || u.kategori === kategori)
                .filter((u) => !search || normalizeText(u.nama_ukm).includes(search))
                .map((u) => {
                    const { terisi, sisa_kuota } = computeSisaKuota(db, u);
                    const myReg = db.pendaftaran_ukm.find(
                        (p) => p.npm === session.npm && p.ukm_id === u.id && p.periode === PERIODE_AKTIF
                    );
                    return {
                        ...u,
                        terisi,
                        sisa_kuota,
                        status_pendaftaran: myReg ? myReg.status : 'belum_daftar',
                        pendaftaran_id: myReg ? myReg.id : null
                    };
                });

            return {
                periode: PERIODE_AKTIF,
                quota_usage: getStudentQuotaUsage(db, session.npm),
                data: items
            };
        },

        // GET /api/ukm/{id}
        async getUkmDetail(ukmId) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            if (!window.APP_CONFIG.useMockApi) {
                return await apiFetch(`/ukm/${ukmId}`);
            }

            const db = loadDb();
            const ukm = db.ukm.find((u) => u.id === Number(ukmId));
            if (!ukm) throw new Error('Data UKM tidak ditemukan');

            const { terisi, sisa_kuota } = computeSisaKuota(db, ukm);
            const myReg = db.pendaftaran_ukm.find(
                (p) => p.npm === session.npm && p.ukm_id === ukm.id && p.periode === PERIODE_AKTIF
            );

            return {
                periode: PERIODE_AKTIF,
                quota_usage: getStudentQuotaUsage(db, session.npm),
                data: {
                    ...ukm,
                    terisi,
                    sisa_kuota,
                    status_pendaftaran: myReg ? myReg.status : 'belum_daftar',
                    pendaftaran: myReg || null
                }
            };
        },

        // POST /api/pendaftaran
        async createPendaftaran({ ukm_id, alasan }) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            if (!window.APP_CONFIG.useMockApi) {
                return await apiFetch('/pendaftaran', {
                    method: 'POST',
<<<<<<< HEAD
                    body: JSON.stringify({ ukm_id, alasan })
=======
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ npm: session.npm, ukm_id, alasan })
>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d
                });
            }

            const db = loadDb();
            const ukm = db.ukm.find((u) => u.id === Number(ukm_id));
            if (!ukm || !ukm.status_aktif) {
                throw new Error('UKM tidak ditemukan atau sedang tidak aktif.');
            }

            const cleanAlasan = String(alasan || '').trim();
            if (!cleanAlasan) throw new Error('Alasan bergabung wajib diisi.');
            if (cleanAlasan.length > 500) throw new Error('Alasan bergabung maksimal 500 karakter.');

            const duplicate = db.pendaftaran_ukm.find(
                (p) => p.npm === session.npm && p.ukm_id === ukm.id && p.periode === PERIODE_AKTIF
            );
            if (duplicate) {
                throw new Error('Anda sudah memiliki riwayat pendaftaran pada UKM ini di periode ' + PERIODE_AKTIF + '.');
            }

            const { sisa_kuota } = computeSisaKuota(db, ukm);
            if (sisa_kuota <= 0) throw new Error('Kuota penerimaan UKM ini sudah penuh.');

            const usage = getStudentQuotaUsage(db, session.npm);
            if (ukm.jenis === 'Lembaga' && usage.lembagaCount >= usage.maxLembaga) {
                throw new Error('Anda sudah mencapai batas maksimal pendaftaran Lembaga (maksimal 1 pendaftaran aktif).');
            }
            if (ukm.jenis !== 'Lembaga' && usage.ukmCount >= usage.maxUkm) {
                throw new Error('Anda sudah mencapai batas maksimal pendaftaran UKM (maksimal 3 UKM aktif).');
            }

            const maxId = db.pendaftaran_ukm.reduce((acc, item) => Math.max(acc, item.id), 0);
            const newRow = {
                id: maxId + 1,
                npm: session.npm,
                ukm_id: ukm.id,
                periode: PERIODE_AKTIF,
                alasan: cleanAlasan,
                jabatan: 'Anggota',
                status: 'menunggu',
                tanggal_daftar: formatDateTimeNow(),
                tanggal_diputuskan: null,
                nomor_surat: null
            };

            db.pendaftaran_ukm.unshift(newRow);
            saveDb(db);

            return { message: 'Pendaftaran berhasil dikirim dan sedang menunggu verifikasi.', data: newRow };
        },

        // GET /api/pendaftaran/saya
        async getMyPendaftaran() {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            if (!window.APP_CONFIG.useMockApi) {
<<<<<<< HEAD
                return await apiFetch('/pendaftaran/saya');
=======
                const res = await fetch(
                    `${window.APP_CONFIG.apiBaseUrl}/pendaftaran/saya?npm=${encodeURIComponent(session.npm)}`,
                    { headers: { 'Accept': 'application/json' } }
                );
                if (!res.ok) throw new Error('Gagal memuat pendaftaran saya');
                return await res.json();
>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d
            }

            const db = loadDb();
            const list = db.pendaftaran_ukm
                .filter((p) => p.npm === session.npm)
                .map((p) => {
                    const ukm = db.ukm.find((u) => u.id === p.ukm_id) || {};
                    return {
                        ...p,
                        nama_ukm: ukm.nama_ukm || 'UKM',
                        kategori: ukm.kategori || '-',
                        jenis: ukm.jenis || 'UKM',
                        pembina: ukm.pembina || '-'
                    };
                });

            return {
                periode: PERIODE_AKTIF,
                quota_usage: getStudentQuotaUsage(db, session.npm),
                data: list
            };
        },

        // PATCH /api/pendaftaran/{id}/batal
        async cancelPendaftaran(pendaftaranId) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            if (!window.APP_CONFIG.useMockApi) {
<<<<<<< HEAD
                return await apiFetch(`/pendaftaran/${pendaftaranId}/batal`, {
                    method: 'PATCH'
                });
=======
                const res = await fetch(
                    `${window.APP_CONFIG.apiBaseUrl}/pendaftaran/${pendaftaranId}/batal?npm=${encodeURIComponent(session.npm)}`,
                    { method: 'PATCH', headers: { 'Accept': 'application/json' } }
                );
                const json = await res.json();
                if (!res.ok) throw new Error(json.message || 'Gagal membatalkan pendaftaran');
                return json;
>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d
            }

            const db = loadDb();
            const row = db.pendaftaran_ukm.find((p) => p.id === Number(pendaftaranId));
            if (!row || row.npm !== session.npm) throw new Error('Data pendaftaran tidak ditemukan.');
            if (row.status !== 'menunggu') throw new Error('Hanya pendaftaran berstatus menunggu yang dapat dibatalkan.');

            row.status = 'dibatalkan';
            row.tanggal_diputuskan = formatDateTimeNow();
            saveDb(db);

            return { message: 'Pendaftaran berhasil dibatalkan.', data: row };
        },

        // PATCH /api/pendaftaran/{id}/keputusan
        async decidePendaftaran(pendaftaranId, keputusan) {
            if (!window.APP_CONFIG.useMockApi) {
                return await apiFetch(`/pendaftaran/${pendaftaranId}/keputusan`, {
                    method: 'PATCH',
                    body: JSON.stringify({ status: keputusan })
                });
            }

            const db = loadDb();
            const row = db.pendaftaran_ukm.find((p) => p.id === Number(pendaftaranId));
            if (!row) throw new Error('Pendaftaran tidak ditemukan.');
            if (row.status !== 'menunggu') throw new Error('Keputusan hanya dapat diberikan pada pendaftaran berstatus menunggu.');
            if (keputusan === 'diterima') {
                const ukm = db.ukm.find((u) => u.id === row.ukm_id);
                const { sisa_kuota } = computeSisaKuota(db, ukm);
                if (sisa_kuota <= 0) throw new Error('Tidak dapat menerima: kuota UKM sudah penuh.');
            }
            row.status = keputusan;
            row.tanggal_diputuskan = formatDateTimeNow();
            saveDb(db);
            return { message: `Status pendaftaran diubah menjadi ${keputusan}.`, data: row };
        },

        // GET /api/pendaftaran/{id}/surat
        async getSuratData(pendaftaranId) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            if (!window.APP_CONFIG.useMockApi) {
                const json = await apiFetch(`/pendaftaran/${pendaftaranId}/surat`);
                return json.data;
            }

            const db = loadDb();
            const row = db.pendaftaran_ukm.find((p) => p.id === Number(pendaftaranId));
            if (!row || row.npm !== session.npm) throw new Error('Data pendaftaran tidak ditemukan.');
            if (row.status !== 'diterima') throw new Error('Surat Keterangan hanya tersedia untuk pendaftaran berstatus diterima.');

            if (!row.nomor_surat) {
                const now = new Date();
                const seq = String(row.id).padStart(3, '0');
                const romanMonth = getRomanMonth(now);
                row.nomor_surat = `${seq}/SK-UKM/KEMAHASISWAAN/${romanMonth}/${now.getFullYear()}`;
                saveDb(db);
            }

            const ukm = db.ukm.find((u) => u.id === row.ukm_id) || {};
            return {
                nomor_surat: row.nomor_surat,
                nama: session.nama,
                npm: session.npm,
                nama_prodi: session.nama_prodi,
                kelas: session.kelas,
                nama_ukm: ukm.nama_ukm,
                kategori: ukm.kategori,
                jenis: ukm.jenis,
                pembina: ukm.pembina,
                jabatan: row.jabatan,
                periode: row.periode,
                tanggal_diputuskan: row.tanggal_diputuskan
            };
        }
    };
})();
</script>