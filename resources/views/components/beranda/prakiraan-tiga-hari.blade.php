{{-- Prakiraan cuaca 3 hari + per 3 jam untuk desa terpilih (BmkgService::prakiraan) --}}
@props(['prakiraan' => null, 'wilayah' => null])

@php
    $zona = \App\Services\BmkgService::ZONA_WAKTU;
    $hariIni = now($zona)->toDateString();
    $namaHari = fn (string $tanggal) => match ($tanggal) {
        $hariIni => 'Hari ini',
        now($zona)->addDay()->toDateString() => 'Besok',
        default => \Carbon\Carbon::parse($tanggal)->translatedFormat('l'),
    };
@endphp

<div class="bg-bmkg-blue text-white rounded-2xl p-6 shadow-xl flex flex-col border border-blue-900/50">
    <h2 class="text-xs font-bold tracking-widest text-blue-300 mb-1">PRAKIRAAN CUACA</h2>
    <p class="text-xs text-blue-400 mb-4 border-b border-blue-800 pb-3">{{ $wilayah?->desa ?? 'Lokasi bawaan' }}</p>

    @if (! $prakiraan)
        <div class="flex-1 flex items-center justify-center text-sm text-blue-300 text-center py-8">
            Prakiraan belum dapat dimuat.<br>Silakan coba beberapa saat lagi.
        </div>
    @else
        <div class="space-y-1">
            @foreach ($prakiraan['harian'] as $hari)
                <div class="flex justify-between items-center gap-2 py-2 border-b border-blue-800/30 last:border-0">
                    <div class="w-20">
                        <div class="font-bold text-sm">{{ $namaHari($hari['tanggal']) }}</div>
                        <div class="text-[11px] text-blue-300">{{ \Carbon\Carbon::parse($hari['tanggal'])->translatedFormat('d M') }}</div>
                    </div>
                    <div class="flex items-center gap-2 flex-1 min-w-0">
                        @if ($hari['ikon'])
                            <img src="{{ $hari['ikon'] }}" alt="" class="w-8 h-8 shrink-0">
                        @endif
                        <span class="text-xs text-blue-100 truncate">{{ $hari['kondisi'] }}</span>
                    </div>
                    <div class="text-sm font-bold whitespace-nowrap">{{ $hari['suhu_min'] }}&deg; / {{ $hari['suhu_maks'] }}&deg;</div>
                </div>
            @endforeach
        </div>

        @if ($prakiraan['per3jam'])
            <h3 class="text-[11px] font-bold tracking-widest text-blue-300 mt-5 mb-2">24 JAM KE DEPAN</h3>
            <div class="flex gap-2 overflow-x-auto pb-1">
                @foreach ($prakiraan['per3jam'] as $jam)
                    <div class="shrink-0 w-16 bg-blue-900/40 border border-blue-800/50 rounded-lg py-2 text-center" title="{{ $jam['kondisi'] }}">
                        <div class="text-[11px] text-blue-300">{{ substr($jam['waktu'], 11, 2) }}.00</div>
                        @if ($jam['ikon'])
                            <img src="{{ $jam['ikon'] }}" alt="{{ $jam['kondisi'] }}" class="w-8 h-8 mx-auto">
                        @endif
                        <div class="text-sm font-bold">{{ $jam['suhu'] }}&deg;</div>
                    </div>
                @endforeach
            </div>
        @endif
    @endif

    <div class="text-[11px] text-blue-400 mt-auto pt-4 text-center">
        Sumber: BMKG &middot; waktu dalam WITA
    </div>
</div>
