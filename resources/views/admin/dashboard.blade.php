@extends('layout.admin.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid py-4">

  {{-- HEADER --}}
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <h5 class="mb-0">Dashboard Admin</h5>
          <p class="text-sm text-secondary mb-0">
          </p>
        </div>
      </div>
    </div>
  </div>

  {{-- STATISTIK --}}
  <div class="row">

    <div class="col-md-3 mb-3">
      <div class="card">
        <div class="card-body">
          <p class="text-sm mb-1">Total Pasien</p>
          <h4 class="mb-0">{{ $totalPasien }}</h4>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <div class="card-body">
          <p class="text-sm mb-1">Total Dokter</p>
          <h4 class="mb-0">{{ $totalDokter }}</h4>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card">
        <div class="card-body">
          <p class="text-sm mb-1">Total Janji Temu</p>
          <h4 class="mb-0">{{ $totalJanji }}</h4>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card bg-warning">
        <div class="card-body">
          <p class="text-sm mb-1 text-white">Menunggu Persetujuan</p>
          <h4 class="mb-0 text-white">{{ $menunggu }}</h4>
        </div>
      </div>
    </div>

  </div>

  {{-- INFO TAMBAHAN --}}
  <div class="row">
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <p class="text-sm mb-1">Janji Temu Hari Ini</p>
          <h4 class="mb-0">{{ $janjiHariIni }}</h4>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
