<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function lookup(Request $request)
    {
        $request->validate([
            'npm' => 'required|string',
        ]);

        $mahasiswa = Mahasiswa::with('prodi')->where('npm', $request->npm)->first();

        if (! $mahasiswa) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data mahasiswa dengan NPM tersebut tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa ditemukan',
            'data' => [
                'npm' => $mahasiswa->npm,
                'nama' => $mahasiswa->nama,
                'prodi_id' => $mahasiswa->prodi_id,
                'prodi' => $mahasiswa->prodi?->nama_prodi,
                'nama_prodi' => $mahasiswa->prodi?->nama_prodi,
                'kelas' => $mahasiswa->kelas,
                'email' => $mahasiswa->email,
            ],
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'npm' => 'required|string',
            'nama' => 'required|string',
            'prodi_id' => 'nullable|integer',
            'prodi' => 'nullable|string',
            'token_captcha' => 'nullable|string',
            'captcha_token' => 'nullable|string',
        ]);

        $token = $request->input('token_captcha') ?? $request->input('captcha_token');

        // Catatan: jika testing lokal tanpa token reCAPTCHA asli dari widget frontend,
        // pastikan token valid atau sesuaikan pengujian
        if (! $token) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token reCAPTCHA wajib dikirim',
            ], 422);
        }

        $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha.secret'),
            'response' => $token,
            'remoteip' => $request->ip(),
        ]);

        if (! $recaptchaResponse->json('success')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Verifikasi reCAPTCHA gagal atau kadaluarsa',
            ], 422);
        }

        $mahasiswa = Mahasiswa::with('prodi')->where('npm', $request->npm)->first();
        if (! $mahasiswa) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak cocok',
            ], 401);
        }

        $namaCocok = strcasecmp(trim($mahasiswa->nama), trim($request->nama)) === 0;
        $prodiCocok = false;

        if ($request->filled('prodi_id')) {
            $prodiCocok = (int) $mahasiswa->prodi_id === (int) $request->prodi_id;
        } elseif ($request->filled('prodi')) {
            $prodiCocok = $mahasiswa->prodi
                && strcasecmp($mahasiswa->prodi->nama_prodi, trim($request->prodi)) === 0;
        }

        if (! $namaCocok || ! $prodiCocok) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak cocok',
            ], 401);
        }

        $userPayload = [
            'npm' => $mahasiswa->npm,
            'nama' => $mahasiswa->nama,
            'prodi_id' => $mahasiswa->prodi_id,
            'prodi' => $mahasiswa->prodi?->nama_prodi,
            'nama_prodi' => $mahasiswa->prodi?->nama_prodi,
            'kelas' => $mahasiswa->kelas,
            'email' => $mahasiswa->email,
        ];

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil',
            'data' => $userPayload,
            'mahasiswa' => $userPayload,
            'token' => base64_encode($mahasiswa->npm . '|' . now()->timestamp),
        ]);
    }
}