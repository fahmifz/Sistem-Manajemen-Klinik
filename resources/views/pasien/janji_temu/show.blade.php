@extends('layout.pasien.pasien')

@section('title', 'Detail Janji Temu')

@section('content')

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="mb-4">
        <h4 class="fw-bold">Detail Janji Temu</h4>
        <p class="text-muted">Informasi lengkap janji temu kamu</p>
    </div>

    <div class="row g-4">

        {{-- LEFT : STATUS CARD --}}
        <div class="col-md-4">
            <div class="card shadow-sm text-center h-100">
                <div class="card-body d-flex flex-column justify-content-center">

                    @php
                        $statusMap = [
                            'menunggu' => ['bg-warning', '⏳', 'Menunggu Persetujuan'],
                            'disetujui' => ['bg-success', '✅', 'Disetujui'],
                            'selesai'   => ['bg-primary', '🩺', 'Selesai'],
                            'batal'     => ['bg-danger', '❌', 'Dibatalkan'],
                        ];
                        [$color, $icon, $text] = $statusMap[$janji->status];
                    @endphp

                    <div class="rounded-circle {{ $color }} text-white mx-auto mb-3"
                         style="width:90px;height:90px;display:flex;align-items:center;justify-content:center;font-size:40px;">
                        {{ $icon }}
                    </div>

                    <h5 class="fw-bold">{{ $text }}</h5>

                    <p class="text-muted mt-2">
                        @if($janji->status == 'menunggu')
                            Janji kamu sedang diproses dokter.
                        @elseif($janji->status == 'disetujui')
                            Silakan datang sesuai jadwal.
                        @elseif($janji->status == 'selesai')
                            Pemeriksaan telah selesai.
                        @else
                            Janji temu ini dibatalkan.
                        @endif
                    </p>

                </div>
            </div>
        </div>

        {{-- RIGHT : DETAIL --}}
        <div class="col-md-8">
            <div class="card shadow-sm mb-4">
                <div class="card-body">

                    <h6 class="fw-bold mb-3">🧾 Detail Janji Temu</h6>

                    <div class="row mb-2">
                        <div class="col-sm-4 text-muted">Dokter</div>
                        <div class="col-sm-8 fw-semibold">{{ $janji->dokter->user->name }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-sm-4 text-muted">Spesialis</div>
                        <div class="col-sm-8">{{ $janji->dokter->spesialis }}</div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-sm-4 text-muted">Tanggal</div>
                        <div class="col-sm-8">
                            {{ \Carbon\Carbon::parse($janji->tanggal)->format('d M Y') }}
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-sm-4 text-muted">Jam</div>
                        <div class="col-sm-8">
                            {{ \Carbon\Carbon::parse($janji->jam)->format('H:i') }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-sm-4 text-muted">Keluhan</div>
                        <div class="col-sm-8">
                            <div class="alert alert-light mb-0">
                                {{ $janji->keluhan }}
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- STEPPER --}}
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">📍 Progres Janji Temu</h6>

                    <div class="d-flex justify-content-between text-center">

                        @php
                            $steps = ['menunggu', 'disetujui', 'selesai'];
                        @endphp

                        @foreach($steps as $step)
                            <div class="flex-fill">
                                <div class="mb-2">
                                    <span class="badge rounded-circle
                                        {{ array_search($step, $steps) <= array_search($janji->status, $steps)
                                            ? 'bg-success'
                                            : 'bg-secondary' }}">
                                        {{ $loop->iteration }}
                                    </span>
                                </div>
                                <small class="{{ array_search($step, $steps) <= array_search($janji->status, $steps)
                                    ? 'fw-bold'
                                    : 'text-muted' }}">
                                    {{ ucfirst($step) }}
                                </small>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ACTION --}}
    <div class="d-flex justify-content-between mt-4">
        <a href="{{ route('pasien.janji-temu.index') }}"
           class="btn btn-outline-secondary">
            ← Kembali
        </a>

        @if($janji->status == 'menunggu')
            <form action="{{ route('pasien.janji-temu.destroy', $janji->id) }}"
                  method="POST"
                  onsubmit="return confirm('Batalkan janji temu ini?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">
                    Batalkan Janji
                </button>
            </form>
        @endif
    </div>

</div>
@endsection
