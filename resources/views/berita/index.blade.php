@extends('layouts.app')

@section('title', $cari !== '' ? 'Cari berita: '.$cari : 'Berita')

@section('content')
<x-judul-halaman judul="Publikasi" subjudul="Berita dan informasi terbaru dari BMKG Sumba" />

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-2">
        <x-tab-publikasi />

        <form action="{{ route('berita.index') }}" method="GET" role="search" class="mb-8 flex gap-2 w-full md:w-80">
            <label class="sr-only" for="cari-berita">Cari berita</label>
            <input id="cari-berita" type="search" name="cari" value="{{ $cari }}" placeholder="Cari berita..."
                   class="flex-1 bg-white border border-gray-300 text-sm rounded-lg p-2 focus:ring-bmkg-blue focus:border-bmkg-blue">
            <button class="bg-bmkg-blue text-white text-sm font-bold px-4 rounded-lg hover:bg-blue-900 transition">Cari</button>
        </form>
    </div>

    @if ($cari !== '')
        <p class="text-sm text-gray-600 mb-6">
            {{ $articles->total() }} berita ditemukan untuk "<strong>{{ $cari }}</strong>".
            <a href="{{ route('berita.index') }}" class="text-blue-600 hover:underline">Tampilkan semua</a>
        </p>
    @endif

    @if ($articles->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center text-gray-500">
            {{ $cari !== '' ? 'Tidak ada berita yang cocok.' : 'Belum ada berita.' }}
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($articles as $article)
                <a href="{{ route('berita.show', $article) }}" class="bg-white rounded-3xl p-4 flex flex-col hover:shadow-lg transition duration-300 border border-gray-100 group">
                    <div class="w-full h-48 rounded-2xl overflow-hidden mb-4 shrink-0">
                        @if ($article->image)
                            <img src="{{ asset('storage/'.$article->image) }}" alt="{{ $article->title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400 text-sm">Tanpa Gambar</div>
                        @endif
                    </div>
                    <p class="text-xs text-gray-400 mb-1">{{ $article->created_at->translatedFormat('d F Y') }}</p>
                    <h2 class="text-base font-bold text-gray-900 mb-2 leading-snug line-clamp-2 group-hover:text-blue-600 transition">{{ $article->title }}</h2>
                    <p class="text-sm text-gray-600 line-clamp-3">{{ $article->ringkasan() }}</p>
                </a>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $articles->links() }}
        </div>
    @endif
</div>
@endsection
