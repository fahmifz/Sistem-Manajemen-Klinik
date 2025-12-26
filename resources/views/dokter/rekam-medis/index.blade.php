@extends('layout.dokter.app')

@section('title', 'Tambah Rekam Medis')

@section('content')
<div class="container">
    <h4 class="mb-4">Rekam Medis Pasien</h4>

    <div class="card">
        <div class="card-body">

            <p><strong>Nama Pasien:</strong> {{ $janji->pasien->user->name }}</p>
            <p><strong>Tanggal Janji:</strong> {{ $janji->tanggal }} | {{ $janji->jam }}</p>

            <hr>

            <form action="{{ route('dokter.rekam-medis.store', $janji->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Diagnosa</label>
                    <textarea name="diagnosa" class="form-control" rows="3" required>{{ old('diagnosa') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tindakan</label>
                    <textarea name="tindakan" class="form-control" rows="3" required>{{ old('tindakan') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catatan (Opsional)</label>
                    <textarea name="catatan" class="form-control" rows="2">{{ old('catatan') }}</textarea>
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('dokter.dashboard') }}" class="btn btn-secondary me-2">
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Simpan Rekam Medis
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
