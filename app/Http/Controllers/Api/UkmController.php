<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UkmController extends Controller
{
    public const PERIODE_AKTIF = '2026/2027';
    public const MAX_UKM = 3;
    public const MAX_LEMBAGA = 1;

    private function computeQuotaUsage(string $npm): array
    {
        $rows = DB::table('pendaftaran_ukm')
            ->join('ukm', 'ukm.id', '=', 'pendaftaran_ukm.ukm_id')
            ->where('pendaftaran_ukm.npm', $npm)
            ->where('pendaftaran_ukm.periode', self::PERIODE_AKTIF)
            ->whereIn('pendaftaran_ukm.status', ['menunggu', 'diterima'])
            ->select('ukm.jenis')
            ->get();

        $ukmCount = 0;
        $lembagaCount = 0;

        foreach ($rows as $row) {
            if ($row->jenis === 'Lembaga') {
                $lembagaCount++;
            } else {
                $ukmCount++;
            }
        }

        return [
            'ukmCount' => $ukmCount,
            'maxUkm' => self::MAX_UKM,
            'lembagaCount' => $lembagaCount,
            'maxLembaga' => self::MAX_LEMBAGA,
        ];
    }

    private function getAcceptedCountsByUkm(): array
    {
        return DB::table('pendaftaran_ukm')
            ->where('periode', self::PERIODE_AKTIF)
            ->where('status', 'diterima')
            ->select('ukm_id', DB::raw('COUNT(*) as total'))
            ->groupBy('ukm_id')
            ->pluck('total', 'ukm_id')
            ->all();
    }

    public function index(Request $request)
    {
        $mahasiswa = AuthController::resolveMahasiswa($request);

        $query = DB::table('ukm')->where('status_aktif', 1);

        if ($request->filled('kategori') && $request->kategori !== 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('q')) {
            $search = mb_strtolower(trim($request->q));
            $query->whereRaw('LOWER(nama_ukm) LIKE ?', ["%{$search}%"]);
        }

        $ukms = $query->orderBy('id')->get();
        $acceptedCounts = $this->getAcceptedCountsByUkm();

        $myRegs = [];
        if ($mahasiswa) {
            $myRegs = DB::table('pendaftaran_ukm')
                ->where('npm', $mahasiswa->npm)
                ->where('periode', self::PERIODE_AKTIF)
                ->get()
                ->keyBy('ukm_id')
                ->all();
        }

        $items = $ukms->map(function ($u) use ($acceptedCounts, $myRegs) {
            $terisi = (int) ($acceptedCounts[$u->id] ?? 0);
            $kuota = (int) $u->kuota;
            $sisaKuota = max(0, $kuota - $terisi);
            $myReg = $myRegs[$u->id] ?? null;

            return [
                'id' => (int) $u->id,
                'nama_ukm' => $u->nama_ukm,
                'kategori' => $u->kategori,
                'jenis' => $u->jenis,
                'deskripsi' => $u->deskripsi,
                'pembina' => $u->pembina,
                'kuota' => $kuota,
                'status_aktif' => (bool) $u->status_aktif,
                'terisi' => $terisi,
                'sisa_kuota' => $sisaKuota,
                'status_pendaftaran' => $myReg ? $myReg->status : 'belum_daftar',
                'pendaftaran_id' => $myReg ? (int) $myReg->id : null,
            ];
        })->values();

        return response()->json([
            'status' => 'success',
            'periode' => self::PERIODE_AKTIF,
            'quota_usage' => $mahasiswa ? $this->computeQuotaUsage($mahasiswa->npm) : [
                'ukmCount' => 0,
                'maxUkm' => self::MAX_UKM,
                'lembagaCount' => 0,
                'maxLembaga' => self::MAX_LEMBAGA,
            ],
            'data' => $items,
        ]);
    }

    public function show(Request $request, $id)
    {
        $mahasiswa = AuthController::resolveMahasiswa($request);

        $ukm = DB::table('ukm')->where('id', (int) $id)->first();
        if (! $ukm) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data UKM tidak ditemukan',
            ], 404);
        }

        $terisi = (int) DB::table('pendaftaran_ukm')
            ->where('ukm_id', $ukm->id)
            ->where('periode', self::PERIODE_AKTIF)
            ->where('status', 'diterima')
            ->count();

        $kuota = (int) $ukm->kuota;
        $sisaKuota = max(0, $kuota - $terisi);

        $myReg = null;
        if ($mahasiswa) {
            $myReg = DB::table('pendaftaran_ukm')
                ->where('npm', $mahasiswa->npm)
                ->where('ukm_id', $ukm->id)
                ->where('periode', self::PERIODE_AKTIF)
                ->first();
        }

        return response()->json([
            'status' => 'success',
            'periode' => self::PERIODE_AKTIF,
            'quota_usage' => $mahasiswa ? $this->computeQuotaUsage($mahasiswa->npm) : [
                'ukmCount' => 0,
                'maxUkm' => self::MAX_UKM,
                'lembagaCount' => 0,
                'maxLembaga' => self::MAX_LEMBAGA,
            ],
            'data' => [
                'id' => (int) $ukm->id,
                'nama_ukm' => $ukm->nama_ukm,
                'kategori' => $ukm->kategori,
                'jenis' => $ukm->jenis,
                'deskripsi' => $ukm->deskripsi,
                'pembina' => $ukm->pembina,
                'kuota' => $kuota,
                'status_aktif' => (bool) $ukm->status_aktif,
                'terisi' => $terisi,
                'sisa_kuota' => $sisaKuota,
                'status_pendaftaran' => $myReg ? $myReg->status : 'belum_daftar',
                'pendaftaran' => $myReg,
            ],
        ]);
    }

    public function storePendaftaran(Request $request)
    {
        $mahasiswa = AuthController::resolveMahasiswa($request);
        if (! $mahasiswa) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized',
            ], 401);
        }

        $request->merge([
            'alasan' => trim((string) $request->input('alasan', '')),
        ]);

        $validated = $request->validate([
            'ukm_id' => 'required|integer',
            'alasan' => 'required|string|min:10|max:500',
        ], [
            'ukm_id.required' => 'UKM tujuan wajib dipilih.',
            'alasan.required' => 'Alasan bergabung wajib diisi.',
            'alasan.string' => 'Alasan bergabung harus berupa teks.',
            'alasan.min' => 'Alasan bergabung minimal 10 karakter.',
            'alasan.max' => 'Alasan bergabung maksimal 500 karakter.',
        ]);

        $ukm = DB::table('ukm')->where('id', (int) $validated['ukm_id'])->first();
        if (! $ukm || ! $ukm->status_aktif) {
            return response()->json([
                'status' => 'error',
                'message' => 'UKM tidak ditemukan atau sedang tidak aktif.',
            ], 404);
        }

        $existing = DB::table('pendaftaran_ukm')
            ->where('npm', $mahasiswa->npm)
            ->where('ukm_id', $ukm->id)
            ->where('periode', self::PERIODE_AKTIF)
            ->first();

        if ($existing && in_array($existing->status, ['menunggu', 'diterima'], true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda sudah terdaftar pada UKM/Lembaga ini di periode ' . self::PERIODE_AKTIF . ' dengan status ' . $existing->status . '.',
            ], 422);
        }

        $terisi = (int) DB::table('pendaftaran_ukm')
            ->where('ukm_id', $ukm->id)
            ->where('periode', self::PERIODE_AKTIF)
            ->where('status', 'diterima')
            ->count();

        if ($terisi >= (int) $ukm->kuota) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kuota penerimaan UKM ini sudah penuh.',
            ], 422);
        }

        $usage = $this->computeQuotaUsage($mahasiswa->npm);
        if ($ukm->jenis === 'Lembaga' && $usage['lembagaCount'] >= $usage['maxLembaga']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda sudah mencapai batas maksimal pendaftaran Lembaga (maksimal 1 pendaftaran aktif).',
            ], 422);
        }
        if ($ukm->jenis !== 'Lembaga' && $usage['ukmCount'] >= $usage['maxUkm']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda sudah mencapai batas maksimal pendaftaran UKM (maksimal 3 UKM aktif).',
            ], 422);
        }

        $now = now();
        if ($existing) {
            DB::table('pendaftaran_ukm')
                ->where('id', $existing->id)
                ->update([
                    'alasan' => $validated['alasan'],
                    'jabatan' => 'Anggota',
                    'status' => 'menunggu',
                    'tanggal_daftar' => $now,
                    'tanggal_diputuskan' => null,
                    'nomor_surat' => null,
                    'updated_at' => $now,
                ]);
            $id = $existing->id;
        } else {
            $id = DB::table('pendaftaran_ukm')->insertGetId([
                'npm' => $mahasiswa->npm,
                'ukm_id' => $ukm->id,
                'periode' => self::PERIODE_AKTIF,
                'alasan' => $validated['alasan'],
                'jabatan' => 'Anggota',
                'status' => 'menunggu',
                'tanggal_daftar' => $now,
                'tanggal_diputuskan' => null,
                'nomor_surat' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $created = DB::table('pendaftaran_ukm')->where('id', $id)->first();

        return response()->json([
            'status' => 'success',
            'message' => 'Pendaftaran berhasil dikirim dan sedang menunggu verifikasi.',
            'data' => $created,
        ], 201);
    }

    public function myPendaftaran(Request $request)
    {
        $mahasiswa = AuthController::resolveMahasiswa($request);
        if (! $mahasiswa) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized',
            ], 401);
        }

        $rows = DB::table('pendaftaran_ukm')
            ->join('ukm', 'ukm.id', '=', 'pendaftaran_ukm.ukm_id')
            ->where('pendaftaran_ukm.npm', $mahasiswa->npm)
            ->select(
                'pendaftaran_ukm.*',
                'ukm.nama_ukm',
                'ukm.kategori',
                'ukm.jenis',
                'ukm.pembina'
            )
            ->orderByDesc('pendaftaran_ukm.id')
            ->get();

        return response()->json([
            'status' => 'success',
            'periode' => self::PERIODE_AKTIF,
            'quota_usage' => $this->computeQuotaUsage($mahasiswa->npm),
            'data' => $rows,
        ]);
    }

    public function cancel(Request $request, $id)
    {
        $mahasiswa = AuthController::resolveMahasiswa($request);
        if (! $mahasiswa) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized',
            ], 401);
        }

        $row = DB::table('pendaftaran_ukm')->where('id', (int) $id)->first();
        if (! $row || $row->npm !== $mahasiswa->npm) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data pendaftaran tidak ditemukan.',
            ], 404);
        }

        if ($row->status !== 'menunggu') {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya pendaftaran berstatus menunggu yang dapat dibatalkan.',
            ], 422);
        }

        $now = now();
        DB::table('pendaftaran_ukm')
            ->where('id', $row->id)
            ->update([
                'status' => 'dibatalkan',
                'tanggal_diputuskan' => $now,
                'updated_at' => $now,
            ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pendaftaran berhasil dibatalkan.',
            'data' => DB::table('pendaftaran_ukm')->where('id', $row->id)->first(),
        ]);
    }

    public function decide(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:diterima,ditolak',
        ]);

        $row = DB::table('pendaftaran_ukm')->where('id', (int) $id)->first();
        if (! $row) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pendaftaran tidak ditemukan.',
            ], 404);
        }

        if ($row->status !== 'menunggu') {
            return response()->json([
                'status' => 'error',
                'message' => 'Keputusan hanya dapat diberikan pada pendaftaran berstatus menunggu.',
            ], 422);
        }

        if ($validated['status'] === 'diterima') {
            $ukm = DB::table('ukm')->where('id', $row->ukm_id)->first();
            $terisi = (int) DB::table('pendaftaran_ukm')
                ->where('ukm_id', $row->ukm_id)
                ->where('periode', $row->periode)
                ->where('status', 'diterima')
                ->count();

            if ($ukm && $terisi >= (int) $ukm->kuota) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Tidak dapat menerima: kuota UKM sudah penuh.',
                ], 422);
            }
        }

        $now = now();
        DB::table('pendaftaran_ukm')
            ->where('id', $row->id)
            ->update([
                'status' => $validated['status'],
                'tanggal_diputuskan' => $now,
                'updated_at' => $now,
            ]);

        return response()->json([
            'status' => 'success',
            'message' => "Status pendaftaran diubah menjadi {$validated['status']}.",
            'data' => DB::table('pendaftaran_ukm')->where('id', $row->id)->first(),
        ]);
    }

    public function surat(Request $request, $id)
    {
        $mahasiswa = AuthController::resolveMahasiswa($request);
        if (! $mahasiswa) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized',
            ], 401);
        }

        $row = DB::table('pendaftaran_ukm')
            ->join('ukm', 'ukm.id', '=', 'pendaftaran_ukm.ukm_id')
            ->where('pendaftaran_ukm.id', (int) $id)
            ->select(
                'pendaftaran_ukm.*',
                'ukm.nama_ukm',
                'ukm.kategori',
                'ukm.jenis',
                'ukm.pembina'
            )
            ->first();

        if (! $row || $row->npm !== $mahasiswa->npm) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data pendaftaran tidak ditemukan.',
            ], 404);
        }

        if ($row->status !== 'diterima') {
            return response()->json([
                'status' => 'error',
                'message' => 'Surat Keterangan hanya tersedia untuk pendaftaran berstatus diterima.',
            ], 422);
        }

        $nomorSurat = $row->nomor_surat;
        if (! $nomorSurat) {
            $now = Carbon::now();
            $romans = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
            $romanMonth = $romans[$now->month - 1] ?? 'XII';
            $nomorSurat = sprintf('%03d/SK-UKM/KEMAHASISWAAN/%s/%s', $row->id, $romanMonth, $now->year);

            DB::table('pendaftaran_ukm')
                ->where('id', $row->id)
                ->update([
                    'nomor_surat' => $nomorSurat,
                    'updated_at' => $now,
                ]);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'nomor_surat' => $nomorSurat,
                'nama' => $mahasiswa->nama,
                'npm' => $mahasiswa->npm,
                'nama_prodi' => $mahasiswa->nama_prodi,
                'kelas' => $mahasiswa->kelas,
                'nama_ukm' => $row->nama_ukm,
                'kategori' => $row->kategori,
                'jenis' => $row->jenis,
                'pembina' => $row->pembina,
                'jabatan' => $row->jabatan,
                'periode' => $row->periode,
                'tanggal_diputuskan' => $row->tanggal_diputuskan,
            ],
        ]);
    }

    // Endpoint kompatibilitas rute lama (/api/mahasiswa/{npm}/ukm, /api/mahasiswa/ukm)
    public function mahasiswaUkm($npm)
    {
        $rows = DB::table('pendaftaran_ukm')
            ->join('ukm', 'ukm.id', '=', 'pendaftaran_ukm.ukm_id')
            ->where('pendaftaran_ukm.npm', $npm)
            ->select(
                'pendaftaran_ukm.*',
                'ukm.nama_ukm',
                'ukm.kategori',
                'ukm.jenis',
                'ukm.pembina'
            )
            ->orderByDesc('pendaftaran_ukm.id')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $rows,
        ]);
    }

    public function store(Request $request)
    {
        return $this->storePendaftaran($request);
    }

    public function update(Request $request, $id)
    {
        return $this->decide($request, $id);
    }

    public function destroy(Request $request, $id)
    {
        return $this->cancel($request, $id);
    }
}
