@extends('layout.admin.app')

@section('title', 'Tambah Pasien')

@section('content')
<div class="container-fluid py-4">

  {{-- HEADER --}}
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <h5 class="mb-0">Tambah Pasien</h5>
          <p class="text-sm text-secondary mb-0">
            Tambahkan data pasien baru
          </p>
        </div>
      </div>
    </div>
  </div>

  {{-- FORM --}}
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">

          <form action="{{ route('admin.pasien.store') }}" method="POST">
            @csrf

            {{-- DATA USER --}}
            <h6 class="mb-3">Data Akun Pasien</h6>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name"
                       class="form-control"
                       value="{{ old('name') }}" required>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email"
                       class="form-control"
                       value="{{ old('email') }}" required>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                       class="form-control" required>
              </div>
            </div>

            <hr>

            {{-- DATA PASIEN --}}
            <h6 class="mb-3">Data Pasien</h6>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">NIK</label>
                <input type="text" name="nik"
                       class="form-control"
                       value="{{ old('nik') }}" required>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp"
                       class="form-control"
                       value="{{ old('no_hp') }}" required>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir"
                       class="form-control"
                       value="{{ old('tanggal_lahir') }}" required>
              </div>

              <div class="col-md-6 mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control" required>
                  <option value="">-- Pilih --</option>
                  <option value="L" {{ old('jenis_kelamin')=='L' ? 'selected' : '' }}>Laki-laki</option>
                  <option value="P" {{ old('jenis_kelamin')=='P' ? 'selected' : '' }}>Perempuan</option>
                </select>
              </div>

              <div class="col-12 mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" rows="3"
                          class="form-control" required>{{ old('alamat') }}</textarea>
              </div>
            </div>

            {{-- BUTTON --}}
            <div class="mt-4">
              <button class="btn btn-primary">Simpan</button>
              <a href="{{ route('admin.pasien.index') }}"
                 class="btn btn-secondary">
                Kembali
              </a>
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>

</div>
@endsection
