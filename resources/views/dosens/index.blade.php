@extends('layouts.app')

@section('title', 'Daftar Dosen')

@section('content')
    <div class="hero-section mb-4">
        <h1 class="fw-bold mb-2">Dashboard Data Dosen</h1>
        <p class="mb-0">Halaman ini menampilkan daftar dosen beserta ringkasan informasi akademik secara modern dan rapi.</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Dosen</p>
                    <h2 class="stat-number mb-0">{{ $stats['total_dosen'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Bidang</p>
                    <h2 class="stat-number mb-0">{{ $stats['total_bidang'] }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">NIDN Terdaftar</p>
                    <h2 class="stat-number mb-0">{{ $stats['nidn_terdaftar'] }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card table-card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="mb-0">Daftar Dosen</h3>
                <span class="text-muted small">Total data: {{ $dosens->count() }}</span>
            </div>

            @if ($dosens->isEmpty())
                <div class="alert alert-info mb-0">Belum ada data dosen yang tersedia.</div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>NIDN</th>
                                <th>Nama</th>
                                <th>Bidang</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dosens as $index => $dosen)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $dosen->nidn }}</td>
                                    <td class="fw-semibold">{{ $dosen->nama }}</td>
                                    <td>
                                        <span class="badge badge-bidang rounded-pill px-3 py-2">{{ $dosen->bidang }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ url('/dosen/' . $dosen->id) }}" class="btn btn-primary btn-sm rounded-pill px-3">Lihat Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
