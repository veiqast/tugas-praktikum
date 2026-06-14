<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MahasiswaModels;

class mahasiswas extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MahasiswaModels::create([
            'nim' => '1234567890',
            'nama' => 'Alvin Dwi Lintang H',
            'prodi' => 'Teknik Informatika',
        ]);

        MahasiswaModels::create([
            'nim' => '0987654321',
            'nama' => 'Siti Aminah',
            'prodi' => 'Sistem Informasi',
        ]);

        MahasiswaModels::create([
            'nim' => '1122334455',
            'nama' => 'Andi Wijaya',
            'prodi' => 'Teknik Komputer',
        ]);
    }
}
