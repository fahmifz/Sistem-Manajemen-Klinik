@extends('layout.dokter.app')

@section('title', 'Janji Temu Pasien')

@section('content')
<div class="container-fluid py-4">

    <h4 class="mb-4 fw-bold">📅 Daftar Janji Temu Pasien</h4>

    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-hover align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>No</th>
                        <th>Pasien</th>
                        <th>Tanggal & Jam</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($janjiTemus as $index => $janji)
                    <tr class="text-center align-middle">
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $janji->pasien->user->name ?? '-' }}</td>

                        {{-- Gabungkan tanggal & jam --}}
                        <td>
                            {{ \Carbon\Carbon::parse($janji->tanggal)->format('d M Y') }} <br>
                            {{ \Carbon\Carbon::parse($janji->jam)->format('H:i') }}
                        </td>

                        {{-- Keluhan dengan tooltip --}}
                        <td>
                            <span title="{{ $janji->keluhan }}">
                                {{ Str::limit($janji->keluhan, 30) }}
                            </span>
                        </td>

                        {{-- Status --}}
                        <td>
                            @switch($janji->status)
                                @case('menunggu')
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-hourglass-half"></i> Menunggu
                                    </span>
                                    @break
                                @case('disetujui')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle"></i> Disetujui
                                    </span>
                                    @break
                                @case('selesai')
                                    <span class="badge bg-primary">
                                        <i class="fas fa-check-double"></i> Selesai
                                    </span>
                                    @break
                                @case('batal')
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle"></i> Batal
                                    </span>
                                    @break
                            @endswitch
                        </td>

                        {{-- Aksi --}}
                        <td>
                            <div class="d-flex justify-content-center gap-2 flex-wrap">

                                {{-- Setujui --}}
                                @if($janji->status == 'menunggu')
                                    <form action="{{ route('dokter.janji-temu.setujui', $janji->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-sm btn-success">
                                            <i class="fas fa-check"></i> Setujui
                                        </button>
                                    </form>
                                @endif

                                {{-- Rekam Medis --}}
                                @if($janji->status == 'disetujui')
                                    <a href="{{ route('dokter.rekam-medis.create', $janji->id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="fas fa-notes-medical"></i> Rekam Medis
                                    </a>
                                @endif

                                {{-- Selesai --}}
                                @if($janji->status == 'disetujui')
                                    <form action="{{ route('dokter.janji-temu.selesai', $janji->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-sm btn-primary">
                                            <i class="fas fa-check-double"></i> Selesai
                                        </button>
                                    </form>
                                @endif

                                {{-- Batal --}}
                                @if($janji->status != 'selesai' && $janji->status != 'batal')
                                    <form action="{{ route('dokter.janji-temu.batal', $janji->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button class="btn btn-sm btn-danger">
                                            <i class="fas fa-times"></i> Batal
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada janji temu
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="mt-3 d-flex justify-content-end">
                {{-- {{ $janjiTemus->withQueryString()->links() }} --}}
            </div>

        </div>
    </div>

</div>
@endsection
