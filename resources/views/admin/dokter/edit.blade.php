@extends('layout.admin.app')

@section('title', 'Edit Dokter')

@section('content')
<div class="container-fluid py-4">

  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <h5 class="mb-0">Edit Dokter</h5>
          <p class="text-sm text-secondary mb-0">Perbarui data dokter</p>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <form action="{{ route('admin.dokter.update', $dokter->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $dokter->user->name) }}">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $dokter->user->email) }}">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Spesialis</label>
                <input type="text" name="spesialis" class="form-control" value="{{ old('spesialis', $dokter->spesialis) }}">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">No STR</label>
                <input type="text" name="no_str" class="form-control" value="{{ old('no_str', $dokter->no_str) }}">
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Jadwal Praktek</label>
                <input type="text" name="jadwal_praktek" class="form-control" value="{{ old('jadwal_praktek', $dokter->jadwal_praktek) }}">
              </div>
            </div>

            <div class="d-flex justify-content-end mt-3">
              <a href="{{ route('admin.dokter.index') }}" class="btn btn-secondary btn-sm me-2">Batal</a>
              <button class="btn btn-primary btn-sm">Simpan Perubahan</button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
