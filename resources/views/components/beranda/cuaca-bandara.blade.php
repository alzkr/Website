{{--
    Cuaca bandara di Sumba dari API BMKG (BmkgService::cuacaBandara): METAR, TAF, dan
    prakiraan per jam. Satu panel per bandara; tab dihidupkan oleh resources/js/tab.js.
--}}
@props(['bandara' => []])

@php
    $daftar = config('services.bmkg.bandara');
    $kotak = 'bg-gray-50 p-3 rounded-xl border border-gray-100 text-center flex flex-col items-center justify-center';
@endphp

<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100" data-tab-grup>
    <div class="flex flex-wrap justify-between items-center gap-3 mb-5">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-blue-50 text-blue-500 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
            </div>
            <h3 class="font-bold text-gray-900 text-sm uppercase tracking-wide">Cuaca Bandara</h3>
        </div>
        <div class="flex gap-2" role="tablist" data-tab-daftar hidden>
            @foreach ($daftar as $icao => $nama)
                <button type="button" role="tab" data-tab="{{ $icao }}"
                        class="px-4 py-1.5 rounded-full text-xs font-bold border transition aria-selected:bg-bmkg-blue aria-selected:text-white aria-selected:border-bmkg-blue border-gray-200 text-bmkg-blue hover:border-bmkg-blue">
                    {{ $icao }} &middot; {{ $nama }}
                </button>
            @endforeach
        </div>
    </div>

    @foreach ($daftar as $icao => $nama)
        @php $data = $bandara[$icao] ?? null; @endphp
        <section data-tab-panel="{{ $icao }}" class="[&:not(:first-of-type)]:mt-8" aria-label="Cuaca bandara {{ $icao }}">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <div class="font-bold text-gray-900">{{ $data['nama'] ?? $nama }}</div>
                    @if ($data['terkini']['waktu'] ?? null)
                        <p class="text-xs text-gray-500 mt-0.5">Data {{ \Carbon\Carbon::parse($data['terkini']['waktu'])->translatedFormat('d M Y, H.i') }} WITA</p>
                    @endif
                </div>
                <span class="text-2xl font-black text-bmkg-blue tracking-widest">{{ $icao }}</span>
            </div>

            @if (! $data)
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 text-center text-sm text-gray-500">
                    Data bandara belum dapat dimuat. Silakan coba beberapa saat lagi.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-4">
                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 font-mono text-sm text-gray-700">
                        <div class="text-[10px] font-bold text-gray-400 mb-2 font-sans tracking-widest uppercase">METAR terakhir</div>
                        <p class="leading-relaxed break-words">{{ $data['metar'] ?? 'Belum ada laporan METAR.' }}</p>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 font-mono text-sm text-gray-700">
                        <div class="text-[10px] font-bold text-gray-400 mb-2 font-sans tracking-widest uppercase">TAF</div>
                        <p class="leading-relaxed break-words">{{ $data['taf'] ?? 'Belum ada TAF.' }}</p>
                    </div>
                </div>

                @if ($t = $data['terkini'])
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
                        <div class="{{ $kotak }}">
                            @if ($t['ikon'])<img src="{{ $t['ikon'] }}" alt="" class="w-8 h-8">@endif
                            <div class="font-bold text-gray-800 text-sm">{{ $t['kondisi'] ?? '-' }}</div>
                            <div class="text-[10px] text-gray-400 mt-0.5">Cuaca</div>
                        </div>
                        <div class="{{ $kotak }}">
                            <div class="font-bold text-gray-800 text-sm">{{ $t['angin_kt'] ?? '-' }} knot</div>
                            <div class="text-xs text-gray-500">{{ $t['arah_angin'] }}</div>
                            <div class="text-[10px] text-gray-400 mt-0.5">Angin</div>
                        </div>
                        <div class="{{ $kotak }}">
                            <div class="font-bold text-gray-800 text-sm">{{ $t['jarak_pandang_km'] ?? '-' }} km</div>
                            <div class="text-[10px] text-gray-400 mt-0.5">Jarak Pandang</div>
                        </div>
                        <div class="{{ $kotak }}">
                            <div class="font-bold text-gray-800 text-sm">
                                {{ $t['suhu'] !== null ? $t['suhu'].'°C' : '-' }}@if ($t['tekanan']) &middot; {{ $t['tekanan'] }} hPa @endif
                            </div>
                            <div class="text-[10px] text-gray-400 mt-0.5">Suhu &middot; Tekanan</div>
                        </div>
                    </div>
                @endif

                @if ($data['berikutnya'])
                    <div class="text-[10px] font-bold text-gray-400 mb-2 tracking-widest uppercase">Prakiraan jam berikutnya</div>
                    <div class="flex gap-2 overflow-x-auto pb-1">
                        @foreach ($data['berikutnya'] as $j)
                            <div class="shrink-0 w-24 bg-gray-50 border border-gray-100 rounded-lg py-2 text-center" title="{{ $j['kondisi'] }}">
                                <div class="text-[11px] text-gray-500">{{ $j['jam'] }}</div>
                                @if ($j['ikon'])<img src="{{ $j['ikon'] }}" alt="{{ $j['kondisi'] }}" class="w-7 h-7 mx-auto">@endif
                                <div class="text-xs font-bold text-gray-800">{{ $j['angin_kt'] ?? '-' }} kt</div>
                                <div class="text-[10px] text-gray-500">{{ $j['jarak_pandang_km'] ?? '-' }} km</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif
        </section>
    @endforeach

    <p class="text-[11px] text-gray-400 mt-4">Sumber: BMKG (cuaca penerbangan). Informasi lengkap di <a href="https://inasiam.bmkg.go.id" target="_blank" rel="noopener" class="underline">inasiam.bmkg.go.id</a>.</p>
</div>
