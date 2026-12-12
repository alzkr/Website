@extends('layouts.app')

@section('title', 'Tentang Kami')

@php
    $stasiun = config('stasiun');
    $kontak = array_filter([
        'Alamat' => $stasiun['alamat'],
        'Telepon' => $stasiun['telepon'],
        'Email' => $stasiun['email'],
        'Jam layanan' => $stasiun['jam_layanan'],
    ]);
    $kabupaten = \App\Models\Wilayah::query()->distinct()->orderBy('kabupaten')->pluck('kabupaten');
@endphp

@section('content')
<x-judul-halaman judul="Tentang Kami" :subjudul="$stasiun['nama']" />

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-8">
        <section class="bg-white rounded-2xl border border-gray-100 p-6 md:p-8">
            <h2 class="text-xl font-bold text-bmkg-blue mb-3">Siapa kami</h2>
            <div class="isi-artikel">
                <p>
                    {{ $stasiun['nama'] }} adalah unit pelaksana teknis Badan Meteorologi, Klimatologi, dan Geofisika (BMKG)
                    yang melayani informasi cuaca bagi masyarakat di Pulau Sumba, Nusa Tenggara Timur.
                </p>
                <p>
                    Kami melakukan pengamatan cuaca, menyusun prakiraan, menyampaikan peringatan dini cuaca ekstrem,
                    serta menyediakan data dan informasi meteorologi untuk keperluan masyarakat, pemerintah daerah,
                    penerbangan, pelayaran, dan sektor lainnya.
                </p>
            </div>
        </section>

        <section class="bg-white rounded-2xl border border-gray-100 p-6 md:p-8">
            <h2 class="text-xl font-bold text-bmkg-blue mb-3">Layanan</h2>
            <ul class="space-y-3 text-gray-700">
                <li><a href="{{ route('home') }}#cuaca" class="font-bold text-blue-600 hover:underline">Cuaca terkini</a> untuk setiap desa/kelurahan di Pulau Sumba.</li>
                <li><a href="{{ route('berita.index') }}" class="font-bold text-blue-600 hover:underline">Berita</a> dan <a href="{{ route('buletin.index') }}" class="font-bold text-blue-600 hover:underline">buletin</a> cuaca dan iklim.</li>
                <li><a href="https://nowcasting.bmkg.go.id" target="_blank" rel="noopener" class="font-bold text-blue-600 hover:underline">Peringatan dini cuaca</a> (nowcasting BMKG).</li>
                <li><a href="https://forms.gle/8CFMrTwVrAvnj41LA" target="_blank" rel="noopener" class="font-bold text-blue-600 hover:underline">Permintaan data</a> meteorologi.</li>
            </ul>
        </section>

        @if ($kabupaten->isNotEmpty())
            <section class="bg-white rounded-2xl border border-gray-100 p-6 md:p-8">
                <h2 class="text-xl font-bold text-bmkg-blue mb-3">Wilayah layanan</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach ($kabupaten as $nama)
                        <span class="px-3 py-1 rounded-full bg-blue-50 text-bmkg-blue text-sm font-bold">{{ $nama }}</span>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <aside class="space-y-6">
        <section class="bg-bmkg-blue text-white rounded-2xl p-6">
            <h2 class="text-sm font-bold tracking-widest text-blue-300 mb-4">KONTAK</h2>
            @if ($kontak)
                <dl class="space-y-3 text-sm">
                    @foreach ($kontak as $label => $nilai)
                        <div>
                            <dt class="text-blue-300 text-xs">{{ $label }}</dt>
                            <dd class="font-medium">
                                @if ($label === 'Email')
                                    <a href="mailto:{{ $nilai }}" class="hover:text-bmkg-orange break-all">{{ $nilai }}</a>
                                @elseif ($label === 'Telepon')
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $nilai) }}" class="hover:text-bmkg-orange">{{ $nilai }}</a>
                                @else
                                    {{ $nilai }}
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            @else
                <p class="text-sm text-blue-200">Informasi kontak akan segera tersedia.</p>
            @endif
        </section>

        <section class="bg-white rounded-2xl border border-gray-100 p-6 text-sm text-gray-600">
            Situs resmi BMKG pusat:
            <a href="https://www.bmkg.go.id" target="_blank" rel="noopener" class="font-bold text-blue-600 hover:underline">www.bmkg.go.id</a>
        </section>
    </aside>
</div>
@endsection
