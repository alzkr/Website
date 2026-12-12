{{-- Kartu cuaca terkini dari API BMKG (BmkgService::presentWeather) --}}
@props(['cuaca', 'wilayah' => null, 'daftarWilayah' => collect()])

<div class="lg:col-span-2 bg-bmkg-blue text-white rounded-2xl p-6 shadow-xl relative overflow-hidden">
    <div class="absolute top-0 right-0 -mt-10 -mr-10 opacity-5">
        <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16z"/></svg>
    </div>

    <div class="relative z-10">
        <h2 class="text-xs font-bold tracking-widest text-blue-300 mb-1">KONDISI TERKINI</h2>
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mt-2 gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <svg class="w-6 h-6 text-bmkg-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    @if ($wilayah)
                        <h3 class="text-3xl font-bold">{{ $wilayah->desa }}</h3>
                    @else
                        <h3 class="text-3xl font-bold">{{ $cuaca['desa'] ?? $cuaca['lokasi'] ?? 'Lokasi Tidak Diketahui' }}</h3>
                    @endif
                </div>
                @if ($wilayah)
                    <p class="text-sm text-blue-200 mt-1 ml-8">Kec. {{ $wilayah->kecamatan }}, {{ $wilayah->kabupaten }} - Hari Ini</p>
                @else
                    <p class="text-sm text-blue-200 mt-1 ml-8">{{ $cuaca['lokasi'] ?? '' }}, {{ $cuaca['provinsi'] ?? 'Indonesia' }} - Hari Ini</p>
                @endif
            </div>
            <div class="flex items-center gap-4 bg-blue-900/30 p-3 rounded-xl border border-blue-700/50">
                <svg class="w-14 h-14 text-yellow-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3v2m0 14v2m9-9h-2M5 12H3m14.071-7.071l-1.414 1.414M6.343 17.657l-1.414 1.414m12.728 0l-1.414-1.414M6.343 6.343L4.929 4.929M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
                <div>
                    <!-- Menampilkan Angka Suhu -->
                    <div class="text-4xl font-extrabold leading-none">{{ $cuaca['suhu'] ?? '--' }}&deg;</div>
                    <!-- Menampilkan Kondisi Cuaca -->
                    <div class="text-sm font-medium text-blue-200 mt-1 capitalize">{{ $cuaca['kondisi'] ?? 'Tidak diketahui' }}</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
            <div class="bg-blue-900/40 rounded-xl p-3 border border-blue-800/50 hover:bg-blue-800/50 transition">
                <div class="text-xs text-blue-300 mb-1 flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg> Kelembapan</div>
                <!-- Menampilkan Kelembapan -->
                <div class="text-xl font-bold">{{ $cuaca['kelembapan'] ?? '--' }}%</div>
            </div>
            <div class="bg-blue-900/40 rounded-xl p-3 border border-blue-800/50 hover:bg-blue-800/50 transition">
                <div class="text-xs text-blue-300 mb-1 flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg> Angin</div>
                <!-- Menampilkan Kecepatan Angin (m/s / km/h sesuaikan satuan) -->
                <div class="text-xl font-bold">{{ $cuaca['angin'] ?? '--' }} km/jam</div>
            </div>
            <div class="bg-blue-900/40 rounded-xl p-3 border border-blue-800/50 hover:bg-blue-800/50 transition">
                <div class="text-xs text-blue-300 mb-1 flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> Jarak Pandang</div>
                <!-- Menampilkan Jarak Pandang -->
                <div class="text-xl font-bold">{{ $cuaca['jarak_pandang'] ?? '--' }}</div>
            </div>

        </div>

        @if ($daftarWilayah->isNotEmpty())
            <x-beranda.pilih-lokasi :wilayah="$wilayah" :daftar-wilayah="$daftarWilayah" />
        @endif
    </div>
</div>
