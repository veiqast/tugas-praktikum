<?php

namespace App\Http\Controllers;
use App\Models\MahasiswaModels;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
   public function index()
   {
    $data = (new MahasiswaModels())->getAllMahasiswa();
    return view('mahasiswa.index', [compact('data')]);
   }

   public function form()
   {
       return view('mahasiswa.form');
   }

   public function detail($id)
   {
    $data = MahasiswaModels::getDetailMahasiswa($id);
    return view('detail', [compact('data')]);
   }

   public function create()
   {
       
   }

   public function store(Request $request)
   {
    MahasiswaModels::insertMahasiswa([
        'nama' => $request->nama,
        'nim' => $request->nim,
        'prodi' => $request->prodi,
    ]);
   }
}