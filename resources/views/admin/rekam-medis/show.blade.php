@extends('layout.admin.app')

@section('title', 'Detail Rekam Medis')

@section('content')
<div class="container-fluid py-4">

  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <h5 class="mb-3">Detail Rekam Medis</h5>

          <table class="table table-borderless">
            <tr>
              <th>Pasien</th>
              <td>{{ $rekam->pasien->user->name ?? '-' }}</td>
            </tr>
            <tr>
              <th>Dokter</th>
              <td>{{ $rekam->dokter->user->name ?? '-' }}</td>
            </tr>
            <tr>
              <th>Tanggal</th>
              <td>{{ \Carbon\Carbon::parse($rekam->tanggal)->format('d-m-Y') }}</td>
            </tr>
            <tr>
              <th>Keluhan</th>
              <td>{{ $rekam->keluhan }}</td>
            </tr>
            <tr>
              <th>Diagnosa</th>
              <td>{{ $rekam->diagnosa }}</td>
            </tr>
            <tr>
              <th>Obat / Terapi</th>
              <td>{{ $rekam->obat }}</td>
            </tr>
            <tr>
              <th>Status</th>
              <td class="text-capitalize">{{ $rekam->status }}</td>
            </tr>
          </table>

          <a href="{{ route('admin.rekam-medis.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
