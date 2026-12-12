<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMKG SUMBA - @yield('title', 'Beranda')</title>

    {{-- Tailwind CSS dibangun lewat Vite (resources/css/app.css). Jalankan `npm run build` atau `npm run dev`. --}}
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-bmkg-light font-sans text-gray-800 antialiased">

    <x-layout.header />

    <main class="min-h-screen">
        @yield('content')
    </main>

    <x-layout.footer />

</body>
</html>
