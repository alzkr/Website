@extends('layouts.app')

@section('title', trim($bulletin->title.' '.$bulletin->edition))

@section('content')
<x-judul-halaman judul="Publikasi" subjudul="Buletin dan publikasi berkala BMKG Sumba" />

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <a href="{{ route('buletin.index') }}" class="inline-flex items-center gap-1 text-sm font-bold text-blue-600 hover:text-blue-800 mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        Semua buletin
    </a>

    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">{{ $bulletin->title }}</h2>
            @if ($bulletin->edition)
                <p class="text-gray-600 mt-1">{{ $bulletin->edition }}</p>
            @endif
            <p class="text-xs text-gray-400 mt-1">Diterbitkan {{ $bulletin->created_at->translatedFormat('d F Y') }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            @if ($bulletin->urlHeyzine())
                <a href="{{ $bulletin->urlHeyzine() }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 border border-blue-600 text-blue-600 hover:bg-blue-50 text-sm font-bold px-4 py-2.5 rounded-xl transition">
                    Buka layar penuh
                </a>
            @endif
            @if ($bulletin->fileTersedia())
                <a href="{{ route('buletin.unduh', $bulletin) }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold px-4 py-2.5 rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Unduh PDF
                </a>
            @endif
        </div>
    </div>

    @if ($bulletin->description)
        <p class="text-gray-600 mb-6 max-w-3xl">{{ $bulletin->description }}</p>
    @endif

    @if ($bulletin->urlHeyzine())
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <iframe src="{{ $bulletin->urlHeyzine() }}" title="Flipbook {{ $bulletin->title }}"
                    class="w-full h-[70vh] min-h-[480px]" allowfullscreen loading="lazy" scrolling="no"></iframe>
        </div>
    @elseif ($bulletin->cover_image)
        <img src="{{ asset('storage/'.$bulletin->cover_image) }}" alt="Sampul {{ $bulletin->title }}" class="max-w-sm w-full rounded-2xl shadow">
    @elseif (! $bulletin->fileTersedia())
        <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center text-gray-500">File buletin belum tersedia.</div>
    @endif

    @if ($lainnya->isNotEmpty())
        <h3 class="text-lg font-bold text-gray-900 mt-12 mb-4">Buletin lainnya</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ($lainnya as $b)
                <a href="{{ route('buletin.show', $b) }}" class="bg-white rounded-2xl border border-gray-100 p-4 hover:shadow-md transition">
                    <p class="font-bold text-sm text-gray-900">{{ $b->title }}</p>
                    @if ($b->edition)
                        <p class="text-xs text-gray-500">{{ $b->edition }}</p>
                    @endif
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
