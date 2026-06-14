<?php

namespace Database\Seeders;

use App\Models\Dosen;
use Illuminate\Database\Seeder;

class DosenSeeder extends Seeder
{

    public function run(): void
    {
        Dosen::create([
            'nidn' => '0123456789',
            'nama' => 'Dr. Budi Santoso',
            'bidang' => 'Basis Data',
        ]);

        Dosen::create([
            'nidn' => '1123456789',
            'nama' => 'Dr. Siti Aminah',
            'bidang' => 'Pemrograman Web',
        ]);

        Dosen::create([
            'nidn' => '2123456789',
            'nama' => 'Dr. Andi Wijaya',
            'bidang' => 'Jaringan Komputer',
        ]);
    }
}
