@extends('layout.pasien.pasien')

@section('title', 'Dashboard Pasien')

@section('content')

{{-- SAPAAN --}}
<div class="mb-4">
    <h4 class="fw-bold">Halo, {{ auth()->user()->name }} 👋</h4>
    <p class="text-muted mb-0">
        Selamat datang. Di sini kamu bisa melihat jadwal dan membuat janji dengan dokter.
    </p>
</div>

{{-- CTA UTAMA --}}
<div class="alert alert-primary d-flex align-items-center justify-content-between">
    <div>
        <strong>Butuh konsultasi?</strong><br>
        <small>Buat janji temu dengan dokter sekarang</small>
    </div>
    <a href="{{ route('pasien.janji-temu.create') }}" class="btn btn-light btn-sm fw-bold">
        + Buat Janji
    </a>
</div>

{{-- STATISTIK SEDERHANA --}}
<div class="row mb-4">

    <div class="col-md-3 col-6 mb-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <i class="fas fa-calendar-alt text-primary fa-2x mb-2"></i>
                <h6 class="text-muted mb-1">Total Janji</h6>
                <h4 class="fw-bold">{{ $totalJanji }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6 mb-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <i class="fas fa-clock text-warning fa-2x mb-2"></i>
                <h6 class="text-muted mb-1">Menunggu</h6>
                <h4 class="fw-bold">{{ $menunggu }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6 mb-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                <h6 class="text-muted mb-1">Disetujui</h6>
                <h4 class="fw-bold">{{ $disetujui }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-6 mb-3">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <i class="fas fa-stethoscope text-info fa-2x mb-2"></i>
                <h6 class="text-muted mb-1">Selesai</h6>
                <h4 class="fw-bold">{{ $selesai }}</h4>
            </div>
        </div>
    </div>

</div>

{{-- JANJI TERDEKAT --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h6 class="fw-bold mb-3">📌 Janji Terdekat</h6>

        @if($janjiTerdekat)
            <div class="border rounded p-3">
                <p class="mb-1"><strong>Tanggal:</strong>
                    {{ \Carbon\Carbon::parse($janjiTerdekat->tanggal)->format('d M Y') }}
                </p>
                <p class="mb-1"><strong>Jam:</strong>
                    {{ \Carbon\Carbon::parse($janjiTerdekat->jam)->format('H:i') }}
                </p>
                <p class="mb-2"><strong>Dokter:</strong>
                    {{ $janjiTerdekat->dokter->user->name }}
                </p>

                <span class="badge 
                    {{ $janjiTerdekat->status == 'disetujui' ? 'bg-success' : 'bg-warning' }}">
                    {{ ucfirst($janjiTerdekat->status) }}
                </span>
            </div>
        @else
            <p class="text-muted mb-0">
                Kamu belum punya janji temu.<br>
                <a href="{{ route('pasien.janji-temu.create') }}">Klik di sini untuk membuat janji</a>.
            </p>
        @endif
    </div>
</div>

{{-- RIWAYAT --}}
<div class="card shadow-sm">
    <div class="card-body">
        <h6 class="fw-bold mb-3">🕒 Riwayat Terakhir</h6>

        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead class="table-light">
                    <tr class="text-center">
                        <th>Tanggal</th>
                        <th>Dokter</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($janjiTerakhir as $item)
                        <tr class="text-center">
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                            <td>{{ $item->dokter->user->name }}</td>
                            <td>
                                <span class="badge 
                                    {{ $item->status == 'selesai' ? 'bg-info' :
                                       ($item->status == 'disetujui' ? 'bg-success' : 'bg-warning') }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                Belum ada riwayat janji
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <a href="{{ route('pasien.janji-temu.index') }}" class="btn btn-outline-secondary btn-sm mt-2">
            Lihat Semua Janji
        </a>
    </div>
</div>

@endsection
