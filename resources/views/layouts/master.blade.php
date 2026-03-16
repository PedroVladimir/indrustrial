<!DOCTYPE html>
<html lang="es" data-theme="light">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Wowdash - Bootstrap 5 Admin Dashboard HTML Template</title>
        <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.png') }}" sizes="16x16">

        <!-- CSS Libraries -->
        <link rel="stylesheet" href="{{ asset('assets/css/lib/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/lib/apexcharts.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/lib/dataTables.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/lib/flatpickr.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/lib/full-calendar.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/lib/magnific-popup.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/lib/slick.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/lib/prism.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/lib/file-upload.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/lib/audioplayer.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" media="print" onload="this.media='all'">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
        <!-- Remix Icon (Opcional, solo si lo usas) -->
        <link rel="stylesheet" href="{{ asset('assets/css/remixicon.css') }}">
      </head>
<body>

    @include('partials.navbar')

    <main class="container">
        @yield('content')
    </main>

    <!-- Scripts -->
    @include('partials.scripts')
    @stack('js')
</body>
</html>
