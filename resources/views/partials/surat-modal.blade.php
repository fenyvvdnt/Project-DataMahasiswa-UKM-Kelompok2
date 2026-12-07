<div id="suratModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="suratModalTitle">
    <div class="modal-panel modal-lg">
        <div class="modal-header">
            <h3 id="suratModalTitle" class="modal-title">Pratinjau Surat Keterangan Anggota Aktif</h3>
            <button type="button" id="btnCloseSuratTop" class="btn btn-outline btn-sm">Tutup</button>
        </div>
        <div class="modal-body" style="background:#e2e8f0;">
            <div class="surat-paper" id="suratPaperContent">
                <div class="surat-kop">
                    <div class="surat-kop-seal">KAMPUS</div>
                    <div style="text-align:center;flex:1;">
                        <div style="font-size:0.85rem;letter-spacing:0.06em;text-transform:uppercase;">Kementerian Pendidikan Tinggi, Sains, dan Teknologi</div>
                        <div style="font-size:1.18rem;font-weight:700;text-transform:uppercase;">Direktorat Kemahasiswaan &amp; Organisasi Mahasiswa</div>
                        <div style="font-size:0.8rem;color:#374151;">Gedung Rektorat Lt. 2 • Portal Akademik &amp; Layanan Kemahasiswaan</div>
                    </div>
                </div>

                <div style="text-align:center;margin-bottom:20px;">
                    <div style="font-size:1.1rem;font-weight:700;text-decoration:underline;letter-spacing:0.04em;">
                        SURAT KETERANGAN ANGGOTA AKTIF
                    </div>
                    <div style="font-size:0.92rem;margin-top:2px;">
                        Nomor: <strong id="suratNomor">-</strong>
                    </div>
                </div>

                <p style="margin:0 0 14px;text-align:justify;">
                    Yang bertanda tangan di bawah ini, Bagian Kemahasiswaan bersama Pembina Unit Kegiatan Mahasiswa menerangkan bahwa mahasiswa berikut:
                </p>

                <table style="width:100%;border-collapse:collapse;margin-bottom:16px;font-size:0.96rem;">
                    <tr>
                        <td style="width:190px;padding:4px 0;">Nama Lengkap</td>
                        <td style="width:16px;padding:4px 0;">:</td>
                        <td style="padding:4px 0;"><strong id="suratNama">-</strong></td>
                    </tr>
                    <tr>
                        <td style="padding:4px 0;">NPM</td>
                        <td style="padding:4px 0;">:</td>
                        <td style="padding:4px 0;" id="suratNpm">-</td>
                    </tr>
                    <tr>
                        <td style="padding:4px 0;">Program Studi</td>
                        <td style="padding:4px 0;">:</td>
                        <td style="padding:4px 0;" id="suratProdi">-</td>
                    </tr>
                    <tr>
                        <td style="padding:4px 0;">Organisasi / UKM</td>
                        <td style="padding:4px 0;">:</td>
                        <td style="padding:4px 0;"><strong id="suratUkm">-</strong></td>
                    </tr>
                    <tr>
                        <td style="padding:4px 0;">Jabatan</td>
                        <td style="padding:4px 0;">:</td>
                        <td style="padding:4px 0;" id="suratJabatan">Anggota</td>
                    </tr>
                    <tr>
                        <td style="padding:4px 0;">Periode Kepengurusan</td>
                        <td style="padding:4px 0;">:</td>
                        <td style="padding:4px 0;" id="suratPeriode">2026/2027</td>
                    </tr>
                </table>

                <p style="margin:0 0 26px;text-align:justify;">
                    Adalah benar tercatat sebagai <strong>Anggota Aktif</strong> pada periode tersebut berdasarkan hasil seleksi penerimaan anggota baru. Surat keterangan ini diterbitkan secara resmi melalui sistem untuk dipergunakan sebagaimana mestinya.
                </p>

                <div style="display:flex;justify-content:flex-end;margin-top:24px;">
                    <div style="width:270px;text-align:left;">
                        <div>Ditetapkan pada <span id="suratTanggal">-</span></div>
                        <div>Pembina Organisasi,</div>
                        <div style="height:56px;"></div>
                        <div style="font-weight:700;text-decoration:underline;" id="suratPembina">-</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" id="btnCloseSuratBottom" class="btn btn-outline">Tutup</button>
            <button type="button" id="btnPrintSurat" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>
    </div>
</div>
