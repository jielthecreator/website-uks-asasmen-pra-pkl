<?php

namespace Database\Seeders;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Data User (Admin)
        User::factory()->create([
            'name' => 'ziel',
            'email' => 'adzrielfathi@gmail.com',
            'role' => 'admin',
            'password' => bcrypt('12345678'),
        ]);

        // 2. Data Siswa
        $dataSiswa = [
            [
                'nama' => 'Ahmad Fauzan',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 1',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567890',
            ],
            [
                'nama' => 'Rizky Pratama',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 2',
                'jenis_kelamin' => 'L',
                'no_hp' => '082198765432',
            ],
            [
                'nama' => 'Dinda Putri',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 1',
                'jenis_kelamin' => 'P',
                'no_hp' => '085245678901',
            ],
        ];

        $siswas = [];
        foreach ($dataSiswa as $siswa) {
            $siswas[] = Siswa::create($siswa);
        }

        // 3. Data Obat
        $dataObat = [
            [
                'nama_obat' => 'Paracetamol',
                'kategori' => 'Obat Demam',
                'jumlah_stok' => 50,
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => '2027-08-15',
            ],
            [
                'nama_obat' => 'Antasida',
                'kategori' => 'Obat Maag',
                'jumlah_stok' => 30,
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => '2027-11-20',
            ],
            [
                'nama_obat' => 'Plester Luka',
                'kategori' => 'Perlengkapan P3K',
                'jumlah_stok' => 100,
                'satuan' => 'pcs',
                'tanggal_kadaluarsa' => '2028-06-01',
            ],
        ];

        $obats = [];
        foreach ($dataObat as $obat) {
            $obats[] = Obat::create($obat);
        }

        // 4. Data Kunjungan (terhubung ke 3 siswa & 3 obat di atas)
        $dataKunjungan = [
            [
                'siswa_id' => $siswas[0]->id,
                'obat_id' => $obats[0]->id, // Paracetamol
                'tanggal_kunjungan' => '2026-11-25',
                'keluhan' => 'Demam dan pusing saat jam pelajaran',
                'jumlah_obat' => 2,
            ],
            [
                'siswa_id' => $siswas[1]->id,
                'obat_id' => $obats[1]->id, // Antasida
                'tanggal_kunjungan' => '2026-11-26',
                'keluhan' => 'Nyeri ulu hati / maag kambuh',
                'jumlah_obat' => 1,
            ],
            [
                'siswa_id' => $siswas[2]->id,
                'obat_id' => $obats[2]->id, // Plester Luka
                'tanggal_kunjungan' => '2026-11-27',
                'keluhan' => 'Luka gores ringan di tangan',
                'jumlah_obat' => 1,
            ],
        ];

        foreach ($dataKunjungan as $kunjungan) {
            Kunjungan::create($kunjungan);
        }
    }
}