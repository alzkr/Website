@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    {{-- 1. Peringatan dini cuaca ekstrem --}}
    <x-beranda.peringatan-dini :peringatan="$peringatanDini" />

    {{-- 2. Cuaca terkini dan prakiraan --}}
    <div id="cuaca" class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-12 scroll-mt-32">
        <x-beranda.cuaca-terkini :cuaca="$presentWeather" :wilayah="$wilayahTerpilih" :daftar-wilayah="$daftarWilayah" />
        <x-beranda.prakiraan-tiga-hari :prakiraan="$prakiraan" :wilayah="$wilayahTerpilih" />
    </div>

    {{-- 3. Publikasi: berita dan buletin --}}
    <div class="mb-16">
        <h2 class="text-2xl lg:text-3xl font-bold text-bmkg-blue text-center mb-10">Publikasi</h2>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            {{-- Kiri: artikel (2 kolom) --}}
            <div class="lg:col-span-2 flex flex-col gap-6">
                @if ($articles->isNotEmpty())
                    <x-beranda.artikel-utama :article="$articles->first()" />
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 h-full">
                    @foreach ($articles->slice(1, 2) as $article)
                        <x-beranda.kartu-artikel :article="$article" />
                    @endforeach
                </div>

                <div class="flex justify-center mt-4">
                    <a href="{{ route('berita.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-3 px-8 rounded-full transition shadow-md">
                        Lihat Semua Berita
                    </a>
                </div>
            </div>

            {{-- Kanan: buletin terbaru (1 kolom) --}}
            <div class="lg:col-span-1 flex flex-col h-full">
                <x-beranda.kartu-buletin :bulletin="$latestBulletin" />

                <div class="flex justify-center mt-6">
                    <a href="{{ route('buletin.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-3 px-8 rounded-full transition shadow-md">
                        Lihat Semua Buletin
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 4. Cuaca bandara --}}
    <div class="mb-16">
        <h2 class="text-2xl font-bold text-bmkg-blue mb-6">Dasbor Data Realtime</h2>
        <x-beranda.cuaca-bandara :bandara="$bandara" />
    </div>

    {{-- 5. Layanan informasi --}}
    <x-beranda.layanan-informasi />

</div>
@endsection
