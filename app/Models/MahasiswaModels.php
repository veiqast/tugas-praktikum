<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MahasiswaModels extends Model
{
    protected $table = 'mahasiswas';

    protected $fillable = [
        'nama',
        'nim',
        'prodi',
    ];

    
    public function getAllMahasiswa()
    {
        $mhs = DB::table('mahasiswas')->get();
        return $mhs;
    }

    public function getDetailMahasiswa($id)
    {
        return DB::table('mahasiswas')
            ->where('id', $id)
            ->first();

        return $mhs;
    }

    public static function insertdatamahasiswa($data)
    {
        return DB::table('mahasiswas')->insert([
            'nama' => $data['nama'],
            'nim' => $data['nim'],
            'prodi' => $data['prodi'],
        ]);
    }

    public function insertMahasiswa($data)
    {
        DB::table('mahasiswas')->insert([
            'nama' => $data['nama'],
            'nim' => $data['nim'],
            'prodi' => $data['prodi'],
        ]);
    }
}