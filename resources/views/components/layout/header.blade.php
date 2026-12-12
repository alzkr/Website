@php
    // Menu utama: [label, url, pola nama route yang membuat menu ini aktif, tautan luar?]
    $menu = [
        ['BERANDA', route('home'), 'home', false],
        ['CUACA', route('home').'#cuaca', null, false],
        ['INASIAM', 'https://inasiam.bmkg.go.id', null, true],   // cuaca penerbangan BMKG
        ['PUBLIKASI', route('berita.index'), ['berita.*', 'buletin.*'], false],
        ['TENTANG KAMI', route('tentang'), 'tentang', false],
    ];
@endphp

<header class="bg-bmkg-blue text-white w-full sticky top-0 z-50 shadow-md">
    <div class="border-b border-blue-800/50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="bg-bmkg-orange p-2 rounded-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                </div>
                <div>
                    <div class="text-xl font-bold leading-none tracking-wide">BMKG SUMBA</div>
                    <p class="text-xs text-blue-200">NUSA TENGGARA TIMUR</p>
                </div>
            </a>

            <form action="{{ route('berita.index') }}" method="GET" role="search" class="hidden md:block w-1/3">
                <label class="relative block">
                    <span class="sr-only">Cari berita</span>
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="search" name="cari" value="{{ request()->routeIs('berita.index') ? request('cari') : '' }}"
                           class="bg-blue-900/50 border border-blue-700 text-white text-sm rounded-lg focus:ring-bmkg-orange focus:border-bmkg-orange block w-full pl-10 p-2 placeholder-blue-300"
                           placeholder="Cari berita...">
                </label>
            </form>

            <div class="hidden lg:flex items-center text-sm font-medium gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span>{{ now('Asia/Makassar')->translatedFormat('d M Y - H:i') }} WITA</span>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4">
        <nav class="flex gap-8 text-sm font-bold tracking-wide overflow-x-auto whitespace-nowrap">
            @foreach ($menu as [$label, $url, $pola, $luar])
                @php $aktif = $pola && request()->routeIs(...(array) $pola); @endphp
                <a href="{{ $url }}" @if ($aktif) aria-current="page" @endif @if ($luar) target="_blank" rel="noopener" @endif
                   class="py-4 border-b-2 transition-colors {{ $aktif ? 'text-bmkg-orange border-bmkg-orange' : 'border-transparent hover:text-bmkg-orange' }}">{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</header>
