@extends('layouts.app')

@section('title', 'Detail Dosen')

@section('content')
    <div class="mb-4">
        <a href="{{ url('/dosen') }}" class="btn btn-outline-primary rounded-pill px-4">&larr; Kembali ke Daftar</a>
    </div>

    <div class="card detail-card overflow-hidden">
        <div class="card-body p-0">
            <div class="hero-section rounded-0 rounded-top">
                <p class="text-uppercase small fw-semibold mb-2">Profil Dosen</p>
                <h1 class="fw-bold mb-1">{{ $dosen->nama }}</h1>
                <p class="mb-0">Informasi lengkap dosen pada sistem akademik.</p>
            </div>

            <div class="p-4 p-md-5 bg-white">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="border rounded-4 p-4 h-100 bg-light">
                            <p class="text-muted mb-2">NIDN</p>
                            <h4 class="mb-0">{{ $dosen->nidn }}</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded-4 p-4 h-100 bg-light">
                            <p class="text-muted mb-2">Nama Lengkap</p>
                            <h4 class="mb-0">{{ $dosen->nama }}</h4>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded-4 p-4 h-100 bg-light">
                            <p class="text-muted mb-2">Bidang Keahlian</p>
                            <h4 class="mb-0">{{ $dosen->bidang }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
