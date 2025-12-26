@extends('layout.pasien.pasien')

@section('title', 'Profil Saya')

@section('content')
<div class="row justify-content-center">

    <div class="col-md-6 col-lg-5">

        <div class="card shadow-sm border-0">
            <div class="card-body text-center p-4">

                {{-- FOTO / AVATAR --}}
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=4e73df&color=fff&size=150"
                     class="rounded-circle mb-3 shadow">

                <h4 class="mb-0">{{ auth()->user()->name }}</h4>
                <p class="text-muted small mb-2">{{ auth()->user()->email }}</p>

                <span class="badge bg-success px-3 py-1 mb-3">Pasien</span>

                <hr>

                {{-- INFO --}}
                <div class="text-start">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Nama</span>
                        <span class="fw-semibold">{{ auth()->user()->name }}</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Email</span>
                        <span class="fw-semibold">{{ auth()->user()->email }}</span>
                    </div>

                </div>

            </div>
        </div>

    </div>

</div>
@endsection
