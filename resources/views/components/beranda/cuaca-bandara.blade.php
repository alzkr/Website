{{-- Cuaca bandara / METAR (masih statis, lihat Tahap 4) --}}
<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between hover:shadow-md transition">
    <div class="flex justify-between items-start mb-4">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-blue-50 text-blue-500 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
            </div>
            <div>
                <h3 class="font-bold text-gray-900 text-sm uppercase tracking-wide">Cuaca Bandara</h3>
                <p class="text-xs text-gray-500 mt-0.5">Update: 02 Jul 2026 14:00 UTC</p>
            </div>
        </div>
        <span class="text-2xl font-black text-bmkg-blue tracking-widest">WRKL</span>
    </div>

    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 mb-4 font-mono text-sm text-gray-700 tracking-tight relative overflow-hidden">
        <div class="text-[10px] font-bold text-gray-400 mb-2 font-sans tracking-widest uppercase">Laporan Metar</div>
        <p class="leading-relaxed">METAR WRKL 021400Z 12008KT 9999 FEW025 31/24 Q1010 NOSIG</p>
    </div>

    <div class="grid grid-cols-3 gap-3 mb-5">
        <div class="bg-gray-50 p-3 rounded-xl border border-gray-100 text-center flex flex-col items-center justify-center hover:border-blue-200 transition">
            <svg class="w-5 h-5 text-blue-500 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            <div class="font-bold text-gray-800 text-sm">120&deg; / 8kt</div>
            <div class="text-[10px] text-gray-400 mt-0.5">Angin</div>
        </div>
        <div class="bg-gray-50 p-3 rounded-xl border border-gray-100 text-center flex flex-col items-center justify-center hover:border-green-200 transition">
            <svg class="w-5 h-5 text-green-500 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            <div class="font-bold text-gray-800 text-sm">&gt;9999m</div>
            <div class="text-[10px] text-gray-400 mt-0.5">Jarak Pandang</div>
        </div>
        <div class="bg-gray-50 p-3 rounded-xl border border-gray-100 text-center flex flex-col items-center justify-center hover:border-gray-300 transition">
            <svg class="w-5 h-5 text-gray-400 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
            <div class="font-bold text-gray-800 text-sm">FEW 2500ft</div>
            <div class="text-[10px] text-gray-400 mt-0.5">Awan</div>
        </div>
    </div>

    <div class="text-center py-2.5 px-4 border border-green-200 bg-green-50 rounded-xl text-xs font-bold text-green-700 flex items-center justify-center gap-2">
        <span class="relative flex h-2.5 w-2.5">
          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
          <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
        </span>
        NOSIG &mdash; Tidak Ada Perubahan Signifikan
    </div>
</div>
