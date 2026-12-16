<?php

namespace Tests\Feature;

use Database\Seeders\UkmSystemSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class UkmRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(UkmSystemSeeder::class);
    }

    private function createAuthTokenFor(string $npm = '11523026'): string
    {
        $token = 'test-token-' . $npm;
        Cache::put("ukm_token:{$token}", $npm, now()->addHours(1));

        return $token;
    }

    public function test_a_pendaftaran_berhasil_dengan_alasan_valid_mengembalikan_201_dan_status_menunggu(): void
    {
        // Arrange
        $token = $this->createAuthTokenFor('11523026');
        $payload = [
            'ukm_id' => 1,
            'alasan' => 'Saya ingin mengembangkan bakat bulutangkis dan aktif di turnamen kampus.',
        ];

        // Act
        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/pendaftaran', $payload);

        // Assert
        $response->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.status', 'menunggu')
            ->assertJsonPath('data.jabatan', 'Anggota')
            ->assertJsonPath('data.npm', '11523026');

        $this->assertDatabaseHas('pendaftaran_ukm', [
            'npm' => '11523026',
            'ukm_id' => 1,
            'periode' => '2026/2027',
            'status' => 'menunggu',
        ]);
    }

    public function test_b_pendaftaran_gagal_422_jika_alasan_kosong_atau_kurang_dari_10_karakter(): void
    {
        // Arrange
        $token = $this->createAuthTokenFor('11523026');

        // Act
        $emptyResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/pendaftaran', [
                'ukm_id' => 1,
                'alasan' => '',
            ]);

        $shortResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/pendaftaran', [
                'ukm_id' => 1,
                'alasan' => '   pendek   ',
            ]);

        // Assert
        $emptyResponse->assertStatus(422)
            ->assertJsonValidationErrors(['alasan']);

        $shortResponse->assertStatus(422)
            ->assertJsonValidationErrors(['alasan']);
    }

    public function test_c_pendaftaran_gagal_422_jika_alasan_lebih_dari_500_karakter(): void
    {
        // Arrange
        $token = $this->createAuthTokenFor('11523026');
        $tooLongAlasan = str_repeat('a', 501);

        // Act
        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/pendaftaran', [
                'ukm_id' => 1,
                'alasan' => $tooLongAlasan,
            ]);

        // Assert
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['alasan']);
    }

    public function test_d_pendaftaran_gagal_422_jika_mendaftar_ukm_yang_sama_dua_kali_di_periode_sama(): void
    {
        // Arrange
        $token = $this->createAuthTokenFor('11523026');
        $payload = [
            'ukm_id' => 1,
            'alasan' => 'Ingin berlatih bulutangkis secara rutin setiap minggu.',
        ];
        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/pendaftaran', $payload)
            ->assertStatus(201);

        // Act
        $duplicateResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/pendaftaran', $payload);

        // Assert
        $duplicateResponse->assertStatus(422)
            ->assertJsonPath('status', 'error');
    }

    public function test_e_pendaftaran_gagal_422_jika_sudah_memiliki_3_ukm_aktif_dan_mendaftar_ukm_ke_4(): void
    {
        // Arrange
        $token = $this->createAuthTokenFor('11523026');
        $validAlasan = 'Ingin aktif mengikuti kegiatan kemahasiswaan di bidang ini.';

        foreach ([1, 2, 3] as $ukmId) {
            $this->withHeader('Authorization', "Bearer {$token}")
                ->postJson('/api/pendaftaran', [
                    'ukm_id' => $ukmId,
                    'alasan' => $validAlasan,
                ])
                ->assertStatus(201);
        }

        // Act
        $fourthUkmResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/pendaftaran', [
                'ukm_id' => 4,
                'alasan' => $validAlasan,
            ]);

        // Assert
        $fourthUkmResponse->assertStatus(422)
            ->assertJsonPath('status', 'error')
            ->assertJsonFragment(['message' => 'Anda sudah mencapai batas maksimal pendaftaran UKM (maksimal 3 UKM aktif).']);
    }

    public function test_f_pendaftaran_lembaga_bem_berhasil_walau_sudah_3_ukm_namun_gagal_jika_lembaga_ke_2(): void
    {
        // Arrange
        $token = $this->createAuthTokenFor('11523026');
        $validAlasan = 'Ingin berkontribusi aktif dalam organisasi kemahasiswaan kampus.';

        foreach ([1, 2, 3] as $ukmId) {
            $this->withHeader('Authorization', "Bearer {$token}")
                ->postJson('/api/pendaftaran', [
                    'ukm_id' => $ukmId,
                    'alasan' => $validAlasan,
                ])
                ->assertStatus(201);
        }

        $bem = DB::table('ukm')->where('nama_ukm', 'BEM')->first();
        $secondLembagaId = DB::table('ukm')->insertGetId([
            'nama_ukm' => 'DPM',
            'kategori' => 'Lembaga',
            'jenis' => 'Lembaga',
            'deskripsi' => 'Dewan Perwakilan Mahasiswa.',
            'pembina' => 'Leny Tritanto Ningrum, S.Kom, M.Kom (Dekan Fakultas Komputer)',
            'kuota' => 20,
            'status_aktif' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Act
        $bemResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/pendaftaran', [
                'ukm_id' => $bem->id,
                'alasan' => $validAlasan,
            ]);

        $secondLembagaResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/pendaftaran', [
                'ukm_id' => $secondLembagaId,
                'alasan' => $validAlasan,
            ]);

        // Assert
        $bemResponse->assertStatus(201)
            ->assertJsonPath('data.status', 'menunggu');

        $secondLembagaResponse->assertStatus(422)
            ->assertJsonFragment(['message' => 'Anda sudah mencapai batas maksimal pendaftaran Lembaga (maksimal 1 pendaftaran aktif).']);
    }

    public function test_g_login_berhasil_jika_data_cocok_dan_gagal_jika_tidak_cocok(): void
    {
        // Arrange
        Http::fake([
            'https://www.google.com/recaptcha/api/siteverify' => Http::sequence()
                ->push(['success' => true], 200)
                ->push(['success' => true], 200)
                ->push(['success' => false], 200),
        ]);

        // Act
        $successResponse = $this->postJson('/api/login', [
            'npm' => '11523026',
            'nama' => '  tesa   SULISTIA  ',
            'prodi' => 'Teknik Informatika',
            'captcha_token' => 'valid-token',
        ]);

        $wrongDataResponse = $this->postJson('/api/login', [
            'npm' => '11523026',
            'nama' => 'Nama Salah',
            'prodi' => 'Teknik Informatika',
            'captcha_token' => 'valid-token',
        ]);

        $invalidCaptchaResponse = $this->postJson('/api/login', [
            'npm' => '11523026',
            'nama' => 'Tesa Sulistia',
            'prodi' => 'Teknik Informatika',
            'captcha_token' => 'expired-token',
        ]);

        // Assert
        $successResponse->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.mahasiswa.npm', '11523026')
            ->assertJsonStructure(['data' => ['token', 'mahasiswa']]);

        $wrongDataResponse->assertStatus(401)
            ->assertJsonPath('message', 'Data tidak cocok');

        $invalidCaptchaResponse->assertStatus(422);
    }

    public function test_pembatalan_mengembalikan_slot_dan_simulasi_admin_dapat_menyetujui_pendaftaran(): void
    {
        // Arrange
        $token = $this->createAuthTokenFor('11523029');
        $createRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/pendaftaran', [
                'ukm_id' => 1,
                'alasan' => 'Ingin mengikuti latihan rutin badminton di kampus.',
            ])
            ->assertStatus(201);
        $pendaftaranId = $createRes->json('data.id');

        // Act 1: Batalkan pendaftaran menunggu
        $cancelRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->patchJson("/api/pendaftaran/{$pendaftaranId}/batal");

        // Assert 1: Status menjadi dibatalkan & slot kembali 0/3
        $cancelRes->assertStatus(200)
            ->assertJsonPath('data.status', 'dibatalkan');

        $myAfterCancel = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/pendaftaran/saya');
        $myAfterCancel->assertStatus(200)
            ->assertJsonPath('quota_usage.ukmCount', 0);

        // Act 2: Daftar ulang lalu simulasi disetujui admin & ambil data surat
        $reRegisterRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/pendaftaran', [
                'ukm_id' => 1,
                'alasan' => 'Mengajukan pendaftaran ulang setelah pembatalan sebelumnya.',
            ])
            ->assertStatus(201);
        $reId = $reRegisterRes->json('data.id');

        $approveRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->patchJson("/api/pendaftaran/{$reId}/status", ['status' => 'diterima']);

        $suratRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson("/api/pendaftaran/{$reId}/surat");

        // Assert 2
        $approveRes->assertStatus(200)
            ->assertJsonPath('data.status', 'diterima');

        $suratRes->assertStatus(200)
            ->assertJsonPath('data.npm', '11523029')
            ->assertJsonStructure(['data' => ['nomor_surat', 'nama', 'npm', 'nama_ukm', 'pembina']]);
    }
}
