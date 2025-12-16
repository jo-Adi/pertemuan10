<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create([
            'nama' => 'Hamdan Prayoga',
            'nim' => '24441142',
            'nama_matakuliah' => 'Pemrograman Web',
            'jurusan' => 'Sistem Informasi',
        ]);
    }
}