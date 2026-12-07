<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UkmSystemSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('prodi')->insertOrIgnore([
            ['nama_prodi' => 'Sistem Informasi', 'created_at' => $now, 'updated_at' => $now],
            ['nama_prodi' => 'Teknik Informatika', 'created_at' => $now, 'updated_at' => $now],
            ['nama_prodi' => 'Akuntansi', 'created_at' => $now, 'updated_at' => $now],
            ['nama_prodi' => 'Manajemen', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $prodiIds = DB::table('prodi')->pluck('id', 'nama_prodi');

        DB::table('mahasiswa')->insertOrIgnore([
            [
                'npm' => '11523026',
                'nama' => 'Tesa Sulistia',
                'prodi_id' => $prodiIds['Teknik Informatika'],
                'kelas' => 'TI-A',
                'email' => 'tesul@example.ac.id',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'npm' => '11523029',
                'nama' => 'Feny Widianti',
                'prodi_id' => $prodiIds['Sistem Informasi'],
                'kelas' => 'SI-A',
                'email' => 'fenywidianti@example.ac.id',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'npm' => '11523050',
                'nama' => 'Azra Deliana Pratiwi',
                'prodi_id' => $prodiIds['Sistem Informasi'],
                'kelas' => 'SI-A',
                'email' => 'azradp@example.ac.id',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        DB::table('ukm')->insertOrIgnore([
            [
                'nama_ukm' => 'Badminton',
                'kategori' => 'Olahraga',
                'jenis' => 'UKM',
                'deskripsi' => 'Unit kegiatan mahasiswa bidang bulutangkis dan turnamen internal/eksternal.',
                'pembina' => 'Drs. Hendra Wijaya',
                'kuota' => 30,
                'status_aktif' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_ukm' => 'Futsal',
                'kategori' => 'Olahraga',
                'jenis' => 'UKM',
                'deskripsi' => 'Unit kegiatan mahasiswa cabang olahraga futsal putra dan putri.',
                'pembina' => 'M. Fajar, M.Pd.',
                'kuota' => 25,
                'status_aktif' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_ukm' => 'Paduan Suara',
                'kategori' => 'Seni',
                'jenis' => 'UKM',
                'deskripsi' => 'Wadah pengembangan vokal grup dan paduan suara kampus.',
                'pembina' => 'Dra. Ratna Sari',
                'kuota' => 35,
                'status_aktif' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_ukm' => 'Musik',
                'kategori' => 'Seni',
                'jenis' => 'UKM',
                'deskripsi' => 'Unit kegiatan mahasiswa untuk latihan band, akustik, dan produksi musik.',
                'pembina' => 'Andi Saputra, S.Sn.',
                'kuota' => 30,
                'status_aktif' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_ukm' => 'Seni Tari',
                'kategori' => 'Seni',
                'jenis' => 'UKM',
                'deskripsi' => 'Pelestarian tari tradisional dan eksplorasi tari kreasi modern.',
                'pembina' => 'Dewi Kusuma, M.Sn.',
                'kuota' => 25,
                'status_aktif' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_ukm' => 'Tax Center',
                'kategori' => 'Keilmuan',
                'jenis' => 'UKM',
                'deskripsi' => 'Pusat studi perpajakan, pelatihan brevet, dan edukasi wajib pajak.',
                'pembina' => 'Dr. Bambang Setiawan, Ak.',
                'kuota' => 40,
                'status_aktif' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_ukm' => 'BKMI',
                'kategori' => 'Keilmuan',
                'jenis' => 'UKM',
                'deskripsi' => 'Badan Kerohanian Mahasiswa Islam dan kajian keilmuan kampus.',
                'pembina' => 'Ust. Ahmad Fauzi, M.Ag.',
                'kuota' => 50,
                'status_aktif' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_ukm' => 'Bimapala',
                'kategori' => 'Alam',
                'jenis' => 'UKM',
                'deskripsi' => 'Unit kegiatan pecinta alam, pendakian gunung, dan konservasi lingkungan.',
                'pembina' => 'Ir. Rudi Hartono',
                'kuota' => 20,
                'status_aktif' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_ukm' => 'BEM',
                'kategori' => 'Lembaga',
                'jenis' => 'Lembaga',
                'deskripsi' => 'Badan Eksekutif Mahasiswa sebagai lembaga eksekutif kemahasiswaan.',
                'pembina' => 'Wakil Rektor Bidang Kemahasiswaan',
                'kuota' => 45,
                'status_aktif' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}