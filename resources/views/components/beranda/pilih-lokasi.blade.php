{{--
    Pilihan lokasi cuaca: Kabupaten -> Kecamatan -> Desa, plus tombol "Pakai lokasi saya".
    Tanpa JavaScript, pengunjung tetap bisa memilih desa langsung lalu menekan "Tampilkan".
    Logika pengisian dropdown ada di resources/js/pilih-lokasi.js.
--}}
@props(['wilayah' => null, 'daftarWilayah'])

@php
    $kabupaten = $daftarWilayah->unique('adm2')->pluck('kabupaten', 'adm2')->sort();
    $kecamatan = $daftarWilayah->unique('adm3')->sortBy('kecamatan');
    $kelas = 'w-full bg-blue-900/50 border border-blue-700 text-white text-sm rounded-lg p-2 focus:ring-bmkg-orange focus:border-bmkg-orange';
@endphp

<form method="GET" action="{{ route('home') }}" data-pilih-lokasi class="mt-6 pt-5 border-t border-blue-800/60">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
        <span class="text-xs font-bold tracking-widest text-blue-300">PILIH LOKASI</span>
        <button type="button" data-lokasi-saya data-url="{{ route('lokasi.terdekat') }}" hidden
                class="text-xs font-bold text-bmkg-orange hover:text-white flex items-center gap-1 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2v3m0 14v3M2 12h3m14 0h3M12 8a4 4 0 100 8 4 4 0 000-8z"></path></svg>
            <span data-label>Pakai lokasi saya</span>
        </button>
    </div>

    @if (session('lokasi_pesan'))
        <p class="text-xs text-yellow-300 mb-3">{{ session('lokasi_pesan') }}</p>
    @endif
    <p class="text-xs text-yellow-300 mb-3" data-lokasi-error hidden></p>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        <label class="block">
            <span class="sr-only">Kabupaten</span>
            <select data-kabupaten class="{{ $kelas }}" hidden>
                @foreach ($kabupaten as $adm2 => $nama)
                    <option value="{{ $adm2 }}" @selected($wilayah?->adm2 === $adm2)>{{ $nama }}</option>
                @endforeach
            </select>
        </label>
        <label class="block">
            <span class="sr-only">Kecamatan</span>
            <select data-kecamatan class="{{ $kelas }}" hidden>
                @foreach ($kecamatan as $kec)
                    <option value="{{ $kec->adm3 }}" data-adm2="{{ $kec->adm2 }}" @selected($wilayah?->adm3 === $kec->adm3)>{{ $kec->kecamatan }}</option>
                @endforeach
            </select>
        </label>
        <label class="block sm:col-span-1">
            <span class="sr-only">Desa/Kelurahan</span>
            <select name="wilayah" data-desa class="{{ $kelas }}">
                @foreach ($daftarWilayah->groupBy('adm3') as $desaList)
                    <optgroup label="{{ $desaList->first()->kabupaten }} - {{ $desaList->first()->kecamatan }}" data-adm3="{{ $desaList->first()->adm3 }}">
                        @foreach ($desaList as $desa)
                            <option value="{{ $desa->adm4 }}" data-adm3="{{ $desa->adm3 }}" @selected($wilayah?->adm4 === $desa->adm4)>{{ $desa->desa }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </label>
    </div>

    <noscript>
        <button type="submit" class="mt-3 bg-bmkg-orange text-white text-sm font-bold py-2 px-4 rounded-lg">Tampilkan</button>
    </noscript>
</form>
