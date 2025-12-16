<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataKuliahSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mata_kuliahs')->insert([
            ['nama' => 'Pemrograman Web', 'kode' => 'PW101', 'sks' => 3],
            ['nama' => 'Basis Data',      'kode' => 'BD102', 'sks' => 3],
            ['nama' => 'Algoritma',       'kode' => 'AL103', 'sks' => 2],
            ['nama' => 'Jaringan Komputer','kode' => 'JK104', 'sks' => 3],
        ]);
    }
}