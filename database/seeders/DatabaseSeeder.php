<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\KartuMahasiswa;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Jurusan ──────────────────────────────────────────
        $ti = Jurusan::create(['kode_jurusan' => 'TI', 'nama_jurusan' => 'Teknik Informatika']);
        $si = Jurusan::create(['kode_jurusan' => 'SI', 'nama_jurusan' => 'Sistem Informasi']);
        $mi = Jurusan::create(['kode_jurusan' => 'MI', 'nama_jurusan' => 'Manajemen Informatika']);

        // ── Mata Kuliah ──────────────────────────────────────
        $mk1 = MataKuliah::create(['kode_mk' => 'MK001', 'nama_mk' => 'Algoritma & Pemrograman',          'sks' => 3]);
        $mk2 = MataKuliah::create(['kode_mk' => 'MK002', 'nama_mk' => 'Basis Data',                       'sks' => 3]);
        $mk3 = MataKuliah::create(['kode_mk' => 'MK003', 'nama_mk' => 'Pemrograman Web',                  'sks' => 3]);
        $mk4 = MataKuliah::create(['kode_mk' => 'MK004', 'nama_mk' => 'Jaringan Komputer',                'sks' => 2]);
        $mk5 = MataKuliah::create(['kode_mk' => 'MK005', 'nama_mk' => 'Kecerdasan Buatan',                'sks' => 3]);
        $mk6 = MataKuliah::create(['kode_mk' => 'MK006', 'nama_mk' => 'Rekayasa Perangkat Lunak',         'sks' => 3]);
        $mk7 = MataKuliah::create(['kode_mk' => 'INF-101', 'nama_mk' => 'Pemrograman Web Berbasis Framework', 'sks' => 3]);
        $mk8 = MataKuliah::create(['kode_mk' => 'INF-103', 'nama_mk' => 'Pengolahan Citra Digital',       'sks' => 2]);
        $mk9 = MataKuliah::create(['kode_mk' => 'INF-104', 'nama_mk' => 'Basis Data Lanjut',              'sks' => 4]);

        // ── Mahasiswa ────────────────────────────────────────
        $mahasiswas = [
            ['jurusan_id' => $ti->id, 'nim' => '2021001', 'nama' => 'Budi Santoso',           'email' => 'budi@mail.com',   'jenis_kelamin' => 'L', 'alamat' => 'Jl. Merdeka No.1, Jakarta'],
            ['jurusan_id' => $ti->id, 'nim' => '2021002', 'nama' => 'Siti Rahayu',            'email' => 'siti@mail.com',   'jenis_kelamin' => 'P', 'alamat' => 'Jl. Sudirman No.5, Bandung'],
            ['jurusan_id' => $si->id, 'nim' => '2021003', 'nama' => 'Andi Wijaya',            'email' => 'andi@mail.com',   'jenis_kelamin' => 'L', 'alamat' => 'Jl. Thamrin No.12, Surabaya'],
            ['jurusan_id' => $si->id, 'nim' => '2021004', 'nama' => 'Dewi Kusuma',            'email' => 'dewi@mail.com',   'jenis_kelamin' => 'P', 'alamat' => 'Jl. Gatot Subroto, Medan'],
            ['jurusan_id' => $mi->id, 'nim' => '2021005', 'nama' => 'Reza Pratama',           'email' => 'reza@mail.com',   'jenis_kelamin' => 'L', 'alamat' => 'Jl. Diponegoro No.8, Yogyakarta'],
            ['jurusan_id' => $mi->id, 'nim' => '2021006', 'nama' => 'Maya Indah',             'email' => 'maya@mail.com',   'jenis_kelamin' => 'P', 'alamat' => 'Jl. Imam Bonjol No.3, Semarang'],
            ['jurusan_id' => $ti->id, 'nim' => '2021007', 'nama' => 'Fajar Nugroho',          'email' => 'fajar@mail.com',  'jenis_kelamin' => 'L', 'alamat' => 'Jl. Veteran No.7, Malang'],
            ['jurusan_id' => $si->id, 'nim' => '2021008', 'nama' => 'Rina Amelia',            'email' => 'rina@mail.com',   'jenis_kelamin' => 'P', 'alamat' => 'Jl. Pahlawan No.9, Makassar'],
            ['jurusan_id' => $ti->id, 'nim' => '2410001', 'nama' => 'Muhammad Akbar Firnanda', 'email' => 'akbar@antarbangsa.ac.id', 'jenis_kelamin' => 'L', 'alamat' => 'Semarang, Jawa Tengah'],
            ['jurusan_id' => $si->id, 'nim' => '2410002', 'nama' => 'Siti Nurhaliza',         'email' => 'siti2@antarbangsa.ac.id', 'jenis_kelamin' => 'P', 'alamat' => 'Wonogiri, Jawa Tengah'],
        ];

        foreach ($mahasiswas as $m) {
            $mhs = Mahasiswa::create($m);
            KartuMahasiswa::create([
                'mahasiswa_id' => $mhs->id,
                'no_kartu'     => 'KTM-' . $mhs->nim,
            ]);
        }

        // ── Nilai ─────────────────────────────────────────────
        $nilaiData = [
            // [mahasiswa_id, mata_kuliah_id, angka]
            // Mahasiswa lama (2021xxx)
            [1, $mk1->id, 88],
            [1, $mk2->id, 91],
            [1, $mk3->id, 76],
            [2, $mk1->id, 92],
            [2, $mk4->id, 85],
            [2, $mk5->id, 79],
            [3, $mk2->id, 70],
            [3, $mk5->id, 82],
            [3, $mk6->id, 88],
            [4, $mk3->id, 95],
            [4, $mk6->id, 90],
            [4, $mk1->id, 84],
            [5, $mk1->id, 65],
            [5, $mk2->id, 72],
            [5, $mk4->id, 78],
            [6, $mk3->id, 80],
            [6, $mk5->id, 88],
            [6, $mk6->id, 91],
            [7, $mk2->id, 86],
            [7, $mk3->id, 93],
            [7, $mk5->id, 77],
            [8, $mk1->id, 74],
            [8, $mk4->id, 69],
            [8, $mk6->id, 83],
            // Mahasiswa baru (2410xxx)
            [9,  $mk7->id, 90],
            [9,  $mk6->id, 86],
            [9,  $mk8->id, 78],
            [10, $mk7->id, 88],
            [10, $mk9->id, 64],
        ];

        foreach ($nilaiData as [$mahasiswaId, $mkId, $angka]) {
            $mhs = Mahasiswa::find($mahasiswaId);
            $mhs->mataKuliahs()->attach($mkId, ['angka' => $angka]);
        }
    }
}
