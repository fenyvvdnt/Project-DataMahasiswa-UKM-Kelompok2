<script>
(function () {
    const STORAGE_KEY = 'sim_ukm_mock_db_v2';
    const SESSION_KEY = 'sim_ukm_session_v1';
    const FLASH_KEY = 'sim_ukm_flash_v1';
    const PERIODE_AKTIF = '2026/2027';

    // Ubah ke false saat endpoint Backend Laravel sudah siap digunakan
    window.APP_CONFIG = {
        useMockApi: true,
        apiBaseUrl: '',
        periodeAktif: PERIODE_AKTIF,
        maxUkm: 3,
        maxLembaga: 1
    };

    const INITIAL_PRODI = [
        { id: 1, nama_prodi: 'Sistem Informasi' },
        { id: 2, nama_prodi: 'Teknik Informatika' },
        { id: 3, nama_prodi: 'Manajemen' },
        { id: 4, nama_prodi: 'Teknologi Informasi' },
        { id: 5, nama_prodi: 'Akuntansi' },
        { id: 6, nama_prodi: 'Ilmu Komunikasi' }
    ];

    const INITIAL_MAHASISWA = [
        { npm: '2410110042', nama: 'Raka Pratama', prodi_id: 1, kelas: 'SI-4A', email: 'raka.pratama@kampus.ac.id' },
        { npm: '2410110088', nama: 'Siti Aminah', prodi_id: 2, kelas: 'TI-4B', email: 'siti.aminah@kampus.ac.id' },
        { npm: '2410110105', nama: 'Budi Santoso', prodi_id: 3, kelas: 'MN-4A', email: 'budi.santoso@kampus.ac.id' }
    ];

    const INITIAL_UKM = [
        {
            id: 1,
            nama_ukm: 'Badminton',
            kategori: 'Olahraga',
            jenis: 'UKM',
            deskripsi: 'Unit Kegiatan Mahasiswa yang mewadahi minat dan bakat mahasiswa di bidang olahraga bulu tangkis, mulai dari latihan rutin mingguan, pembinaan teknik dasar hingga kompetisi antar perguruan tinggi.',
            pembina: 'Rajib Ghaniy, S.Kom, M.Kom (Kepala Prodi Teknologi Informasi)',
            kuota: 30,
            status_aktif: true
        },
        {
            id: 2,
            nama_ukm: 'Futsal',
            kategori: 'Olahraga',
            jenis: 'UKM',
            deskripsi: 'Wadah pengembangan prestasi olahraga futsal kampus dengan program latihan fisik, taktik tim, sparring antar fakultas, serta kejuaraan tingkat regional dan nasional.',
            pembina: 'Derman Janer Lubis, S.Kom, M.Kom (Dosen Tetap Sistem Informasi)',
            kuota: 15,
            status_aktif: true
        },
        {
            id: 3,
            nama_ukm: 'Paduan Suara',
            kategori: 'Seni',
            jenis: 'UKM',
            deskripsi: 'Paduan Suara Mahasiswa yang bertugas mengisi acara resmi akademik seperti wisuda dan Dies Natalis, serta aktif mengikuti festival paduan suara nasional.',
            pembina: 'Lis Utari, SE., M.Kom (Dosen Tetap Teknik Informatika)',
            kuota: 35,
            status_aktif: true
        },
        {
            id: 4,
            nama_ukm: 'Musik',
            kategori: 'Seni',
            jenis: 'UKM',
            deskripsi: 'Komunitas musisi kampus untuk berbagai genre musik, menyediakan ruang latihan studio, workshop aransemen, dan pentas seni mahasiswa tiap semester.',
            pembina: 'Julio Warmansyah, S.Kom, MSSI (Dosen Tetap Sistem Informasi)',
            kuota: 25,
            status_aktif: true
        },
        {
            id: 5,
            nama_ukm: 'Seni Tari',
            kategori: 'Seni',
            jenis: 'UKM',
            deskripsi: 'Pelestarian dan kreasi seni tari tradisional maupun kontemporer Nusantara untuk pertunjukan budaya kampus dan delegasi festival seni mahasiswa.',
            pembina: 'Irmayansyah, S.Kom, M.Kom (Dosen Tetap Sistem Informasi)',
            kuota: 25,
            status_aktif: true
        },
        {
            id: 6,
            nama_ukm: 'Tax Center',
            kategori: 'Keilmuan',
            jenis: 'UKM',
            deskripsi: 'Pusat kajian dan edukasi perpajakan mahasiswa yang bekerja sama dengan Direktorat Jenderal Pajak dalam program Relawan Pajak dan seminar perpajakan.',
            pembina: 'Dadang Junaedi, S.E, M.M (Dosen Tetap Manajemen)',
            kuota: 20,
            status_aktif: true
        },
        {
            id: 7,
            nama_ukm: 'BKMI',
            kategori: 'Keilmuan',
            jenis: 'UKM',
            deskripsi: 'Badan Kegiatan Mahasiswa Islam yang menyelenggarakan kajian keilmuan, mentoring mahasiswa baru, bakti sosial, dan pengembangan karakter kepemimpinan.',
            pembina: 'R. Joko Sarjonoko, S.Kom, MSSI (Dosen Tetap Sistem Informasi)',
            kuota: 40,
            status_aktif: true
        },
        {
            id: 8,
            nama_ukm: 'Bimapala',
            kategori: 'Alam',
            jenis: 'UKM',
            deskripsi: 'Bina Mahasiswa Pecinta Alam yang berfokus pada kegiatan konservasi lingkungan, navigasi darat, pendakian gunung, panjat tebing, dan tanggap bencana.',
            pembina: 'Rajib Ghaniy, S.Kom, M.Kom (Kepala Prodi Teknologi Informasi)',
            kuota: 20,
            status_aktif: true
        },
        {
            id: 9,
            nama_ukm: 'BEM',
            kategori: 'Lembaga',
            jenis: 'Lembaga',
            deskripsi: 'Badan Eksekutif Mahasiswa sebagai lembaga eksekutif tertinggi di tingkat perguruan tinggi yang menjalankan fungsi advokasi mahasiswa, koordinasi program kerja, dan pengabdian masyarakat.',
            pembina: 'Leny Tritanto Ningrum, S.Kom, M.Kom (Dekan Fakultas Komputer)',
            kuota: 35,
            status_aktif: true
        }
    ];

    function buildInitialPendaftaran() {
        const rows = [
            {
                id: 1,
                npm: '2410110042',
                ukm_id: 1, // Badminton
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
                ukm_id: 6, // Tax Center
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
                ukm_id: 3, // Paduan Suara
                periode: PERIODE_AKTIF,
                alasan: 'Memiliki pengalaman paduan suara sejak SMA dan ingin berpartisipasi pada tim paduan suara wisuda kampus.',
                jabatan: 'Anggota',
                status: 'diterima',
                tanggal_daftar: '2026-09-03 10:05:00',
                tanggal_diputuskan: '2026-09-06 16:00:00',
                nomor_surat: null
            }
        ];

        // Isi 15 pendaftar diterima untuk Futsal (kuota 15) agar status "Penuh" langsung terlihat
        let nextId = 100;
        for (let i = 1; i <= 15; i++) {
            rows.push({
                id: nextId++,
                npm: '241099' + String(i).padStart(4, '0'),
                ukm_id: 2, // Futsal
                periode: PERIODE_AKTIF,
                alasan: 'Mengikuti seleksi anggota tim futsal kampus.',
                jabatan: 'Anggota',
                status: 'diterima',
                tanggal_daftar: '2026-09-01 08:00:00',
                tanggal_diputuskan: '2026-09-04 12:00:00',
                nomor_surat: null
            });
        }

        // Beberapa pendaftar diterima dari mahasiswa lain agar sisa kuota realistis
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
            // fallback to seed
        }
        const seeded = {
            prodi: INITIAL_PRODI,
            mahasiswa: INITIAL_MAHASISWA,
            ukm: INITIAL_UKM,
            pendaftaran_ukm: buildInitialPendaftaran()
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

    function getSession() {
        try {
            const raw = localStorage.getItem(SESSION_KEY);
            return raw ? JSON.parse(raw) : null;
        } catch (e) {
            return null;
        }
    }

    function setSession(student) {
        localStorage.setItem(SESSION_KEY, JSON.stringify(student));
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
        const d = new Date(dateStr.replace(' ', 'T'));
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

    window.UkmApi = {
        PERIODE_AKTIF,

        resetDemoData() {
            localStorage.removeItem(STORAGE_KEY);
            loadDb();
        },

        getProdiList() {
            const db = loadDb();
            return db.prodi;
        },

        getDemoAccounts() {
            const db = loadDb();
            return db.mahasiswa.map((m) => {
                const prodi = db.prodi.find((p) => p.id === m.prodi_id);
                return { ...m, nama_prodi: prodi ? prodi.nama_prodi : '-' };
            });
        },

        getSession,
        clearSession,
        setFlash,
        consumeFlash,
        formatTanggalId,

        // POST /login
        async login({ npm, nama, prodi_id, captcha_input, captcha_expected }) {
            if (!window.APP_CONFIG.useMockApi) {
                const res = await fetch(`${window.APP_CONFIG.apiBaseUrl}/login`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ npm, nama, prodi_id, token_captcha: captcha_input })
                });
                const json = await res.json();
                if (!res.ok) throw new Error(json.message || 'Data tidak cocok');
                setSession(json.mahasiswa || json.data);
                return json;
            }

            if (!captcha_input || normalizeText(captcha_input) !== normalizeText(captcha_expected)) {
                throw new Error('Kode CAPTCHA tidak sesuai. Silakan coba lagi.');
            }

            const db = loadDb();
            const cleanNpm = String(npm || '').trim();
            const cleanNama = normalizeText(nama);
            const cleanProdiId = Number(prodi_id);

            const mhs = db.mahasiswa.find((m) => m.npm === cleanNpm);
            if (!mhs || normalizeText(mhs.nama) !== cleanNama || Number(mhs.prodi_id) !== cleanProdiId) {
                throw new Error('Data tidak cocok');
            }

            const prodi = db.prodi.find((p) => p.id === mhs.prodi_id);
            const sessionPayload = {
                npm: mhs.npm,
                nama: mhs.nama,
                prodi_id: mhs.prodi_id,
                nama_prodi: prodi ? prodi.nama_prodi : '-',
                kelas: mhs.kelas,
                email: mhs.email
            };
            setSession(sessionPayload);
            return { message: 'Login berhasil', data: sessionPayload };
        },

        // GET /ukm
        async getUkmList({ kategori = 'Semua', q = '' } = {}) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            if (!window.APP_CONFIG.useMockApi) {
                const params = new URLSearchParams();
                if (kategori && kategori !== 'Semua') params.set('kategori', kategori);
                if (q) params.set('q', q);
                const res = await fetch(`${window.APP_CONFIG.apiBaseUrl}/ukm?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) throw new Error('Gagal memuat daftar UKM');
                return await res.json();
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

        // GET /ukm/{id}
        async getUkmDetail(ukmId) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            if (!window.APP_CONFIG.useMockApi) {
                const res = await fetch(`${window.APP_CONFIG.apiBaseUrl}/ukm/${ukmId}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) throw new Error('UKM tidak ditemukan');
                return await res.json();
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

        // POST /pendaftaran
        async createPendaftaran({ ukm_id, alasan }) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            if (!window.APP_CONFIG.useMockApi) {
                const res = await fetch(`${window.APP_CONFIG.apiBaseUrl}/pendaftaran`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ ukm_id, alasan })
                });
                const json = await res.json();
                if (!res.ok) throw new Error(json.message || 'Gagal mengirim pendaftaran');
                return json;
            }

            const db = loadDb();
            const ukm = db.ukm.find((u) => u.id === Number(ukm_id));
            if (!ukm || !ukm.status_aktif) {
                throw new Error('UKM tidak ditemukan atau sedang tidak aktif.');
            }

            const cleanAlasan = String(alasan || '').trim();
            if (!cleanAlasan) {
                throw new Error('Alasan bergabung wajib diisi.');
            }
            if (cleanAlasan.length > 500) {
                throw new Error('Alasan bergabung maksimal 500 karakter.');
            }

            // Cek unik: npm + ukm_id + periode
            const duplicate = db.pendaftaran_ukm.find(
                (p) => p.npm === session.npm && p.ukm_id === ukm.id && p.periode === PERIODE_AKTIF
            );
            if (duplicate) {
                throw new Error('Anda sudah memiliki riwayat pendaftaran pada UKM ini di periode ' + PERIODE_AKTIF + '.');
            }

            // Cek kuota penuh
            const { sisa_kuota } = computeSisaKuota(db, ukm);
            if (sisa_kuota <= 0) {
                throw new Error('Kuota penerimaan UKM ini sudah penuh.');
            }

            // Cek batas jumlah UKM (maks 3) dan Lembaga BEM (maks 1)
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

        // GET /pendaftaran/saya
        async getMyPendaftaran() {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            if (!window.APP_CONFIG.useMockApi) {
                const res = await fetch(`${window.APP_CONFIG.apiBaseUrl}/pendaftaran/saya`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (!res.ok) throw new Error('Gagal memuat pendaftaran saya');
                return await res.json();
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

        // PATCH /pendaftaran/{id}/batal
        async cancelPendaftaran(pendaftaranId) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            if (!window.APP_CONFIG.useMockApi) {
                const res = await fetch(`${window.APP_CONFIG.apiBaseUrl}/pendaftaran/${pendaftaranId}/batal`, {
                    method: 'PATCH',
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();
                if (!res.ok) throw new Error(json.message || 'Gagal membatalkan pendaftaran');
                return json;
            }

            const db = loadDb();
            const row = db.pendaftaran_ukm.find((p) => p.id === Number(pendaftaranId));
            if (!row || row.npm !== session.npm) {
                throw new Error('Data pendaftaran tidak ditemukan.');
            }
            if (row.status !== 'menunggu') {
                throw new Error('Hanya pendaftaran berstatus menunggu yang dapat dibatalkan.');
            }

            row.status = 'dibatalkan';
            row.tanggal_diputuskan = formatDateTimeNow();
            saveDb(db);

            return { message: 'Pendaftaran berhasil dibatalkan.', data: row };
        },

        // PATCH /pendaftaran/{id}/keputusan (khusus demo simulasi pengurus di frontend)
        async decidePendaftaran(pendaftaranId, keputusan) {
            const db = loadDb();
            const row = db.pendaftaran_ukm.find((p) => p.id === Number(pendaftaranId));
            if (!row) throw new Error('Pendaftaran tidak ditemukan.');
            if (row.status !== 'menunggu') {
                throw new Error('Keputusan hanya dapat diberikan pada pendaftaran berstatus menunggu.');
            }
            if (keputusan === 'diterima') {
                const ukm = db.ukm.find((u) => u.id === row.ukm_id);
                const { sisa_kuota } = computeSisaKuota(db, ukm);
                if (sisa_kuota <= 0) {
                    throw new Error('Tidak dapat menerima: kuota UKM sudah penuh.');
                }
            }
            row.status = keputusan;
            row.tanggal_diputuskan = formatDateTimeNow();
            saveDb(db);
            return { message: `Status pendaftaran diubah menjadi ${keputusan}.`, data: row };
        },

        // GET /pendaftaran/{id}/surat
        async getSuratData(pendaftaranId) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            if (!window.APP_CONFIG.useMockApi) {
                window.open(`${window.APP_CONFIG.apiBaseUrl}/pendaftaran/${pendaftaranId}/surat`, '_blank');
                return null;
            }

            const db = loadDb();
            const row = db.pendaftaran_ukm.find((p) => p.id === Number(pendaftaranId));
            if (!row || row.npm !== session.npm) {
                throw new Error('Data pendaftaran tidak ditemukan.');
            }
            if (row.status !== 'diterima') {
                throw new Error('Surat Keterangan hanya tersedia untuk pendaftaran berstatus diterima.');
            }

            // Generate nomor_surat sekali saja agar unduhan berikutnya tetap sama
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
