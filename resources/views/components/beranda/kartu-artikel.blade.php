{{-- Kartu artikel kecil di bawah artikel utama --}}
@props(['article'])

<a href="{{ route('berita.show', $article) }}" class="bg-white rounded-3xl p-4 flex flex-col hover:shadow-lg transition duration-300 border border-gray-100 group">
    <div class="w-full h-48 rounded-2xl overflow-hidden mb-4 shrink-0">
        @if($article->image)
            <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        @else
            <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400 text-sm">Tanpa Gambar</div>
        @endif
    </div>
    <h3 class="text-base font-bold text-gray-900 mb-2 leading-snug line-clamp-2 group-hover:text-blue-600 transition">{{ $article->title }}</h3>
    <p class="text-sm text-gray-400 mt-auto">{{ $article->created_at->translatedFormat('d F Y') }}</p>
</a>
