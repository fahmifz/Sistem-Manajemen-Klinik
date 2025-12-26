<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Dokter</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body { background: #f5f7fb; }
        .sidebar { width: 220px; min-height: 100vh; background: #ffffff; border-right: 1px solid #eaeaea; }
        .sidebar a { color: #333; text-decoration: none; }
        .sidebar a.active, .sidebar a:hover { background: #1cc88a; color: white; border-radius: 8px; }
        .content { flex: 1; }
        .badge-status { font-size: 0.9rem; }
    </style>
</head>
<body>
<div class="d-flex">

    {{-- Sidebar --}}
    <aside class="sidebar p-3">
        <h5 class="fw-bold text-success mb-4">🩺 Klinik Sehat</h5>
        <div class="mb-4 text-muted small">
            👨‍⚕️ {{ auth()->user()->name }}<br>
            <span class="badge bg-success">Dokter</span>
        </div>

        <ul class="nav flex-column gap-1">
            <li class="nav-item">
                <a href="{{ route('dokter.dashboard') }}"
                   class="nav-link px-3 py-2 {{ request()->routeIs('dokter.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('dokter.janji-temu.index') }}"
                   class="nav-link px-3 py-2 {{ request()->routeIs('dokter.janji-temu.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check me-2"></i> Janji Pasien
                </a>
            </li>

            {{-- <li class="nav-item">
                <a href="{{ route('dokter.rekam-medis.index') }}"
                class="nav-link px-3 py-2 {{ request()->routeIs('dokter.rekam-medis.*') ? 'active' : '' }}">
                    <i class="fas fa-notes-medical me-2"></i> Rekam Medis
                </a>
            </li> --}}


            <li class="nav-item mt-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="nav-link px-3 py-2 text-danger border-0 bg-transparent w-100 text-start">
                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                    </button>
                </form>
            </li>
            
        </ul>
    </aside>

    {{-- Content --}}
    <main class="content p-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>
</div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Sukses!',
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
                timer: 2000,
                showConfirmButton: false
            });
        @endif
    </script>
</body>
</html>
