<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Title dinamis --}}
    <title>@yield('title', 'CPFC Citadel')</title>

    {{-- CSRF TOKEN --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- FONT & ICONS --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- GLOBAL CSS KAMU --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    {{-- Custom head tambahan dari child --}}
    @yield('head')
</head>

<body>

    {{-- ===========================================
         WRAPPER KONTEN UTAMA
    ============================================ --}}
    <div id="app">
        @yield('content')
    </div>


    {{-- ===========================================
         SCRIPT GLOBAL
    ============================================ --}}

    {{-- Chart.js jika butuh --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- Script global X (bisa ditambah) --}}
    @yield('scripts')

</body>
</html>
