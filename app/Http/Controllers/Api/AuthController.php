<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
<<<<<<< HEAD
    public static function resolveMahasiswa(Request $request): ?object
    {
        $npm = null;

        $authHeader = $request->bearerToken();
        if ($authHeader) {
            $npm = Cache::get("ukm_token:{$authHeader}");
        }

        if (! $npm && $request->hasSession()) {
            $npm = $request->session()->get('ukm_mahasiswa_npm');
        }

        if (! $npm) {
            return null;
        }

        return DB::table('mahasiswa')
            ->join('prodi', 'prodi.id', '=', 'mahasiswa.prodi_id')
            ->select(
                'mahasiswa.npm',
                'mahasiswa.nama',
                'mahasiswa.prodi_id',
                'prodi.nama_prodi',
                'mahasiswa.kelas',
                'mahasiswa.email'
            )
            ->where('mahasiswa.npm', $npm)
            ->first();
    }

    public function prodi()
    {
        $list = DB::table('prodi')
            ->select('id', 'nama_prodi')
            ->orderBy('id')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $list,
        ]);
    }

=======
>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d
    public function lookup(Request $request)
    {
        $request->validate([
            'npm' => 'nullable|string',
            'nama' => 'nullable|string',
        ]);

<<<<<<< HEAD
        if (! $request->filled('npm') && ! $request->filled('nama')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Parameter npm atau nama wajib diisi',
            ], 422);
        }

        $baseQuery = DB::table('mahasiswa')
            ->join('prodi', 'prodi.id', '=', 'mahasiswa.prodi_id')
            ->select(
                'mahasiswa.npm',
                'mahasiswa.nama',
                'mahasiswa.prodi_id',
                'prodi.nama_prodi',
                'mahasiswa.kelas',
                'mahasiswa.email'
            );

        $mahasiswa = null;
        if ($request->filled('npm')) {
            $mahasiswa = $baseQuery
                ->where('mahasiswa.npm', trim($request->npm))
                ->first();
        } elseif ($request->filled('nama')) {
            $cleanNama = $this->normalizeText($request->nama);
            $mahasiswa = $baseQuery->get()->first(function ($item) use ($cleanNama) {
                return $this->normalizeText($item->nama) === $cleanNama;
            });
        }
=======
        $mahasiswa = Mahasiswa::with('prodi')->where('npm', $request->npm)->first();
>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d

        if (! $mahasiswa) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data mahasiswa tidak ditemukan',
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
<<<<<<< HEAD
            'captcha_token' => 'required|string',
        ]);

        if (! $request->filled('prodi_id') && ! $request->filled('prodi')) {
=======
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
>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak cocok',
            ], 401);
        }

        try {
            $recaptchaResponse = Http::timeout(8)->asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret'),
                'response' => $request->captcha_token,
                'remoteip' => $request->ip(),
            ]);

            if (! $recaptchaResponse->successful() || ! $recaptchaResponse->json('success')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Verifikasi reCAPTCHA gagal atau kadaluarsa',
                ], 422);
            }
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghubungi layanan verifikasi reCAPTCHA',
            ], 422);
        }

<<<<<<< HEAD
        $cleanNpm = trim($request->npm);
        $cleanNama = $this->normalizeText($request->nama);

        $mahasiswa = DB::table('mahasiswa')
            ->join('prodi', 'prodi.id', '=', 'mahasiswa.prodi_id')
            ->select(
                'mahasiswa.npm',
                'mahasiswa.nama',
                'mahasiswa.prodi_id',
                'prodi.nama_prodi',
                'mahasiswa.kelas',
                'mahasiswa.email'
            )
            ->where('mahasiswa.npm', $cleanNpm)
            ->first();

        $prodiMatches = false;
        if ($mahasiswa) {
            if ($request->filled('prodi_id')) {
                $prodiMatches = (int) $mahasiswa->prodi_id === (int) $request->prodi_id;
            } elseif ($request->filled('prodi')) {
                $prodiMatches = $this->normalizeText($mahasiswa->nama_prodi) === $this->normalizeText($request->prodi);
            }
        }

        if (! $mahasiswa || $this->normalizeText($mahasiswa->nama) !== $cleanNama || ! $prodiMatches) {
=======
        $mahasiswa = Mahasiswa::with('prodi')->where('npm', $request->npm)->first();
        if (! $mahasiswa) {
>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak cocok',
            ], 401);
        }

<<<<<<< HEAD
        $token = bin2hex(random_bytes(32));
        Cache::put("ukm_token:{$token}", $mahasiswa->npm, now()->addHours(12));

        if ($request->hasSession()) {
            $request->session()->put('ukm_mahasiswa_npm', $mahasiswa->npm);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Login berhasil',
            'data' => [
                'token' => $token,
                'mahasiswa' => $mahasiswa,
            ],
=======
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
>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d
        ]);
    }

    public function logout(Request $request)
    {
        $token = $request->bearerToken();
        if ($token) {
            Cache::forget("ukm_token:{$token}");
        }
        if ($request->hasSession()) {
            $request->session()->forget('ukm_mahasiswa_npm');
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil keluar',
        ]);
    }

    private function normalizeText(?string $value): string
    {
        return mb_strtolower(trim((string) preg_replace('/\s+/', ' ', (string) $value)));
    }
}
