@extends('layout.dokter.app')
@section('title','Dashboard Dokter')

@section('content')
<div class="container-fluid">

    {{-- HERO / Salam --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg text-white" 
                 style="background: linear-gradient(135deg, #1cc88a, #4e73df);">
                <div class="card-body">
                    <h4 class="fw-bold mb-1">👋 Halo, {{ auth()->user()->name }}</h4>
                    <p class="mb-0 opacity-75">Kelola janji dan rekam medis pasien dengan mudah.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row mb-4">
        @foreach([
            'total'=>'#4e73df',
            'menunggu'=>'#f6c23e',
            'disetujui'=>'#1cc88a',
            'selesai'=>'#36b9cc'
        ] as $key=>$color)
        <div class="col-md-3 mb-3">
            <div class="card shadow border-0">
                <div class="card-body d-flex align-items-center">
                    <div class="icon icon-shape rounded-circle me-3" 
                         style="background: {{ $color }}; color:white; width:40px; height:40px; display:flex; align-items:center; justify-content:center;">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 text-muted">{{ ucfirst($key) }}</h6>
                        <h4 class="fw-bold mb-0">{{ ${$key} }}</h4>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- LIST JANJI PASIEN HARI INI --}}
    <div class="row">
        <div class="col-12">
            <div class="card shadow border-0">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">📋 Janji Pasien Hari Ini</h5>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th>No</th>
                                    <th>Nama Pasien</th>
                                    <th>Jam</th>
                                    <th>Keluhan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($janjiToday as $item)
                                <tr class="text-center">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->pasien->user->name ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($item->jam)->format('H:i') }}</td>
                                    <td>{{ Str::limit($item->keluhan,25) }}</td>
                                    <td>
                                        @if($item->status=='menunggu')
                                            <span class="badge bg-warning text-dark">Menunggu</span>
                                        @elseif($item->status=='disetujui')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($item->status=='selesai')
                                            <span class="badge bg-primary">Selesai</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{-- Tombol Rekam Medis --}}
                                        @if($item->status=='disetujui')
                                            <a href="{{ route('dokter.rekam-medis.create',$item->id) }}" 
                                               class="btn btn-success btn-sm">
                                                <i class="fas fa-notes-medical"></i> Rekam Medis
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada janji hari ini</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

</div>
@endsection
