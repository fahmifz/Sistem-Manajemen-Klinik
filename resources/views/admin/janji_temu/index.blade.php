@extends('layout.admin.app')

@section('title', 'Data Janji Temu')

@section('content')
<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Data Janji Temu</h5>
                        <p class="text-sm mb-0 text-secondary">Kelola janji temu pasien</p>
                    </div>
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
                                placeholder="Cari pasien, dokter, tanggal atau keluhan..."
                                value="{{ request('search') }}">
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr class="text-center">
                                    <th>No</th>
                                    <th>Pasien</th>
                                    <th>Dokter</th>
                                    <th>Tanggal</th>
                                    <th>Jam</th>
                                    <th>Keluhan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($janjiTemus as $jt)
                                <tr class="text-center">
                                    <td>{{ $loop->iteration + ($janjiTemus->currentPage()-1) * $janjiTemus->perPage() }}</td>
                                    <td>{{ $jt->pasien->user->name }}</td>
                                    <td>{{ $jt->dokter->user->name }}</td>
                                    <td>{{ \Carbon\Carbon::parse($jt->tanggal)->format('d-m-Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($jt->jam)->format('H:i') }}</td>
                                    <td>{{ $jt->keluhan }}</td>
                                    <td class="text-capitalize">
                                        @if($jt->status == 'menunggu')
                                            <span class="badge bg-warning">Menunggu</span>
                                        @elseif($jt->status == 'disetujui')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($jt->status == 'selesai')
                                            <span class="badge bg-primary">Selesai</span>
                                        @else
                                            <span class="badge bg-danger">Batal</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-1 flex-wrap mt-3">

                                            {{-- Setujui --}}
                                            @if($jt->status == 'menunggu')
                                            <form action="{{ route('admin.janji-temu.setujui', $jt->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button class="btn btn-success btn-sm">Setujui</button>
                                            </form>

                                            {{-- Batal --}}
                                            <form action="{{ route('admin.janji-temu.batal', $jt->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button class="btn btn-danger btn-sm">Batal</button>
                                            </form>
                                            @endif

                                            {{-- Tombol Hapus --}}
                                            <form id="delete-form-{{ $jt->id }}" action="{{ route('admin.janji-temu.destroy', $jt->id) }}" method="POST" style="display:none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                            <button type="button" class="btn btn-dark btn-sm delete-btn" data-id="{{ $jt->id }}">
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-secondary text-sm">
                                        Data janji temu belum tersedia
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- PAGINATION --}}
                    <div class="mt-3">
                        {{ $janjiTemus->links() }}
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
    // Konfirmasi hapus
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;

            Swal.fire({
                title: 'Apakah kamu yakin?',
                text: "Data janji temu akan dihapus!",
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

    // Alert hasil hapus / error
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            timer: 2000,
            showConfirmButton: false
        });
    @endif

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session("error") }}',
            showConfirmButton: true
        });
    @endif
</script>
@endpush
