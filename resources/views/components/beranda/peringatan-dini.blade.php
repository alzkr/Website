{{--
    Peringatan dini cuaca dari nowcasting BMKG (BmkgService::peringatanDini).
    Hanya tampil bila ada peringatan NTT aktif yang menyebut wilayah Sumba.
--}}
@props(['peringatan' => []])

@foreach ($peringatan as $p)
    <details class="bg-red-600 text-white rounded-lg mb-6 shadow-md group" @if ($loop->first) open @endif>
        <summary class="p-3 flex items-center gap-2 text-sm font-bold cursor-pointer list-none">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <span class="flex-1">{{ strtoupper($p['judul']) }}</span>
            @if ($p['berakhir'])
                <span class="font-normal text-xs hidden md:inline">berlaku s.d. {{ substr($p['berakhir'], 11, 5) }} {{ $p['zona'] }}</span>
            @endif
            <svg class="w-4 h-4 shrink-0 transition group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
        </summary>
        <div class="px-4 pb-4 text-sm leading-relaxed border-t border-white/20 pt-3">
            <p class="whitespace-pre-line">{{ $p['isi'] }}</p>
            <div class="flex flex-wrap gap-4 mt-3 text-xs font-bold">
                @if ($p['infografis'])
                    <a href="{{ $p['infografis'] }}" target="_blank" rel="noopener" class="underline hover:text-yellow-200">Lihat infografis</a>
                @endif
                <a href="https://nowcasting.bmkg.go.id" target="_blank" rel="noopener" class="underline hover:text-yellow-200">nowcasting.bmkg.go.id</a>
            </div>
        </div>
    </details>
@endforeach
