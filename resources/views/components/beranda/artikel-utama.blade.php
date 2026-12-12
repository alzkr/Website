{{-- Artikel terbaru, tampil besar (horizontal) --}}
@props(['article'])

<a href="{{ route('berita.show', $article) }}" class="bg-white rounded-3xl p-4 flex flex-col md:flex-row gap-6 hover:shadow-lg transition duration-300 border border-gray-100 group">
    <div class="w-full md:w-1/2 h-56 md:h-64 rounded-2xl overflow-hidden shrink-0">
        @if($article->image)
            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        @else
            <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400 text-sm">Tanpa Gambar</div>
        @endif
    </div>
    <div class="flex flex-col justify-center py-2 pr-4">
        <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-2 leading-snug group-hover:text-blue-600 transition">{{ $article->title }}</h3>
        <p class="text-sm text-gray-400 mb-4">{{ $article->created_at->translatedFormat('d F Y') }}</p>
        <p class="text-sm text-gray-600 line-clamp-4 leading-relaxed">
            {{ $article->ringkasan(300) }}
        </p>
    </div>
</a>
