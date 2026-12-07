<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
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

    public function lookup(Request $request)
    {
        $request->validate([
            'npm' => 'nullable|string',
            'nama' => 'nullable|string',
        ]);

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
                'prodi' => $mahasiswa->nama_prodi,
                'nama_prodi' => $mahasiswa->nama_prodi,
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
            'captcha_token' => 'nullable|string',
            'token_captcha' => 'nullable|string',
        ]);

        $captchaToken = $request->input('captcha_token') ?? $request->input('token_captcha');
        if (! $captchaToken) {
            return response()->json([
                'status' => 'error',
                'message' => 'Token reCAPTCHA wajib dikirim',
            ], 422);
        }

        if (! $request->filled('prodi_id') && ! $request->filled('prodi')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak cocok',
            ], 401);
        }

        try {
            $recaptchaResponse = Http::timeout(8)->asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret'),
                'response' => $captchaToken,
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
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak cocok',
            ], 401);
        }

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
