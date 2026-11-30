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
                'nama' => 'Ahmad Rizky Pratama',
                'kelas' => 'XI',
                'jurusan' => 'RPL',
                'jenis_kelamin' => 'L',
                'no_hp' => '081234567890',
            ],
            [
                'nama' => 'Siti Aisyah Putri',
                'kelas' => 'XI',
                'jurusan' => 'TKJ',
                'jenis_kelamin' => 'P',
                'no_hp' => '082198765432',
            ],
            [
                'nama' => 'Muhammad Naufal Hakim',
                'kelas' => 'X',
                'jurusan' => 'RPL',
                'jenis_kelamin' => 'L',
                'no_hp' => '085245678901',
            ],
            [
                'nama' => 'Nabila Zahra Khairunnisa',
                'kelas' => 'XII',
                'jurusan' => 'DKV',
                'jenis_kelamin' => 'P',
                'no_hp' => '081356789012',
            ],
            [
                'nama' => 'Dimas Aditya Saputra',
                'kelas' => 'X',
                'jurusan' => 'TKJ',
                'jenis_kelamin' => 'L',
                'no_hp' => '087812345678',
            ],
        ];

        $siswas = [];
        foreach ($dataSiswa as $siswa) {
            $siswas[] = Siswa::create($siswa);
        }

        // 3. Data Obat
        $dataObat = [
            [
                'nama_obat' => 'Paracetamol 500mg',
                'kategori' => 'Analgesik & Antipiretik',
                'jumlah_stok' => 50,
                'satuan' => 'Tablet',
                'tanggal_kadaluarsa' => '2027-08-15',
            ],
            [
                'nama_obat' => 'Antasida Doen',
                'kategori' => 'Obat Lambung',
                'jumlah_stok' => 30,
                'satuan' => 'Tablet',
                'tanggal_kadaluarsa' => '2027-11-20',
            ],
            [
                'nama_obat' => 'Betadine Antiseptic 30ml',
                'kategori' => 'Obat Luar / P3K',
                'jumlah_stok' => 15,
                'satuan' => 'Botol',
                'tanggal_kadaluarsa' => '2028-03-10',
            ],
            [
                'nama_obat' => 'Minyak Kayu Putih 60ml',
                'kategori' => 'Obat Luar',
                'jumlah_stok' => 20,
                'satuan' => 'Botol',
                'tanggal_kadaluarsa' => '2028-06-01',
            ],
            [
                'nama_obat' => 'Promag',
                'kategori' => 'Obat Lambung',
                'jumlah_stok' => 40,
                'satuan' => 'Strip',
                'tanggal_kadaluarsa' => '2027-09-30',
            ],
        ];

        $obats = [];
        foreach ($dataObat as $obat) {
            $obats[] = Obat::create($obat);
        }

        // 4. Data Kunjungan (otomatis mengambil ID dari siswa & obat yang baru dibuat)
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
                'obat_id' => $obats[2]->id, // Betadine
                'tanggal_kunjungan' => '2026-11-27',
                'keluhan' => 'Luka gores di lutut setelah olahraga',
                'jumlah_obat' => 1,
            ],
            [
                'siswa_id' => $siswas[3]->id,
                'obat_id' => $obats[3]->id, // Minyak Kayu Putih
                'tanggal_kunjungan' => '2026-11-28',
                'keluhan' => 'Mual dan masuk angin',
                'jumlah_obat' => 1,
            ],
            [
                'siswa_id' => $siswas[4]->id,
                'obat_id' => $obats[0]->id, // Paracetamol
                'tanggal_kunjungan' => '2026-11-30',
                'keluhan' => 'Sakit kepala ringan',
                'jumlah_obat' => 2,
            ],
        ];

        foreach ($dataKunjungan as $kunjungan) {
            Kunjungan::create($kunjungan);
        }
    }
}