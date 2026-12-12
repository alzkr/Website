{{-- Tab Berita / Buletin di halaman publikasi --}}
<div class="flex gap-2 mb-8">
    @foreach ([['Berita', 'berita.index'], ['Buletin', 'buletin.index']] as [$label, $rute])
        <a href="{{ route($rute) }}"
           class="px-5 py-2 rounded-full text-sm font-bold transition {{ request()->routeIs($rute) ? 'bg-bmkg-blue text-white' : 'bg-white text-bmkg-blue border border-gray-200 hover:border-bmkg-blue' }}">{{ $label }}</a>
    @endforeach
</div>
