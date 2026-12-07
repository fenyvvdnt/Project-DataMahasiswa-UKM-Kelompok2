<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UkmController extends Controller
{
    public function index()
    {
        $daftarUkm = [
            ['id' => 1, 'nama_ukm' => 'Badminton', 'kategori' => 'Olahraga', 'sub_bidang' => null],
            ['id' => 2, 'nama_ukm' => 'Seni', 'kategori' => 'Seni & Budaya', 'sub_bidang' => ['Tari', 'Paduan Suara', 'Musik']],
            ['id' => 3, 'nama_ukm' => 'Futsal', 'kategori' => 'Olahraga', 'sub_bidang' => null],
            ['id' => 4, 'nama_ukm' => 'BKMI', 'kategori' => 'Kerohanian', 'sub_bidang' => null],
            ['id' => 5, 'nama_ukm' => 'Tax Center', 'kategori' => 'Keilmuan', 'sub_bidang' => null],
            ['id' => 6, 'nama_ukm' => 'BEM', 'kategori' => 'Organisasi', 'sub_bidang' => null],
            ['id' => 7, 'nama_ukm' => 'Bimapala', 'kategori' => 'Pecinta Alam', 'sub_bidang' => null],
        ];

        return response()->json([
            'status' => 'success',
            'data' => $daftarUkm,
        ]);
    }

    public function mahasiswaUkm($id)
    {
        return response()->json([
            'status' => 'success',
            'data' => [
                [
                    'id' => 1,
                    'mahasiswa_id' => (int) $id,
                    'ukm_id' => 2,
                    'nama_ukm' => 'Seni',
                    'sub_bidang' => 'Paduan Suara',
                    'jabatan' => 'Anggota',
                    'prestasi' => null,
                    'status' => 'Aktif',
                    'tahun_bergabung' => 2025,
                ],
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'mahasiswa_id' => 'required|integer',
            'ukm_id' => 'required|integer',
            'sub_bidang' => 'nullable|string',
            'jabatan' => 'nullable|string',
            'prestasi' => 'nullable|string',
            'status' => 'nullable|string',
            'tahun_bergabung' => 'nullable|integer',
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Keikutsertaan UKM berhasil ditambahkan (simulasi)',
            'data' => array_merge(['id' => 99], $validated),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        return response()->json([
            'status' => 'success',
            'message' => "Data keikutsertaan ID {$id} berhasil diperbarui (simulasi)",
            'data' => $request->all(),
        ]);
    }

    public function destroy($id)
    {
        return response()->json([
            'status' => 'success',
            'message' => "Data keikutsertaan ID {$id} berhasil dihapus (simulasi)",
        ]);
    }
}