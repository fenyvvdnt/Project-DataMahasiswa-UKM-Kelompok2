import test from 'node:test';
import assert from 'node:assert/strict';
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const {
    UKM_RULES,
    validateAlasan,
    calculateSisaKuota,
    checkQuotaLimit
} = require('../../resources/js/ukm-helpers.cjs');

test('validateAlasan: menerima alasan valid 10-500 karakter setelah trim', () => {
    // Arrange
    const alasanValid = '   Saya ingin aktif berlatih bulutangkis dan berkontribusi di UKM.   ';

    // Act
    const result = validateAlasan(alasanValid);

    // Assert
    assert.equal(result.valid, true);
    assert.equal(result.error, null);
    assert.equal(result.trimmed, 'Saya ingin aktif berlatih bulutangkis dan berkontribusi di UKM.');
});

test('validateAlasan: menolak alasan kosong atau kurang dari 10 karakter', () => {
    // Arrange
    const alasanKosong = '    ';
    const alasanPendek = '   singkat   ';

    // Act
    const resKosong = validateAlasan(alasanKosong);
    const resPendek = validateAlasan(alasanPendek);

    // Assert
    assert.equal(resKosong.valid, false);
    assert.match(resKosong.error, /wajib diisi/i);
    assert.equal(resPendek.valid, false);
    assert.match(resPendek.error, new RegExp(`minimal ${UKM_RULES.MIN_ALASAN} karakter`, 'i'));
});

test('validateAlasan: menolak alasan lebih dari 500 karakter', () => {
    // Arrange
    const alasanPanjang = 'a'.repeat(501);

    // Act
    const result = validateAlasan(alasanPanjang);

    // Assert
    assert.equal(result.valid, false);
    assert.equal(result.length, 501);
    assert.match(result.error, new RegExp(`maksimal ${UKM_RULES.MAX_ALASAN} karakter`, 'i'));
});

test('calculateSisaKuota: menghitung sisa kuota, persentase, dan status penuh dengan benar', () => {
    // Arrange
    const kuota = 30;
    const terisiSebagian = 12;
    const terisiPenuh = 30;

    // Act
    const hasilSebagian = calculateSisaKuota(kuota, terisiSebagian);
    const hasilPenuh = calculateSisaKuota(kuota, terisiPenuh);

    // Assert
    assert.equal(hasilSebagian.sisaKuota, 18);
    assert.equal(hasilSebagian.isFull, false);
    assert.equal(hasilSebagian.percentage, 40);

    assert.equal(hasilPenuh.sisaKuota, 0);
    assert.equal(hasilPenuh.isFull, true);
    assert.equal(hasilPenuh.percentage, 100);
});

test('checkQuotaLimit: membatasi maksimal 3 UKM aktif dan 1 Lembaga (BEM) aktif secara terpisah', () => {
    // Arrange
    const registrations = [
        { jenis: 'UKM', status: 'diterima', periode: '2026/2027' },
        { jenis: 'UKM', status: 'menunggu', periode: '2026/2027' },
        { jenis: 'UKM', status: 'diterima', periode: '2026/2027' },
        { jenis: 'UKM', status: 'dibatalkan', periode: '2026/2027' }, // tidak dihitung
        { jenis: 'UKM', status: 'ditolak', periode: '2026/2027' }     // tidak dihitung
    ];

    // Act
    const cekUkmKe4 = checkQuotaLimit(registrations, 'UKM', '2026/2027');
    const cekBemPertama = checkQuotaLimit(registrations, 'Lembaga', '2026/2027');
    const cekBemKedua = checkQuotaLimit(
        [...registrations, { jenis: 'Lembaga', status: 'menunggu', periode: '2026/2027' }],
        'Lembaga',
        '2026/2027'
    );

    // Assert
    assert.equal(cekUkmKe4.ukmCount, 3);
    assert.equal(cekUkmKe4.limitReached, true);

    assert.equal(cekBemPertama.lembagaCount, 0);
    assert.equal(cekBemPertama.limitReached, false);

    assert.equal(cekBemKedua.lembagaCount, 1);
    assert.equal(cekBemKedua.limitReached, true);
});
