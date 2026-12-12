@extends('layouts.app')

@section('title', 'Buletin')

@section('content')
<x-judul-halaman judul="Publikasi" subjudul="Buletin dan publikasi berkala BMKG Sumba" />

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <x-tab-publikasi />

    @if ($bulletins->isEmpty())
        <div class="bg-white rounded-2xl border border-gray-100 p-10 text-center text-gray-500">Belum ada buletin.</div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($bulletins as $bulletin)
                <div class="bg-white rounded-3xl p-4 flex flex-col border border-gray-100 hover:shadow-lg transition">
                    <a href="{{ route('buletin.show', $bulletin) }}" class="w-full aspect-[3/4] rounded-2xl overflow-hidden mb-4 bg-gray-100 flex items-center justify-center">
                        @if ($bulletin->cover_image)
                            <img src="{{ asset('storage/'.$bulletin->cover_image) }}" alt="Sampul {{ $bulletin->title }}" loading="lazy" class="w-full h-full object-cover">
                        @else
                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        @endif
                    </a>
                    <h2 class="font-bold text-gray-900 leading-snug"><a href="{{ route('buletin.show', $bulletin) }}" class="hover:text-blue-600">{{ $bulletin->title }}</a></h2>
                    @if ($bulletin->edition)
                        <p class="text-sm text-gray-600">{{ $bulletin->edition }}</p>
                    @endif
                    @if ($bulletin->description)
                        <p class="text-sm text-gray-500 mt-2 line-clamp-3">{{ $bulletin->description }}</p>
                    @endif
                    <p class="text-xs text-gray-400 mt-2">{{ $bulletin->created_at->translatedFormat('d F Y') }}</p>

                    <div class="mt-auto pt-4 space-y-2">
                        @if ($bulletin->urlHeyzine())
                            <a href="{{ route('buletin.show', $bulletin) }}" class="flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-2.5 rounded-xl transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                Baca Buletin
                            </a>
                        @endif
                        @if ($bulletin->fileTersedia())
                            <a href="{{ route('buletin.unduh', $bulletin) }}" class="flex items-center justify-center gap-2 {{ $bulletin->urlHeyzine() ? 'border border-blue-600 text-blue-600 hover:bg-blue-50' : 'bg-blue-600 hover:bg-blue-700 text-white' }} text-sm font-bold py-2.5 rounded-xl transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                Unduh PDF
                            </a>
                        @elseif (! $bulletin->urlHeyzine())
                            <span class="block text-center text-sm text-gray-400 py-2.5">File belum tersedia</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $bulletins->links() }}
        </div>
    @endif
</div>
@endsection
