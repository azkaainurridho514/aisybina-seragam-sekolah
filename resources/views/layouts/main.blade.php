<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $master->name }}</title>
    <meta name="description"
        content="Temukan berbagai pilihan seragam sekolah dari Aisybina untuk kebutuhan SD, SMP, SMA, seragam muslim, pramuka, dan olahraga.">
    <meta name="keywords"
        content="seragam sekolah, seragam SD, seragam SMP, seragam SMA, seragam muslim, seragam pramuka, Aisybina">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.aisybina-export.com/">
    <meta name="theme-color" content="#1b3a5c">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Aisybina Seragam Sekolah | Katalog">
    <meta property="og:description"
        content="Katalog seragam sekolah Aisybina untuk kebutuhan SD, SMP, SMA, muslim, pramuka, dan olahraga.">
    <meta property="og:url" content="https://www.aisybina-export.com/">
    <meta property="og:image" content="https://www.aisybina-export.com/assets/images/og-image.jpg">
    <meta property="og:site_name" content="Aisybina">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Aisybina Seragam Sekolah | Katalog">
    <meta name="twitter:description"
        content="Katalog seragam sekolah Aisybina untuk kebutuhan SD, SMP, SMA, muslim, pramuka, dan olahraga.">
    <meta name="twitter:image" content="https://www.aisybina-export.com/assets/images/og-image.jpg">

    @php
        $wa = preg_replace('/^0/', '62', preg_replace('/\D/', '', $master?->whatsapp ?? ''));
    @endphp
    <meta name="wa-number" content="{{ $wa }}">

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- AOS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">
    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="d-flex flex-column min-vh-100">

    <!-- Navbar -->
    @include('layouts.navbar')

    @yield('main')

    <!-- Fullscreen Image Preview Modal -->
    @include('layouts.modal')

    <!-- Footer -->
    @include('layouts.footer')


    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/cart.js') }}"></script>

    @stack('scripts')

    <script>
        AOS.init({
            duration: 500,
            once: true,
            offset: 60
        });
    </script>
</body>

</html>
