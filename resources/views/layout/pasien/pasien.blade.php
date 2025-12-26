<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Pasien</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: #ffffff;
            border-right: 1px solid #eaeaea;
            padding: 20px;
        }

        .sidebar-brand {
            font-weight: bold;
            font-size: 18px;
            color: #4e73df;
            margin-bottom: 25px;
        }

        .user-card {
            background: #f8f9fc;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 25px;
            text-align: center;
        }

        .user-card i {
            font-size: 32px;
            color: #4e73df;
        }

        .user-card .name {
            font-weight: 600;
            margin-top: 8px;
        }

        .nav-link {
            color: #333;
            border-radius: 10px;
            padding: 10px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }

        .nav-link i {
            width: 18px;
            text-align: center;
        }

        .nav-link:hover {
            background: #eef2ff;
            color: #4e73df;
        }

        .nav-link.active {
            background: #4e73df;
            color: #fff;
        }

        .logout-btn {
            color: #dc3545;
        }

        .logout-btn:hover {
            background: #ffe5e5;
            color: #dc3545;
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 25px;
        }

        /* ALERT */
        .alert-wrapper {
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #eaeaea;
            }
        }

        .user-card {
            transition: 0.3s;
        }

        .user-card:hover {
            background: #e9ecff;
            cursor: pointer;
        }

    </style>
</head>
<body>

<div class="wrapper">

    {{-- SIDEBAR --}}
    <aside class="sidebar">

        <div class="sidebar-brand">
            🩺 Klinik Sehat
        </div>

        {{-- USER CARD --}}
        <a href="{{ route('pasien.profil') }}" class="text-decoration-none text-dark">
            <div class="user-card">
                <i class="fas fa-user-circle"></i>
                <div class="name">{{ auth()->user()->name }}</div>
                <span class="badge bg-success mt-1">Pasien</span>
            </div>
        </a>


        {{-- MENU --}}
        <ul class="nav flex-column gap-1">

            <li class="nav-item">
                <a href="{{ route('pasien.dashboard') }}"
                   class="nav-link {{ request()->routeIs('pasien.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-house"></i>
                    Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('pasien.janji-temu.index') }}"
                   class="nav-link {{ request()->routeIs('pasien.janji-temu.*') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check"></i>
                    Janji Temu
                </a>
            </li>

            <li class="nav-item mt-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="nav-link logout-btn border-0 bg-transparent w-100 text-start">
                        <i class="fas fa-right-from-bracket"></i>
                        Logout
                    </button>
                </form>
            </li>

        </ul>
    </aside>

    {{-- CONTENT --}}
    <main class="content">

        {{-- ALERT --}}
        <div class="alert-wrapper">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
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
