@extends('layout.admin.app')

@section('title', 'Edit Pasien')

@section('content')
<div class="container-fluid py-4">

  {{-- HEADER --}}
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-body">
          <h5 class="mb-0">Edit Data Pasien</h5>
          <p class="text-sm text-secondary mb-0">
            Perbarui data pasien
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

          <form action="{{ route('admin.pasien.update', $pasien->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">

              {{-- NAMA --}}
              <div class="col-md-6 mb-3">
                <label class="form-label">Nama Pasien</label>
                <input type="text"
                        class="form-control"
                        value="{{ $pasien->user->name }}"
                        readonly>
              </div>

              {{-- NIK --}}
              <div class="col-md-6 mb-3">
                <label class="form-label">NIK</label>
                <input type="text"
                       name="nik"
                       class="form-control"
                       value="{{ old('nik', $pasien->nik) }}">
              </div>

              {{-- JENIS KELAMIN --}}
              <div class="col-md-6 mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control">
                  <option value="L" {{ $pasien->jenis_kelamin == 'L' ? 'selected' : '' }}>
                    Laki-laki
                  </option>
                  <option value="P" {{ $pasien->jenis_kelamin == 'P' ? 'selected' : '' }}>
                    Perempuan
                  </option>
                </select>
              </div>

              {{-- TANGGAL LAHIR --}}
              <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date"
                       name="tanggal_lahir"
                       class="form-control"
                       value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}">
              </div>

              {{-- NO HP --}}
              <div class="col-md-6 mb-3">
                <label class="form-label">No HP</label>
                <input type="text"
                       name="no_hp"
                       class="form-control"
                       value="{{ old('no_hp', $pasien->no_hp) }}">
              </div>

              {{-- ALAMAT --}}
              <div class="col-md-6 mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat"
                          class="form-control"
                          rows="3">{{ old('alamat', $pasien->alamat) }}</textarea>
              </div>

            </div>

            {{-- BUTTON --}}
            <div class="d-flex justify-content-end mt-3">
              <a href="{{ route('admin.pasien.index') }}"
                 class="btn btn-secondary btn-sm me-2">
                Batal
              </a>
              <button class="btn btn-primary btn-sm">
                Simpan Perubahan
              </button>
            </div>

          </form>

        </div>
      </div>
    </div>
  </div>

</div>
@endsection


