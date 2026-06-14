<?php

namespace App\Http\Controllers;

use App\Models\Dosen;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::orderBy('nama')->get();

        $stats = [
            'total_dosen' => $dosens->count(),
            'total_bidang' => $dosens->pluck('bidang')->unique()->count(),
            'nidn_terdaftar' => $dosens->pluck('nidn')->filter()->count(),
        ];

        return view('dosens.index', compact('dosens', 'stats'));
    }

    public function detail($id)
    {
        $dosen = Dosen::findOrFail($id);

        return view('dosens.detail', compact('dosen'));
    }
}
