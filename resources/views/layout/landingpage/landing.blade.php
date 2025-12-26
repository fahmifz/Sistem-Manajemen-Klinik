<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Sistem Manajemen Klinik')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- ======= CSS ======= -->
    <link href="{{ asset('asset/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">
    <link href="{{ asset('asset/css/main.css') }}" rel="stylesheet">
</head>

<body class="index-page">

    {{-- NAVBAR --}}
    @include('layout.landingpage.Navbar')

    {{-- KONTEN HALAMAN --}}
    <main class="main">
        @yield('content')
    </main>

    {{-- FOOTER (NANTI BOLEH DIPISAH JUGA) --}}
    <footer id="footer" class="footer">
        <div class="container text-center">
            <p>© {{ date('Y') }} <strong>Sistem Manajemen Klinik</strong></p>
        </div>
    </footer>

    <!-- ======= JS ======= -->
    <script src="{{ asset('asset/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('asset/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('asset/vendor/glightbox/js/glightbox.min.js') }}"></script>
    <script src="{{ asset('asset/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('asset/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('asset/js/main.js') }}"></script>

</body>
</html>
