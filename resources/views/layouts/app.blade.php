<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMKG SUMBA - @yield('title', 'Beranda')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        bmkg: {
                            blue: '#112F5C', // Warna Biru Gelap
                            orange: '#FF8A00', // Warna Oranye BMKG
                            light: '#F8FAFC', // Latar Belakang Abu-abu sangat terang
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'], // Font yang mirip dengan desain Anda
                    }
                }
            }
        }
    </script>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-bmkg-light font-sans text-gray-800 antialiased">

    <header class="bg-bmkg-blue text-white w-full sticky top-0 z-50 shadow-md">
        <div class="border-b border-blue-800/50">
            <div class="container mx-auto px-4 py-3 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="bg-bmkg-orange p-2 rounded-lg">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold leading-none tracking-wide">BMKG SUMBA</h1>
                        <p class="text-xs text-blue-200">NUSA TENGGARA TIMUR</p>
                    </div>
                </div>

                <div class="hidden md:block w-1/3">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" class="bg-blue-900/50 border border-blue-700 text-white text-sm rounded-lg focus:ring-bmkg-orange focus:border-bmkg-orange block w-full pl-10 p-2 placeholder-blue-300" placeholder="Cari kota, wilayah, atau informasi cuaca...">
                    </div>
                </div>

                <div class="hidden lg:flex items-center text-sm font-medium gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>02 Jul 2026 - 14:30 WITA</span> </div>
            </div>
        </div>

        <div class="container mx-auto px-4">
            <nav class="flex space-x-8 text-sm font-bold tracking-wide">
                <a href="#" class="py-4 text-bmkg-orange border-b-2 border-bmkg-orange">BERANDA</a>
                <a href="#" class="py-4 hover:text-bmkg-orange transition-colors">CUACA</a>
                <a href="#" class="py-4 hover:text-bmkg-orange transition-colors">IKLIM</a>
                <a href="#" class="py-4 hover:text-bmkg-orange transition-colors">GEMPA BUMI</a>
                <a href="#" class="py-4 hover:text-bmkg-orange transition-colors">INASIAM</a>
                <a href="#" class="py-4 hover:text-bmkg-orange transition-colors">PUBLIKASI</a>
                <a href="#" class="py-4 hover:text-bmkg-orange transition-colors">TENTANG KAMI</a>
            </nav>
        </div>
    </header>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="bg-bmkg-blue text-white pt-12 pb-6 mt-16 border-t-4 border-bmkg-orange">
        <div class="container mx-auto px-4">
            <div class="text-center text-sm text-blue-300">
                <p>&copy; 2026 BMKG - Badan Meteorologi, Klimatologi, dan Geofisika.</p>
            </div>
        </div>
    </footer>

</body>
</html>