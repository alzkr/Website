@extends('layouts.app')

@section('title', $article->title)
@section('description', $article->ringkasan())

@section('content')
<article class="max-w-3xl mx-auto px-4 sm:px-6 py-10">
    <nav class="text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
        <a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a>
        <span class="mx-1">/</span>
        <a href="{{ route('berita.index') }}" class="hover:text-blue-600">Berita</a>
    </nav>

    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight">{{ $article->title }}</h1>
    <p class="text-sm text-gray-500 mt-3">{{ $article->created_at->translatedFormat('l, d F Y') }}</p>

    @if ($article->image)
        <img src="{{ asset('storage/'.$article->image) }}" alt="{{ $article->title }}" class="w-full max-h-[28rem] object-cover rounded-2xl mt-8">
    @endif

    <div class="isi-artikel mt-8">
        {!! $article->isiHtml() !!}
    </div>

    <div class="mt-10 pt-6 border-t border-gray-200">
        <a href="{{ route('berita.index') }}" class="text-sm font-bold text-blue-600 hover:underline">&larr; Kembali ke daftar berita</a>
    </div>
</article>

@if ($lainnya->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6">
        <h2 class="text-xl font-bold text-bmkg-blue mb-6">Berita lainnya</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($lainnya as $item)
                <x-beranda.kartu-artikel :article="$item" />
            @endforeach
        </div>
    </section>
@endif
@endsection
