<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    private array $dummyMahasiswa = [
        [
            'id' => 1,
            'npm' => '11523026',
            'nama' => 'Tesa Sulistia',
            'prodi' => 'Sistem Informasi',
            'kelas' => 'SI-5A',
        ],
    ];

    public function lookup(Request $request)
    {
        $request->validate([
            'npm' => 'required|string',
        ]);

        $mahasiswa = collect($this->dummyMahasiswa)->firstWhere('npm', $request->npm);

        if (! $mahasiswa) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data mahasiswa dengan NPM tersebut tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Data mahasiswa ditemukan',
            'data' => $mahasiswa,
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'npm' => 'required|string',
            'nama' => 'required|string',
            'prodi' => 'required|string',
            'captcha_token' => 'required|string',
        ]);

        $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => config('services.recaptcha.secret'),
            'response' => $request->captcha_token,
            'remoteip' => $request->ip(),
        ]);

        if (! $recaptchaResponse->json('success')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Verifikasi reCAPTCHA gagal atau kadaluarsa',
            ], 422);
        }

        $mahasiswa = collect($this->dummyMahasiswa)->first(function ($item) use ($request) {
            return $item['npm'] === $request->npm
                && strcasecmp($item['nama'], $request->nama) === 0
                && strcasecmp($item['prodi'], $request->prodi) === 0;
        });

        if (! $mahasiswa) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data mahasiswa tidak sesuai',
            ], 401);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil',
            'data' => [
                'token' => base64_encode($mahasiswa['npm'] . '|' . now()->timestamp),
                'mahasiswa' => $mahasiswa,
            ],
        ]);
    }
}