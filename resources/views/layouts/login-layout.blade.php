<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="icon" type="image/png" href="/img/kai-logo.jpg">
</head>

<body class="bg-gray-50">
<div class="min-h-screen flex">

    <!-- SIDEBAR KIRI (shared oleh semua page) -->
    <div class="hidden lg:block lg:w-1/2 relative">
        <div class="absolute inset-0 flex items-center justify-center bg-white">
            <img src="/img/kai-logo.jpg" alt="Logo KAI" class="max-w-xs">
        </div>
    </div>

    <!-- CONTENT KANAN -->
    <div class="w-full lg:w-1/2 bg-white flex items-center justify-center p-8 sm:p-12 lg:p-20">
        <div class="w-full max-w-md">

            {{-- Konten dari child view --}}
            @yield('content')

        </div>
    </div>

</div>
</body>
</html>
