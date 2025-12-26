@extends('layout.admin.app')

@section('title', 'Data Pasien')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Data Pasien</h5>
                        <p class="text-sm mb-0 text-secondary">Kelola data pasien</p>
                    </div>
                    <a href="{{ route('admin.pasien.create') }}" class="btn btn-primary btn-sm">
                        + Tambah Pasien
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
                            <input type="text" name="search" class="form-control"
                                   placeholder="Cari nama / NIK pasien..."
                                   value="{{ request('search') }}">
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr class="text-center">
                                    <th class="text-xs font-weight-bolder">No</th>
                                    <th class="text-xs font-weight-bolder">Nama</th>
                                    <th class="text-xs font-weight-bolder">NIK</th>
                                    <th class="text-xs font-weight-bolder">Jenis Kelamin</th>
                                    <th class="text-xs font-weight-bolder">Tanggal Lahir</th>
                                    <th class="text-xs font-weight-bolder">No HP</th>
                                    <th class="text-xs font-weight-bolder text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pasiens as $pasien)
                                <tr class="text-center">
                                    <td class="text-sm">{{ $loop->iteration }}</td>
                                    <td class="text-sm">{{ $pasien->user->name }}</td>
                                    <td class="text-sm">{{ $pasien->nik }}</td>
                                    <td class="text-sm">
                                        {{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                                    </td>
                                    <td class="text-sm">
                                        {{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('d-m-Y') }}
                                    </td>
                                    <td class="text-sm">{{ $pasien->no_hp }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('admin.pasien.edit', $pasien->id) }}"
                                           class="btn btn-warning btn-sm">Edit</a>

                                        {{-- Form delete tersembunyi --}}
                                        <form id="delete-form-{{ $pasien->id }}" action="{{ route('admin.pasien.destroy', $pasien->id) }}"
                                              method="POST" style="display:none;">
                                            @csrf
                                            @method('DELETE')
                                        </form>

                                        <button class="btn btn-danger btn-sm delete-btn" data-id="{{ $pasien->id }}">
                                            Hapus
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-secondary text-sm">
                                        Data pasien belum tersedia
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    <div class="mt-3">
                        {{-- {{ $pasiens->withQueryString()->links() }} --}}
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
            text: "Data pasien akan dihapus!",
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
