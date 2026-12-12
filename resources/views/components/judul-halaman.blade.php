{{-- Pita judul di atas halaman dalam (berita, buletin, tentang kami) --}}
@props(['judul', 'subjudul' => null])

<div class="bg-bmkg-blue text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        {{ $slot }}
        <h1 class="text-3xl md:text-4xl font-bold">{{ $judul }}</h1>
        @if ($subjudul)
            <p class="text-blue-200 mt-2">{{ $subjudul }}</p>
        @endif
    </div>
</div>
