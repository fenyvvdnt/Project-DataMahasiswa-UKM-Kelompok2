<script>
{!! file_get_contents(resource_path('js/ukm-helpers.cjs')) !!}
</script>
<script>
(function () {
    const SESSION_KEY = 'sim_ukm_session_v2';
    const FLASH_KEY = 'sim_ukm_flash_v1';
    const PERIODE_AKTIF = '2026/2027';

    // Terhubung langsung ke Backend API Laravel (/api/*)
    window.APP_CONFIG = {
        useMockApi: false,
        apiBaseUrl: "{{ url('/api') }}",
        periodeAktif: PERIODE_AKTIF,
        maxUkm: 3,
        maxLembaga: 1
    };

    function getSessionRaw() {
        try {
            const raw = localStorage.getItem(SESSION_KEY);
            return raw ? JSON.parse(raw) : null;
        } catch (e) {
            return null;
        }
    }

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
        if (!mahasiswa) return;
        const normalized = {
            ...mahasiswa,
            nama_prodi: mahasiswa.nama_prodi || mahasiswa.prodi || '-'
        };
        localStorage.setItem(SESSION_KEY, JSON.stringify({
            token,
            mahasiswa: normalized
        }));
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

        async getProdiList() {
            const json = await apiFetch('/prodi');
            return json.data || [];
        },

        // GET /api/mahasiswa/lookup?npm=... atau ?nama=...
        async lookupMahasiswa({ npm = '', nama = '' } = {}) {
            const params = new URLSearchParams();
            if (npm) params.set('npm', npm);
            if (nama) params.set('nama', nama);
            const res = await fetch(`${window.APP_CONFIG.apiBaseUrl}/mahasiswa/lookup?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return null;
            const json = await res.json();
            return json.data || null;
        },

        getSession,
        clearSession,
        setFlash,
        consumeFlash,
        formatTanggalId,

        // POST /api/login
        async login({ npm, nama, prodi_id, prodi, captcha_token }) {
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
            setSession(payload.mahasiswa || json.mahasiswa, payload.token || json.token || null);
            return json;
        },

        // POST /api/logout
        async logout() {
            try {
                await apiFetch('/logout', { method: 'POST' });
            } catch (e) {
                // ignore
            }
            clearSession();
        },

        // GET /api/ukm
        async getUkmList({ kategori = 'Semua', q = '' } = {}) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            const params = new URLSearchParams();
            if (kategori && kategori !== 'Semua') params.set('kategori', kategori);
            if (q) params.set('q', q);
            const queryString = params.toString();
            return await apiFetch(`/ukm${queryString ? '?' + queryString : ''}`);
        },

        // GET /api/ukm/{id}
        async getUkmDetail(ukmId) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            return await apiFetch(`/ukm/${ukmId}`);
        },

        // POST /api/pendaftaran
        async createPendaftaran({ ukm_id, alasan }) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            return await apiFetch('/pendaftaran', {
                method: 'POST',
                body: JSON.stringify({ ukm_id, alasan })
            });
        },

        // GET /api/pendaftaran/saya
        async getMyPendaftaran() {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            return await apiFetch('/pendaftaran/saya');
        },

        // PATCH /api/pendaftaran/{id}/batal
        async cancelPendaftaran(pendaftaranId) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            return await apiFetch(`/pendaftaran/${pendaftaranId}/batal`, {
                method: 'PATCH'
            });
        },

        // PATCH /api/pendaftaran/{id}/status
        async decidePendaftaran(pendaftaranId, keputusan) {
            return await apiFetch(`/pendaftaran/${pendaftaranId}/status`, {
                method: 'PATCH',
                body: JSON.stringify({ status: keputusan })
            });
        },

        // GET /api/pendaftaran/{id}/surat
        async getSuratData(pendaftaranId) {
            const session = getSession();
            if (!session) throw new Error('Unauthorized');

            const json = await apiFetch(`/pendaftaran/${pendaftaranId}/surat`);
            return json.data;
        }
    };
})();
</script>
