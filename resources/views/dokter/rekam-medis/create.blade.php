@extends('layout.dokter.app')

@section('title', 'Input Rekam Medis')

@section('content')
<div class="container-fluid">

    <h4 class="mb-4 fw-bold">📝 Input Rekam Medis</h4>

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="mb-3">
                <strong>Pasien:</strong> {{ $janji->pasien->user->name ?? '-' }} <br>
                <strong>Tanggal Janji:</strong> {{ \Carbon\Carbon::parse($janji->tanggal)->format('d-m-Y') }} <br>
                <strong>Jam:</strong> {{ $janji->jam }}
            </div>

            <form action="{{ route('dokter.rekam-medis.store', $janji->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="diagnosa" class="form-label">Diagnosa</label>
                    <input type="text" name="diagnosa" id="diagnosa" class="form-control @error('diagnosa') is-invalid @enderror" value="{{ old('diagnosa') }}" required>
                    @error('diagnosa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="tindakan" class="form-label">Tindakan</label>
                    <textarea name="tindakan" id="tindakan" class="form-control @error('tindakan') is-invalid @enderror" rows="4" required>{{ old('tindakan') }}</textarea>
                    @error('tindakan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="catatan" class="form-label">Catatan Tambahan (Opsional)</label>
                    <textarea name="catatan" id="catatan" class="form-control @error('catatan') is-invalid @enderror" rows="3">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Simpan Rekam Medis
                </button>
                <a href="{{ route('dokter.janji-temu.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>

</div>
@endsection
