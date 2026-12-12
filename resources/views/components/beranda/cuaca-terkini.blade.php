{{-- Kartu cuaca terkini dari API BMKG (BmkgService::presentWeather) --}}
@props(['cuaca', 'wilayah' => null, 'daftarWilayah' => collect()])

@php
    $waktu = $cuaca['waktu'] ? \Carbon\Carbon::parse($cuaca['waktu']) : null;
    $tile = 'bg-blue-900/40 rounded-xl p-3 border border-blue-800/50';
    $judulTile = 'text-xs text-blue-300 mb-1 flex items-center gap-1';
@endphp

<div class="lg:col-span-2 bg-bmkg-blue text-white rounded-2xl p-6 shadow-xl relative overflow-hidden">
    <div class="absolute top-0 right-0 -mt-10 -mr-10 opacity-5">
        <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16z"/></svg>
    </div>

    <div class="relative z-10">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-1">
            <h2 class="text-xs font-bold tracking-widest text-blue-300">KONDISI TERKINI</h2>
            @if ($waktu)
                <span class="text-xs text-blue-300">Diperbarui {{ $waktu->translatedFormat('d M Y, H.i') }} WITA</span>
            @endif
        </div>

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mt-2 gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <svg class="w-6 h-6 text-bmkg-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    <h3 class="text-3xl font-bold">{{ $wilayah?->desa ?? $cuaca['desa'] ?? $cuaca['lokasi'] ?? 'Lokasi Tidak Diketahui' }}</h3>
                </div>
                <p class="text-sm text-blue-200 mt-1 ml-8">
                    @if ($wilayah)
                        Kec. {{ $wilayah->kecamatan }}, {{ $wilayah->kabupaten }}
                    @else
                        {{ $cuaca['lokasi'] ?? '' }}, {{ $cuaca['provinsi'] ?? 'Indonesia' }}
                    @endif
                </p>
            </div>
            <div class="flex items-center gap-4 bg-blue-900/30 p-3 rounded-xl border border-blue-700/50">
                @if ($cuaca['ikon'])
                    <img src="{{ $cuaca['ikon'] }}" alt="" class="w-14 h-14">
                @else
                    <svg class="w-14 h-14 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                @endif
                <div>
                    <div class="text-4xl font-extrabold leading-none">{{ $cuaca['suhu'] ?? '--' }}&deg;C</div>
                    <div class="text-sm font-medium text-blue-200 mt-1">{{ $cuaca['kondisi'] ?? 'Tidak diketahui' }}</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 {{ $cuaca['jarak_pandang'] ? 'md:grid-cols-4' : 'md:grid-cols-3' }} gap-4 mt-8">
            <div class="{{ $tile }}">
                <div class="{{ $judulTile }}"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3c-3 4.5-6 7.5-6 11a6 6 0 0012 0c0-3.5-3-6.5-6-11z"></path></svg> Kelembapan</div>
                <div class="text-xl font-bold">{{ $cuaca['kelembapan'] ?? '--' }}%</div>
            </div>
            <div class="{{ $tile }}">
                <div class="{{ $judulTile }}"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg> Angin</div>
                <div class="text-xl font-bold">{{ $cuaca['angin_kt'] ?? '--' }} knot</div>
                @if ($cuaca['arah_angin'])
                    <div class="text-xs text-blue-200">dari {{ \App\Services\BmkgService::arahAngin($cuaca['arah_angin']) }}</div>
                @endif
            </div>
            <div class="{{ $tile }}">
                <div class="{{ $judulTile }}"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg> Tutupan Awan</div>
                <div class="text-xl font-bold">{{ $cuaca['tutupan_awan'] ?? '--' }}%</div>
            </div>
            @if ($cuaca['jarak_pandang'])
                <div class="{{ $tile }}">
                    <div class="{{ $judulTile }}"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> Jarak Pandang</div>
                    <div class="text-xl font-bold">{{ $cuaca['jarak_pandang'] }}</div>
                </div>
            @endif
        </div>

        @if ($daftarWilayah->isNotEmpty())
            <x-beranda.pilih-lokasi :wilayah="$wilayah" :daftar-wilayah="$daftarWilayah" />
        @endif
    </div>
</div>
