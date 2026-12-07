<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranUkm;
use App\Models\Ukm;
use Illuminate\Http\Request;

class UkmController extends Controller
{
    private string $periodeAktif = '2026/2027';

    public function index(Request $request)
    {
        $query = Ukm::where('status_aktif', true)->orderBy('id');

        if ($request->filled('kategori') && $request->kategori !== 'Semua') {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('q')) {
            $query->where('nama_ukm', 'like', '%' . $request->q . '%');
        }

        $items = $query->get()->map(function ($ukm) {
            $terisi = PendaftaranUkm::where('ukm_id', $ukm->id)
                ->where('periode', $this->periodeAktif)
                ->where('status', 'diterima')
                ->count();

            return [
                'id' => $ukm->id,
                'nama_ukm' => $ukm->nama_ukm,
                'kategori' => $ukm->kategori,
                'jenis' => $ukm->jenis,
                'deskripsi' => $ukm->deskripsi,
                'pembina' => $ukm->pembina,
                'kuota' => $ukm->kuota,
                'status_aktif' => (bool) $ukm->status_aktif,
                'terisi' => $terisi,
                'sisa_kuota' => max(0, $ukm->kuota - $terisi),
                'status_pendaftaran' => 'belum_daftar',
            ];
        });

        return response()->json([
            'periode' => $this->periodeAktif,
            'data' => $items,
        ]);
    }

    public function show($id)
    {
        $ukm = Ukm::find($id);
        if (! $ukm) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data UKM tidak ditemukan',
            ], 404);
        }

        $terisi = PendaftaranUkm::where('ukm_id', $ukm->id)
            ->where('periode', $this->periodeAktif)
            ->where('status', 'diterima')
            ->count();

        return response()->json([
            'periode' => $this->periodeAktif,
            'data' => array_merge($ukm->toArray(), [
                'terisi' => $terisi,
                'sisa_kuota' => max(0, $ukm->kuota - $terisi),
                'status_pendaftaran' => 'belum_daftar',
            ]),
        ]);
    }

    public function myPendaftaran(Request $request)
    {
        $npm = $request->query('npm');
        $query = PendaftaranUkm::with('ukm')->orderByDesc('id');

        if ($npm) {
            $query->where('npm', $npm);
        }

        $rows = $query->get()->map(function ($row) {
            return [
                'id' => $row->id,
                'npm' => $row->npm,
                'ukm_id' => $row->ukm_id,
                'nama_ukm' => $row->ukm?->nama_ukm ?? 'UKM',
                'kategori' => $row->ukm?->kategori ?? '-',
                'jenis' => $row->ukm?->jenis ?? 'UKM',
                'pembina' => $row->ukm?->pembina ?? '-',
                'periode' => $row->periode,
                'alasan' => $row->alasan,
                'jabatan' => $row->jabatan,
                'status' => $row->status,
                'tanggal_daftar' => $row->tanggal_daftar,
                'tanggal_diputuskan' => $row->tanggal_diputuskan,
                'nomor_surat' => $row->nomor_surat,
            ];
        });

        return response()->json([
            'periode' => $this->periodeAktif,
            'data' => $rows,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'npm' => 'required|string|exists:mahasiswa,npm',
            'ukm_id' => 'required|integer|exists:ukm,id',
            'periode' => 'nullable|string|max:20',
            'alasan' => 'required|string|max:500',
            'jabatan' => 'nullable|string|max:50',
        ]);

        $periode = $validated['periode'] ?? $this->periodeAktif;

        $sudahTerdaftar = PendaftaranUkm::where('npm', $validated['npm'])
            ->where('ukm_id', $validated['ukm_id'])
            ->where('periode', $periode)
            ->exists();

        if ($sudahTerdaftar) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda sudah memiliki riwayat pendaftaran pada UKM ini di periode ' . $periode,
            ], 422);
        }

        $pendaftaran = PendaftaranUkm::create([
            'npm' => $validated['npm'],
            'ukm_id' => $validated['ukm_id'],
            'periode' => $periode,
            'alasan' => trim($validated['alasan']),
            'jabatan' => $validated['jabatan'] ?? 'Anggota',
            'status' => 'menunggu',
            'tanggal_daftar' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pendaftaran berhasil dikirim dan sedang menunggu verifikasi.',
            'data' => $pendaftaran->load('ukm'),
        ], 201);
    }

    public function cancel($id)
    {
        $pendaftaran = PendaftaranUkm::find($id);
        if (! $pendaftaran) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data pendaftaran tidak ditemukan',
            ], 404);
        }

        if ($pendaftaran->status !== 'menunggu') {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya pendaftaran berstatus menunggu yang dapat dibatalkan.',
            ], 422);
        }

        $pendaftaran->update([
            'status' => 'dibatalkan',
            'tanggal_diputuskan' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Pendaftaran berhasil dibatalkan.',
            'data' => $pendaftaran,
        ]);
    }
}