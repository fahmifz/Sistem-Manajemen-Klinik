@extends('layout.pasien.pasien')

@section('title', 'Janji Temu Saya')

@section('content')

{{-- HEADER --}}
<div class="mb-4">
    <h4 class="fw-bold">Janji Temu Saya</h4>
    <p class="text-muted mb-0">
        Lihat status janji temu dan batalkan jika masih menunggu persetujuan dokter.
    </p>
</div>

{{-- CTA --}}
<div class="alert alert-info d-flex justify-content-between align-items-center">
    <div>
        <strong>Belum punya jadwal?</strong><br>
        <small>Klik tombol di samping untuk membuat janji baru</small>
    </div>
    <a href="{{ route('pasien.janji-temu.create') }}"
       class="btn btn-primary btn-sm fw-bold">
        + Buat Janji
    </a>
</div>

{{-- LIST JANJI --}}
<div class="card shadow-sm">
    <div class="card-body">

        @forelse($janjiTemus as $item)
            <div class="border rounded p-3 mb-3">

                {{-- TANGGAL & STATUS --}}
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong>
                        {{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}
                        • {{ \Carbon\Carbon::parse($item->jam)->format('H:i') }}
                    </strong>

                    <span class="badge
                        {{ $item->status == 'menunggu' ? 'bg-warning' :
                           ($item->status == 'disetujui' ? 'bg-success' :
                           ($item->status == 'selesai' ? 'bg-info' : 'bg-danger')) }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </div>

                {{-- DOKTER --}}
                <p class="mb-1">
                    <strong>Dokter:</strong>
                    {{ $item->dokter->user->name }}
                </p>

                <p class="mb-1">
                    <strong>Spesialis:</strong>
                    {{ $item->dokter->spesialis }}
                </p>

                {{-- KELUHAN --}}
                <p class="mb-2 text-muted">
                    <strong>Keluhan:</strong><br>
                    {{ $item->keluhan }}
                </p>

                {{-- AKSI --}}
                @if($item->status === 'menunggu')
                    <form action="{{ route('pasien.janji-temu.destroy', $item->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin membatalkan janji ini?')">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-outline-danger btn-sm">
                            Batalkan Janji
                        </button>
                    </form>
                @else
                    <small class="text-muted">
                        Janji tidak dapat dibatalkan
                    </small>
                @endif

            </div>
        @empty
            <div class="text-center text-muted py-5">
                <p class="mb-2">Kamu belum memiliki janji temu</p>
                <a href="{{ route('pasien.janji-temu.create') }}"
                   class="btn btn-primary btn-sm">
                    Buat Janji Pertama
                </a>
            </div>
        @endforelse

    </div>
</div>

@endsection
