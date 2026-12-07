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

<<<<<<< HEAD
        $ukmList = [
            [
                'nama_ukm' => 'Badminton',
                'kategori' => 'Olahraga',
                'jenis' => 'UKM',
                'deskripsi' => 'Unit kegiatan mahasiswa bidang bulutangkis dan turnamen internal/eksternal.',
                'pembina' => 'Rajib Ghaniy, S.Kom, M.Kom (Kepala Prodi Teknologi Informasi)',
                'kuota' => 30,
                'status_aktif' => 1,
            ],
            [
                'nama_ukm' => 'Futsal',
                'kategori' => 'Olahraga',
                'jenis' => 'UKM',
                'deskripsi' => 'Unit kegiatan mahasiswa cabang olahraga futsal putra dan putri.',
                'pembina' => 'Derman Janer Lubis, S.Kom, M.Kom (Dosen Tetap Sistem Informasi)',
                'kuota' => 25,
                'status_aktif' => 1,
            ],
            [
                'nama_ukm' => 'Paduan Suara',
                'kategori' => 'Seni',
                'jenis' => 'UKM',
                'deskripsi' => 'Wadah pengembangan vokal grup dan paduan suara kampus.',
                'pembina' => 'Lis Utari, SE., M.Kom (Dosen Tetap Teknik Informatika)',
                'kuota' => 35,
                'status_aktif' => 1,
            ],
            [
                'nama_ukm' => 'Musik',
                'kategori' => 'Seni',
                'jenis' => 'UKM',
                'deskripsi' => 'Unit kegiatan mahasiswa untuk latihan band, akustik, dan produksi musik.',
                'pembina' => 'Julio Warmansyah, S.Kom, MSSI (Dosen Tetap Sistem Informasi)',
                'kuota' => 30,
                'status_aktif' => 1,
            ],
            [
                'nama_ukm' => 'Seni Tari',
                'kategori' => 'Seni',
                'jenis' => 'UKM',
                'deskripsi' => 'Pelestarian tari tradisional dan eksplorasi tari kreasi modern.',
                'pembina' => 'Irmayansyah, S.Kom, M.Kom (Dosen Tetap Sistem Informasi)',
                'kuota' => 25,
                'status_aktif' => 1,
            ],
            [
                'nama_ukm' => 'Tax Center',
                'kategori' => 'Keilmuan',
                'jenis' => 'UKM',
                'deskripsi' => 'Pusat studi perpajakan, pelatihan brevet, dan edukasi wajib pajak.',
                'pembina' => 'Dadang Junaedi, S.E, M.M (Dosen Tetap Manajemen)',
                'kuota' => 40,
                'status_aktif' => 1,
            ],
            [
                'nama_ukm' => 'BKMI',
                'kategori' => 'Keilmuan',
                'jenis' => 'UKM',
                'deskripsi' => 'Badan Kerohanian Mahasiswa Islam dan kajian keilmuan kampus.',
                'pembina' => 'R. Joko Sarjonoko, S.Kom, MSSI (Dosen Tetap Sistem Informasi)',
                'kuota' => 50,
                'status_aktif' => 1,
            ],
            [
                'nama_ukm' => 'Bimapala',
                'kategori' => 'Alam',
                'jenis' => 'UKM',
                'deskripsi' => 'Unit kegiatan pecinta alam, pendakian gunung, dan konservasi lingkungan.',
                'pembina' => 'Rajib Ghaniy, S.Kom, M.Kom (Kepala Prodi Teknologi Informasi)',
                'kuota' => 20,
                'status_aktif' => 1,
            ],
            [
                'nama_ukm' => 'BEM',
                'kategori' => 'Lembaga',
                'jenis' => 'Lembaga',
                'deskripsi' => 'Badan Eksekutif Mahasiswa sebagai lembaga eksekutif kemahasiswaan.',
                'pembina' => 'Leny Tritanto Ningrum, S.Kom, M.Kom (Dekan Fakultas Komputer)',
                'kuota' => 45,
                'status_aktif' => 1,
            ],
        ];

        foreach ($ukmList as $ukm) {
            $existing = DB::table('ukm')->where('nama_ukm', $ukm['nama_ukm'])->first();
            if ($existing) {
                DB::table('ukm')->where('id', $existing->id)->update([
                    'kategori' => $ukm['kategori'],
                    'jenis' => $ukm['jenis'],
                    'deskripsi' => $ukm['deskripsi'],
                    'pembina' => $ukm['pembina'],
                    'kuota' => $ukm['kuota'],
                    'status_aktif' => $ukm['status_aktif'],
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('ukm')->insert(array_merge($ukm, [
                    'created_at' => $now,
                    'updated_at' => $now,
                ]));
            }
        }
=======
        DB::table('ukm')->upsert(
            [
                [
                    'nama_ukm' => 'Badminton',
                    'kategori' => 'Olahraga',
                    'jenis' => 'UKM',
                    'deskripsi' => 'Unit kegiatan mahasiswa bidang bulutangkis dan turnamen internal/eksternal.',
                    'pembina' => 'Rajib Ghaniy, S.Kom, M.Kom',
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
                    'pembina' => 'Derman Janer Lubis, S.Kom, M.Kom',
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
                    'pembina' => 'Lis Utari, SE., M.Kom',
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
                    'pembina' => 'Julio Warmansyah, S.Kom, MSSI',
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
                    'pembina' => 'Irmayansyah, S.Kom, M.Kom',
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
                    'pembina' => 'Dadang Junaedi, S.E, M.M',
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
                    'pembina' => 'R. Joko Sarjonoko, S.Kom, MSSI',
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
                    'pembina' => 'Rajib Ghaniy, S.Kom, M.Kom',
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
                    'pembina' => 'Leny Tritanto Ningrum, S.Kom, M.Kom',
                    'kuota' => 45,
                    'status_aktif' => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ],
            ],
            ['nama_ukm'],
            ['kategori', 'jenis', 'deskripsi', 'pembina', 'kuota', 'status_aktif', 'updated_at']
        );
>>>>>>> 1efb3fe98441e4daecd6a91a1930b4bdb330175d
    }
}
