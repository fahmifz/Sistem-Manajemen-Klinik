@extends('layout.pasien.pasien')

@section('title', 'Buat Janji Temu')

@section('content')

{{-- HEADER --}}
<div class="mb-4">
    <h4 class="fw-bold">Buat Janji Temu</h4>
    <p class="text-muted mb-0">
        Isi formulir berikut untuk membuat janji dengan dokter.
    </p>
</div>

{{-- PETUNJUK --}}
<div class="alert alert-info">
    <strong>Petunjuk:</strong>
    <ol class="mb-0 small">
        <li>Pilih dokter yang ingin dikunjungi</li>
        <li>Tentukan tanggal & jam kunjungan</li>
        <li>Tuliskan keluhan yang dirasakan</li>
    </ol>
</div>

{{-- FORM --}}
<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ route('pasien.janji-temu.store') }}" method="POST">
            @csrf

            {{-- PILIH DOKTER --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    👨‍⚕️ Pilih Dokter
                </label>
                <select name="dokter_id"
                        class="form-select"
                        required>
                    <option value="">-- Pilih Dokter --</option>
                    @foreach($dokters as $dokter)
                        <option value="{{ $dokter->id }}">
                            {{ $dokter->user->name }} – {{ $dokter->spesialis }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">
                    Pilih dokter sesuai kebutuhan kamu
                </small>
            </div>

            {{-- TANGGAL --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    📅 Tanggal Kunjungan
                </label>
                <input type="date"
                       name="tanggal"
                       class="form-control"
                       min="{{ now()->toDateString() }}"
                       required>
                <small class="text-muted">
                    Pilih tanggal mulai hari ini atau setelahnya
                </small>
            </div>

            {{-- JAM --}}
            <div class="mb-3">
                <label class="form-label fw-bold">
                    ⏰ Jam Kunjungan
                </label>
                <input type="time"
                       name="jam"
                       class="form-control"
                       required>
                <small class="text-muted">
                    Contoh: 09:00 atau 14:30
                </small>
            </div>

            {{-- KELUHAN --}}
            <div class="mb-4">
                <label class="form-label fw-bold">
                    📝 Keluhan
                </label>
                <textarea name="keluhan"
                          rows="4"
                          class="form-control"
                          placeholder="Contoh: sakit kepala sejak 3 hari terakhir..."
                          required></textarea>
                <small class="text-muted">
                    Jelaskan keluhan agar dokter memahami kondisi kamu
                </small>
            </div>

            {{-- TOMBOL --}}
            <div class="d-flex justify-content-between">
                <a href="{{ route('pasien.janji-temu.index') }}"
                   class="btn btn-outline-secondary">
                    Kembali
                </a>

                <button type="submit"
                        class="btn btn-primary fw-bold">
                    Kirim Janji Temu
                </button>
            </div>

        </form>

    </div>
</div>

@endsection
