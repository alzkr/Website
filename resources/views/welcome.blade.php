@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- ========================================== -->
    <!-- 1. PERINGATAN DINI CUACA EKSTREM           -->
    <!-- ========================================== -->
    <div class="bg-red-600 text-white p-3 rounded-lg flex flex-col md:flex-row items-center justify-between mb-10 shadow-md">
        <div class="flex items-center gap-2 text-sm font-bold w-full md:w-auto">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            PERINGATAN DINI CUACA EKSTREM
            <span class="font-normal border-l border-white/30 pl-2 ml-2 hidden md:inline">Hujan Lebat + Angin Kencang di Flores Timur, Lembata & Alor (Berlaku 02 Jul 06:00 - 03 Jul 06:00 WITA)</span>
        </div>
        <button class="hover:bg-red-700 p-1 rounded mt-2 md:mt-0"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
    </div>

    <!-- ========================================== -->
    <!-- 2. CUACA TERKINI (PRESENT WEATHER)         -->
    <!-- ========================================== -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-12">
        <div class="lg:col-span-2 bg-bmkg-blue text-white rounded-2xl p-6 shadow-xl relative overflow-hidden">
            <div class="absolute top-0 right-0 -mt-10 -mr-10 opacity-5">
                <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16z"/></svg>
            </div>
            
                <div class="relative z-10">
                <h2 class="text-xs font-bold tracking-widest text-blue-300 mb-1">KONDISI TERKINI</h2>
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mt-2 gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <svg class="w-6 h-6 text-bmkg-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <!-- Menampilkan Nama Kota dari API -->
                            <h3 class="text-3xl font-bold">{{ $presentWeather['lokasi'] ?? 'Lokasi Tidak Diketahui' }}</h3>
                        </div>
                        <!-- Menampilkan Provinsi dari API -->
                        <p class="text-sm text-blue-200 mt-1 ml-8">{{ $presentWeather['provinsi'] ?? 'Indonesia' }} - Hari Ini</p>
                    </div>
                    <div class="flex items-center gap-4 bg-blue-900/30 p-3 rounded-xl border border-blue-700/50">
                        <svg class="w-14 h-14 text-yellow-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3v2m0 14v2m9-9h-2M5 12H3m14.071-7.071l-1.414 1.414M6.343 17.657l-1.414 1.414m12.728 0l-1.414-1.414M6.343 6.343L4.929 4.929M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
                        <div>
                            <!-- Menampilkan Angka Suhu -->
                            <div class="text-4xl font-extrabold leading-none">{{ $presentWeather['suhu'] ?? '--' }}&deg;</div>
                            <!-- Menampilkan Kondisi Cuaca -->
                            <div class="text-sm font-medium text-blue-200 mt-1 capitalize">{{ $presentWeather['kondisi'] ?? 'Tidak diketahui' }}</div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
                    <div class="bg-blue-900/40 rounded-xl p-3 border border-blue-800/50 hover:bg-blue-800/50 transition">
                        <div class="text-xs text-blue-300 mb-1 flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg> Kelembapan</div>
                        <!-- Menampilkan Kelembapan -->
                        <div class="text-xl font-bold">{{ $presentWeather['kelembapan'] ?? '--' }}%</div>
                    </div>
                    <div class="bg-blue-900/40 rounded-xl p-3 border border-blue-800/50 hover:bg-blue-800/50 transition">
                        <div class="text-xs text-blue-300 mb-1 flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg> Angin</div>
                        <!-- Menampilkan Kecepatan Angin (m/s / km/h sesuaikan satuan) -->
                        <div class="text-xl font-bold">{{ $presentWeather['angin'] ?? '--' }} km/jam</div>
                    </div>
                    <div class="bg-blue-900/40 rounded-xl p-3 border border-blue-800/50 hover:bg-blue-800/50 transition">
                        <div class="text-xs text-blue-300 mb-1 flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg> Jarak Pandang</div>
                        <!-- Menampilkan Jarak Pandang -->
                        <div class="text-xl font-bold">{{ $presentWeather['jarak_pandang'] ?? '--' }}</div>
                    </div>
                    
                </div>
            </div>
            </div>

        <div class="bg-bmkg-blue text-white rounded-2xl p-6 shadow-xl flex flex-col border border-blue-900/50">
            <h2 class="text-xs font-bold tracking-widest text-blue-300 mb-4 border-b border-blue-800 pb-3">PRAKIRAAN 3 HARI</h2>
            <div class="flex-1 flex flex-col justify-center space-y-4">
                <div class="flex justify-between items-center py-2 border-b border-blue-800/30">
                    <div class="font-bold w-16">Kamis</div>
                    <div class="flex items-center gap-2 text-yellow-400">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 3v2m0 14v2m9-9h-2M5 12H3m14.071-7.071l-1.414 1.414M6.343 17.657l-1.414 1.414m12.728 0l-1.414-1.414M6.343 6.343L4.929 4.929M12 8a4 4 0 100 8 4 4 0 000-8z"/></svg>
                        <span class="text-white text-sm font-medium">30&deg; / 24&deg;</span>
                    </div>
                    <div class="text-blue-300 text-sm font-bold">40%</div>
                </div>
                <div class="flex justify-between items-center py-2 border-b border-blue-800/30">
                    <div class="font-bold w-16">Jumat</div>
                    <div class="flex items-center gap-2 text-gray-300">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path></svg>
                        <span class="text-white text-sm font-medium">28&deg; / 23&deg;</span>
                    </div>
                    <div class="text-blue-300 text-sm font-bold">75%</div>
                </div>
                <div class="flex justify-between items-center py-2">
                    <div class="font-bold w-16">Sabtu</div>
                    <div class="flex items-center gap-2 text-blue-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"></path></svg>
                        <span class="text-white text-sm font-medium">27&deg; / 22&deg;</span>
                    </div>
                    <div class="text-blue-300 text-sm font-bold">85%</div>
                </div>
            </div>
            <div class="text-[11px] text-blue-400 mt-6 text-center bg-blue-900/30 py-2 rounded-lg">
                Sumber data: BMKG - Diperbarui setiap 6 jam
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- 3. PUBLIKASI & BERITA TERKINI              -->
    <!-- ========================================== -->
    <div class="mb-16">
        <h2 class="text-2xl lg:text-3xl font-bold text-bmkg-blue text-center mb-10">Publikasi</h2>

        <!-- Grid Utama 3 Kolom -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- KIRI: Bagian Artikel Berita (Mengambil 2 Kolom) -->
            <div class="lg:col-span-2 flex flex-col gap-6">
                
                @php
                    $featuredArticle = $articles->first();
                    $secondaryArticles = $articles->slice(1, 2);
                @endphp

                <!-- Artikel Utama (Atas - Horizontal) -->
                @if($featuredArticle)
                <a href="#" class="bg-white rounded-3xl p-4 flex flex-col md:flex-row gap-6 hover:shadow-lg transition duration-300 border border-gray-100 group">
                    <div class="w-full md:w-1/2 h-56 md:h-64 rounded-2xl overflow-hidden shrink-0">
                        @if($featuredArticle->image)
                            <img src="{{ asset('storage/' . $featuredArticle->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400 text-sm">Tanpa Gambar</div>
                        @endif
                    </div>
                    <div class="flex flex-col justify-center py-2 pr-4">
                        <h3 class="text-lg md:text-xl font-bold text-gray-900 mb-2 leading-snug group-hover:text-blue-600 transition">{{ $featuredArticle->title }}</h3>
                        <p class="text-sm text-gray-400 mb-4">{{ $featuredArticle->created_at->format('d F Y') }}</p>
                        <p class="text-sm text-gray-600 line-clamp-4 leading-relaxed">
                            {!! strip_tags($featuredArticle->content) !!}
                        </p>
                    </div>
                </a>
                @endif

                <!-- Artikel Pendukung (Bawah - 2 Kolom) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 h-full">
                    @foreach($secondaryArticles as $article)
                    <a href="#" class="bg-white rounded-3xl p-4 flex flex-col hover:shadow-lg transition duration-300 border border-gray-100 group">
                        <div class="w-full h-48 rounded-2xl overflow-hidden mb-4 shrink-0">
                            @if($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            @else
                                <div class="w-full h-full bg-gray-100 flex items-center justify-center text-gray-400 text-sm">Tanpa Gambar</div>
                            @endif
                        </div>
                        <h3 class="text-base font-bold text-gray-900 mb-2 leading-snug line-clamp-2 group-hover:text-blue-600 transition">{{ $article->title }}</h3>
                        <p class="text-sm text-gray-400 mt-auto">{{ $article->created_at->format('d F Y') }}</p>
                    </a>
                    @endforeach
                </div>

                <!-- Tombol Semua Berita -->
                <div class="flex justify-center mt-4">
                    <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-3 px-8 rounded-full transition shadow-md">
                        Lihat Semua Berita
                    </a>
                </div>
            </div>

            <!-- KANAN: Bagian Buletin (Mengambil 1 Kolom) -->
            <div class="lg:col-span-1 flex flex-col h-full">
                @php
                    $latestBulletin = \App\Models\Bulletin::latest()->first();
                @endphp
                
                <a href="#" class="bg-white rounded-3xl p-5 flex flex-col h-full hover:shadow-lg transition duration-300 border border-gray-100 group">
                    <!-- Area Cover Gambar Buletin -->
                    <div class="w-full aspect-[3/4] rounded-2xl overflow-hidden mb-5 shrink-0 bg-gray-100 flex items-center justify-center border border-gray-200/50">
                        @if($latestBulletin && $latestBulletin->cover_image)
                            <img src="{{ asset('storage/' . $latestBulletin->cover_image) }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="text-center p-4">
                                <svg class="w-12 h-12 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <span class="text-xs font-bold text-gray-400">Belum ada cover</span>
                            </div>
                        @endif
                    </div>
                    
                    <h3 class="text-lg font-bold text-gray-900 mb-1 leading-snug group-hover:text-blue-600 transition">{{ $latestBulletin ? $latestBulletin->title : 'Belum ada Buletin' }}</h3>
                    <p class="text-sm text-gray-500 mt-auto">{{ $latestBulletin ? $latestBulletin->created_at->format('d F Y') : '-' }}</p>
                </a>

                <!-- Tombol Semua Buletin -->
                <div class="flex justify-center mt-6">
                    <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold py-3 px-8 rounded-full transition shadow-md">
                        Lihat Semua Buletin
                    </a>
                </div>
            </div>

        </div>
    </div>
    
    <!-- ========================================== -->
    <!-- 4. DASBOR DATA REALTIME (Gempa & Metar)    -->
    <!-- ========================================== -->
    <div class="mb-16">
        <h2 class="text-2xl font-bold text-bmkg-blue mb-6">Dasbor Data Realtime</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- WIDGET KIRI: GEMPA TERKINI -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between hover:shadow-md transition">
                <div class="flex justify-between items-start mb-6">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-red-50 text-red-500 rounded-lg">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 text-sm uppercase tracking-wide">Gempa Terkini</h3>
                            <p class="text-xs text-gray-500 mt-0.5">02 Jul 2026 - 11:47 WITA</p>
                        </div>
                    </div>
                    <span class="px-3 py-1 bg-red-50 text-red-600 text-[10px] font-bold rounded-full border border-red-100 tracking-wider">
                        TIDAK BERPOTENSI TSUNAMI
                    </span>
                </div>
                
                <div class="flex flex-col sm:flex-row gap-6 mb-6">
                    <div class="w-24 h-24 mx-auto sm:mx-0 bg-blue-50 rounded-full flex-shrink-0 flex items-center justify-center relative border border-blue-100">
                        <div class="absolute w-16 h-16 rounded-full border-2 border-red-300 animate-ping opacity-60"></div>
                        <div class="absolute w-10 h-10 rounded-full border border-red-400 opacity-80"></div>
                        <div class="w-3 h-3 bg-red-500 rounded-full z-10 shadow-sm"></div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-3 w-full">
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                            <div class="text-[10px] font-bold text-gray-400 mb-1 uppercase tracking-wider">Magnitudo</div>
                            <div class="text-lg font-extrabold text-red-600">M 5.2</div>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                            <div class="text-[10px] font-bold text-gray-400 mb-1 uppercase tracking-wider">Kedalaman</div>
                            <div class="text-lg font-bold text-gray-800">10 km</div>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                            <div class="text-[10px] font-bold text-gray-400 mb-1 uppercase tracking-wider">Lokasi</div>
                            <div class="text-sm font-bold text-gray-800">Laut Flores</div>
                        </div>
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-100">
                            <div class="text-[10px] font-bold text-gray-400 mb-1 uppercase tracking-wider">Koordinat</div>
                            <div class="text-sm font-bold text-gray-800">8.42&deg;S 120.88&deg;E</div>
                        </div>
                    </div>
                </div>
                
                <button class="w-full py-3 text-sm font-bold text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50 transition flex items-center justify-center gap-2">
                    Lihat Semua Gempa <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>

            <!-- WIDGET KANAN: CUACA BANDARA (METAR) -->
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

        </div>
    </div>

    <!-- ========================================== -->
    <!-- 5. PETA OBSERVASI NTT (WEBGIS)             -->
    <!-- ========================================== -->
    <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm mb-16 border border-gray-100">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-2xl font-bold text-bmkg-blue">Peta Observasi NTT</h2>
                <p class="text-gray-500 text-sm mt-1">Data pos pengamatan otomatis secara realtime</p>
            </div>
            <div class="flex items-center gap-2 bg-green-50 px-3 py-1.5 rounded-full border border-green-100">
                <span class="relative flex h-2.5 w-2.5">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-green-500"></span>
                </span>
                <span class="text-xs font-bold text-green-700 tracking-wider">LIVE</span>
            </div>
        </div>
        <div id="map-ntt" class="w-full h-[500px] rounded-2xl border border-blue-100 shadow-inner z-10"></div>
    </div>

    <!-- ========================================== -->
    <!-- 6. LAYANAN INFORMASI                       -->
    <!-- ========================================== -->
    <div class="mb-8">
        <h2 class="text-xl font-bold text-bmkg-blue mb-6">Layanan Informasi</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            
            <a href="#" class="bg-red-50 hover:bg-red-100/70 border border-red-100 rounded-2xl p-5 text-center transition group shadow-sm">
                <div class="mx-auto bg-white text-red-500 w-12 h-12 rounded-xl flex items-center justify-center shadow-sm group-hover:scale-105 transition mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <span class="font-bold text-red-700 text-sm block">Peringatan Dini</span>
            </a>
            
            <a href="#" class="bg-orange-50 hover:bg-orange-100/70 border border-orange-100 rounded-2xl p-5 text-center transition group shadow-sm">
                <div class="mx-auto bg-white text-bmkg-orange w-12 h-12 rounded-xl flex items-center justify-center shadow-sm group-hover:scale-105 transition mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <span class="font-bold text-orange-800 text-sm block">Info Gempa</span>
            </a>
            
            <a href="#" class="bg-yellow-50 hover:bg-yellow-100/70 border border-yellow-100 rounded-2xl p-5 text-center transition group shadow-sm">
                <div class="mx-auto bg-white text-yellow-600 w-12 h-12 rounded-xl flex items-center justify-center shadow-sm group-hover:scale-105 transition mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M14 12a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <span class="font-bold text-yellow-800 text-sm block">Prakiraan Cuaca</span>
            </a>
            
            <a href="#" class="bg-blue-50 hover:bg-blue-100/70 border border-blue-100 rounded-2xl p-5 text-center transition group shadow-sm">
                <div class="mx-auto bg-white text-blue-600 w-12 h-12 rounded-xl flex items-center justify-center shadow-sm group-hover:scale-105 transition mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                </div>
                <span class="font-bold text-blue-800 text-sm block">Cuaca Maritim</span>
            </a>

            <a href="https://forms.gle/8CFMrTwVrAvnj41LA" target="_blank" class="bg-purple-50 hover:bg-purple-100/70 border border-purple-100 rounded-2xl p-5 text-center transition group shadow-sm">
                <div class="mx-auto bg-white text-purple-600 w-12 h-12 rounded-xl flex items-center justify-center shadow-sm group-hover:scale-105 transition mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <span class="font-bold text-purple-800 text-sm block">Permintaan Data</span>
            </a>

        </div>
    </div>

</div>

    <!-- ========================================== -->
    <!-- SCRIPT LEAFLET JS UNTUK PETA INTERAKTIF    -->
    <!-- ========================================== -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var map = L.map('map-ntt').setView([-8.6500, 121.0800], 7);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            var stationsData = @json($stations);

            stationsData.forEach(function(station) {
                if(station.latitude && station.longitude) {
                    var marker = L.marker([station.latitude, station.longitude]).addTo(map);
                    
                    var popupContent = `
                        <div class="text-center">
                            <b class="text-bmkg-blue">${station.name}</b><br>
                            <span class="text-xs text-gray-600">
                                Suhu: ${station.temperature ? station.temperature + '&deg;C' : '-'} | 
                                Hujan: ${station.rainfall ? station.rainfall : '-'}
                            </span>
                        </div>
                    `;
                    marker.bindPopup(popupContent);
                }
            });
        });
    </script>
@endsection