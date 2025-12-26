@extends('layout.admin.app')

@section('title', 'Data Dokter')

@section('content')
<div class="container-fluid py-4">

  {{-- HEADER --}}
  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h5 class="mb-0">Data Dokter</h5>
            <p class="text-sm mb-0 text-secondary">Kelola data dokter</p>
          </div>
          <a href="{{ route('admin.dokter.create') }}" class="btn btn-primary btn-sm">
            + Tambah Dokter
          </a>
        </div>
      </div>
    </div>
  </div>

  {{-- TABLE --}}
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">

          {{-- SEARCH --}}
          <form method="GET" class="mb-3">
            <div class="input-group input-group-outline">
              <input type="text"
                     name="search"
                     class="form-control"
                     placeholder="Cari nama / spesialis / STR dokter..."
                     value="{{ request('search') }}">
            </div>
          </form>

          <div class="table-responsive">
            <table class="table align-items-center mb-0">
              <thead>
                <tr class="text-center">
                  <th class="text-xs font-weight-bolder">No</th>
                  <th class="text-xs font-weight-bolder">Nama Dokter</th>
                  <th class="text-xs font-weight-bolder">Spesialis</th>
                  <th class="text-xs font-weight-bolder">No STR</th>
                  <th class="text-xs font-weight-bolder">Jadwal Praktek</th>
                  <th class="text-xs font-weight-bolder text-center">Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($dokters as $dokter)
                <tr class="text-center">
                  <td class="text-sm">{{ $loop->iteration }}</td>
                  <td class="text-sm">{{ $dokter->user->name }}</td>
                  <td class="text-sm">{{ $dokter->spesialis }}</td>
                  <td class="text-sm">{{ $dokter->no_str }}</td>
                  <td class="text-sm">{{ $dokter->jadwal_praktek }}</td>
                  <td class="text-center">
                    <a href="{{ route('admin.dokter.edit', $dokter->id) }}"
                       class="btn btn-warning btn-sm">Edit</a>

                    {{-- Form delete tersembunyi --}}
                    <form id="delete-form-{{ $dokter->id }}" action="{{ route('admin.dokter.destroy', $dokter->id) }}"
                          method="POST" style="display:none;">
                      @csrf
                      @method('DELETE')
                    </form>

                    <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $dokter->id }}">
                        Hapus
                    </button>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="text-center text-secondary text-sm">
                    Data dokter belum tersedia
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');

        Swal.fire({
            title: 'Apakah kamu yakin?',
            text: "Data dokter akan dihapus!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    });
});
</script>
@endpush
