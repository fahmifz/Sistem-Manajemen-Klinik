<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') | Sistem</title>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
    <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>

    <!-- Main CSS -->
    <link id="pagestyle" href="{{ asset('assets/css/soft-ui-dashboard.css') }}" rel="stylesheet" />
</head>

<body class="g-sidenav-show bg-gray-100">

    {{-- Sidebar --}}
    @include('layout.admin.sidebar')

    {{-- Konten --}}
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        @yield('content')
    </main>

    <!-- Core JS -->
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/soft-ui-dashboard.min.js') }}"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- Switch Alert --}}
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('message'))
            const type = "{{ session('alert-type', 'info') }}";
            const message = "{{ session('message') }}";

            switch(type) {
                case 'success':
                    Swal.fire({
                        icon: 'success',
                        title: 'Sukses!',
                        text: message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    break;

                case 'error':
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: message,
                        timer: 3000,
                        showConfirmButton: true
                    });
                    break;

                case 'warning':
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan!',
                        text: message,
                        timer: 3000,
                        showConfirmButton: true
                    });
                    break;

                default:
                    Swal.fire({
                        icon: 'info',
                        title: 'Info',
                        text: message,
                        timer: 2000,
                        showConfirmButton: false
                    });
            }
        @endif
    });
    </script>

    @stack('scripts')
</body>
</html>
