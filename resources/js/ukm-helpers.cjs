(function (root) {
    const UKM_RULES = {
        MIN_ALASAN: 10,
        MAX_ALASAN: 500,
        MAX_UKM: 3,
        MAX_LEMBAGA: 1
    };

    /**
     * Validasi alasan bergabung (10-500 karakter setelah trim).
     * @param {string} alasanRaw
     * @returns {{ valid: boolean, trimmed: string, length: number, error: string|null }}
     */
    function validateAlasan(alasanRaw) {
        const trimmed = String(alasanRaw || '').trim();
        const length = trimmed.length;

        if (!trimmed) {
            return {
                valid: false,
                trimmed,
                length,
                error: 'Alasan bergabung wajib diisi.'
            };
        }

        if (length < UKM_RULES.MIN_ALASAN) {
            return {
                valid: false,
                trimmed,
                length,
                error: `Alasan bergabung minimal ${UKM_RULES.MIN_ALASAN} karakter agar pengurus dapat memahami motivasi Anda.`
            };
        }

        if (length > UKM_RULES.MAX_ALASAN) {
            return {
                valid: false,
                trimmed,
                length,
                error: `Alasan bergabung maksimal ${UKM_RULES.MAX_ALASAN} karakter.`
            };
        }

        return {
            valid: true,
            trimmed,
            length,
            error: null
        };
    }

    /**
     * Hitung sisa kuota UKM dan status penuhnya.
     * @param {number} kuota
     * @param {number} terisi
     * @returns {{ kuota: number, terisi: number, sisaKuota: number, isFull: boolean, percentage: number }}
     */
    function calculateSisaKuota(kuota, terisi) {
        const safeKuota = Math.max(0, Number(kuota) || 0);
        const safeTerisi = Math.max(0, Number(terisi) || 0);
        const sisaKuota = Math.max(0, safeKuota - safeTerisi);
        const isFull = sisaKuota <= 0;
        const percentage = safeKuota > 0
            ? Math.min(100, Math.round((safeTerisi / safeKuota) * 100))
            : 100;

        return {
            kuota: safeKuota,
            terisi: safeTerisi,
            sisaKuota,
            isFull,
            percentage
        };
    }

    /**
     * Cek batas maksimal pendaftaran mahasiswa (maks 3 UKM aktif, maks 1 Lembaga/BEM aktif).
     * Hanya status "menunggu" dan "diterima" pada periode aktif yang dihitung.
     * @param {Array<{ jenis: string, status: string, periode?: string }>} registrations
     * @param {string} targetJenis - "UKM" atau "Lembaga"
     * @param {string} [periodeAktif="2026/2027"]
     * @returns {{ ukmCount: number, lembagaCount: number, maxUkm: number, maxLembaga: number, limitReached: boolean, message: string|null }}
     */
    function checkQuotaLimit(registrations, targetJenis, periodeAktif = '2026/2027') {
        const list = Array.isArray(registrations) ? registrations : [];
        let ukmCount = 0;
        let lembagaCount = 0;

        list.forEach((item) => {
            if (!item) return;
            if (item.periode && item.periode !== periodeAktif) return;
            if (item.status !== 'menunggu' && item.status !== 'diterima') return;

            if (item.jenis === 'Lembaga') {
                lembagaCount += 1;
            } else {
                ukmCount += 1;
            }
        });

        const isLembaga = targetJenis === 'Lembaga';
        const limitReached = isLembaga
            ? lembagaCount >= UKM_RULES.MAX_LEMBAGA
            : ukmCount >= UKM_RULES.MAX_UKM;

        let message = null;
        if (limitReached) {
            message = isLembaga
                ? `Anda sudah mencapai batas maksimal ${UKM_RULES.MAX_LEMBAGA} pendaftaran Lembaga aktif.`
                : `Anda sudah mencapai batas maksimal ${UKM_RULES.MAX_UKM} pendaftaran UKM aktif.`;
        }

        return {
            ukmCount,
            lembagaCount,
            maxUkm: UKM_RULES.MAX_UKM,
            maxLembaga: UKM_RULES.MAX_LEMBAGA,
            limitReached,
            message
        };
    }

    const exported = {
        UKM_RULES,
        validateAlasan,
        calculateSisaKuota,
        checkQuotaLimit
    };

    if (typeof module !== 'undefined' && module.exports) {
        module.exports = exported;
    }
    if (root) {
        root.UkmHelpers = exported;
    }
})(typeof globalThis !== 'undefined' ? globalThis : window);
