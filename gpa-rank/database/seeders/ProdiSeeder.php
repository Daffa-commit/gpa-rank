<?php

namespace Database\Seeders;

use App\Models\Prodi;
use Illuminate\Database\Seeder;

class ProdiSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Teknik Informatika', 'Sistem Informasi', 'Manajemen'] as $nama) {
            Prodi::firstOrCreate(['nama' => $nama]);
        }
    }
}
