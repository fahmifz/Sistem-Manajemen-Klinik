@extends('layout.admin.app')

@section('title', 'Rekam Medis')

@section('content')
<div class="container-fluid py-4">

  <div class="row mb-4">
    <div class="col-12">
      <div class="card">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h5 class="mb-0">Rekam Medis</h5>
            <p class="text-sm mb-0 text-secondary">Kelola rekam medis pasien</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-body">

          <div class="table-responsive">
            <table class="table align-items-center mb-0">
              <thead>
                <tr class="text-center">
                  <th>No</th>
                  <th>Pasien</th>
                  <th>Dokter</th>
                  <th>Tanggal</th>
                  <th>Keluhan</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($rekamMedis as $rm)
                <tr class="text-center">
                  <td>{{ $loop->iteration + ($rekamMedis->currentPage()-1) * $rekamMedis->perPage() }}</td>
                  <td>{{ $rm->pasien->user->name ?? '-' }}</td>
                  <td>{{ $rm->dokter->user->name ?? '-' }}</td>
                  <td>{{ \Carbon\Carbon::parse($rm->tanggal)->format('d-m-Y') }}</td>
                  <td>{{ \Illuminate\Support\Str::limit($rm->keluhan, 30) }}</td>
                  <td>
                    <a href="{{ route('admin.rekam-medis.show', $rm->id) }}" class="btn btn-sm btn-info">Lihat</a>

                    <form id="delete-form-{{ $rm->id }}" action="{{ route('admin.rekam-medis.destroy', $rm->id) }}" method="POST" style="display:none;">
                      @csrf
                      @method('DELETE')
                    </form>
                    <button type="button" class="btn btn-sm btn-danger delete-btn" data-id="{{ $rm->id }}">Hapus</button>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="6" class="text-center text-secondary">Belum ada rekam medis</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>

          {{-- Pagination --}}
          <div class="mt-3">
            {{ $rekamMedis->links() }}
          </div>

        </div>
      </div>
    </div>
  </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');

        Swal.fire({
            title: 'Apakah kamu yakin?',
            text: "Data rekam medis ini akan dihapus!",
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
