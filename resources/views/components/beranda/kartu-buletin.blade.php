{{-- Kartu buletin terbaru --}}
@props(['bulletin' => null])

<a href="{{ $bulletin?->fileTersedia() ? route('buletin.unduh', $bulletin) : route('buletin.index') }}" class="bg-white rounded-3xl p-5 flex flex-col h-full hover:shadow-lg transition duration-300 border border-gray-100 group">
    <!-- Area Cover Gambar Buletin -->
    <div class="w-full aspect-[3/4] rounded-2xl overflow-hidden mb-5 shrink-0 bg-gray-100 flex items-center justify-center border border-gray-200/50">
        @if($bulletin && $bulletin->cover_image)
            <img src="{{ asset('storage/' . $bulletin->cover_image) }}" alt="Sampul {{ $bulletin->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        @else
            <div class="text-center p-4">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <span class="text-xs font-bold text-gray-400">Belum ada cover</span>
            </div>
        @endif
    </div>

    <h3 class="text-lg font-bold text-gray-900 mb-1 leading-snug group-hover:text-blue-600 transition">{{ $bulletin ? $bulletin->title : 'Belum ada Buletin' }}</h3>
    @if ($bulletin?->edition)
        <p class="text-sm text-gray-600">{{ $bulletin->edition }}</p>
    @endif
    <p class="text-sm text-gray-500 mt-auto">{{ $bulletin ? $bulletin->created_at->translatedFormat('d F Y') : '-' }}</p>
</a>
