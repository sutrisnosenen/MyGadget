<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@yield('title', 'MyGadget — Katalog Gadget Impianmu')</title>
    <meta name="description" content="@yield('description', 'MyGadget adalah katalog digital untuk menemukan informasi harga, spesifikasi, dan ketersediaan HP serta laptop dalam satu tempat.')">
    <meta name="theme-color" content="#0b1f3b">

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/mygadget.css') }}">
</head>
<body>
    <a class="skip-link" href="#konten">Langsung ke konten</a>

    @include('partials.navbar')

    <main id="konten">
        @include('partials.flash')
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="{{ asset('js/mygadget.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
