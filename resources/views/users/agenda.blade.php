@extends('users.navbar')
@section('title', $school->school . ' - Agenda Sekolah')

@section('content')
    <!-- Sosial Media -->
    <div class="max-w-7xl mx-auto px-6 text-sm text-gray-700 mt-24">
        <nav class="flex space-x-4">
            <a href="https://www.facebook.com/smkn4pyk" target="_blank" class="hover:text-{{ $school->color }}-600 transition"><i class="fab fa-facebook fa-lg"></i></a>
            <a href="https://www.instagram.com/smkn4pyk" target="_blank" class="hover:text-pink-500 transition"><i class="fab fa-instagram fa-lg"></i></a>
            <a href="https://x.com/smkn4pyk" target="_blank" class="hover:text-black transition"><i class="fab fa-x-twitter fa-lg"></i></a>
            <a href="https://www.tiktok.com/@smkn4pyk" target="_blank" class="hover:text-gray-900 transition"><i class="fab fa-tiktok fa-lg"></i></a>
            <a href="https://www.youtube.com/channel/UCWJuzkAF3bf25QDCsDICWsA" target="_blank" class="hover:text-red-600 transition"><i class="fab fa-youtube fa-lg"></i></a>
        </nav>
    </div>

    <!-- Breadcrumb -->
    <div class="max-w-7xl mx-auto px-6 text-xs text-gray-700 mt-3">
        <nav class="flex space-x-2">
            <a href="{{ route('users.index') }}" class="hover:underline">Beranda</a>
            <span class="mx-1">/</span>
            <a href="{{ route('users.viewagenda') }}" class="hover:underline">Agenda Kegiatan</a>
            <span class="mx-1">/</span>
        </nav>
    </div>

    @php
        use Carbon\Carbon;
        $tanggal_mulai = Carbon::parse($agenda->tanggal_mulai)->format('d/m/Y');
        $tanggal_selesai = Carbon::parse($agenda->tanggal_selesai)->format('d/m/Y');
    @endphp

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-8">
        <!-- Artikel -->
        <div class="md:col-span-2 p-6 rounded">
            <h1 class="text-2xl font-bold text-gray-600 mb-2 capitalize">{{ $agenda->nama_kegiatan }}</h1>
            
            <h1 class="text-md font-bold text-gray-600 capitalize mt-2">Tanggal</h1>
            <p class="text-gray-600 text-xs leading-relaxed whitespace-pre-line">{{ $tanggal_mulai }} - {{ $tanggal_selesai }}</p>

            <h1 class="text-md font-bold text-gray-600 capitalize mt-2">Jam</h1>
            <p class="text-gray-600 text-xs leading-relaxed whitespace-pre-line">{{ $agenda->waktu_mulai }} - {{ $agenda->waktu_selesai }}</p>

            <h1 class="text-md font-bold text-gray-600 capitalize mt-2">Tempat</h1>
            <p class="text-gray-600 text-xs leading-relaxed whitespace-pre-line">{{ $agenda->tempat }}</p>

            <h1 class="text-md font-bold text-gray-600 capitalize mt-2">Penyelenggara</h1>
            <p class="text-gray-600 text-xs leading-relaxed whitespace-pre-line">{{ $agenda->penyelenggara }}</p>

            <h1 class="text-md font-bold text-gray-600 capitalize mt-2">Peserta</h1>
            <p class="text-gray-600 text-xs leading-relaxed whitespace-pre-line">{{ $agenda->peserta }}</p>

            <h1 class="text-md font-bold text-gray-600 capitalize mt-2">Url</h1>
            <a href="{{ $agenda->url }}" class="text-gray-600 text-xs leading-relaxed whitespace-pre-line hover:underline">{{ $agenda->url }}</a>

            <h1 class="text-md font-bold text-gray-600 capitalize mt-2">Poster</h1>
            <img src="{{ asset('storage/' . $agenda->poster) }}" alt="News Image" class="w-full mb-4">
            
            <h1 class="text-md font-bold text-gray-600 capitalize mt-2">Deskripsi</h1>
            <p class="text-gray-600 text-xs leading-relaxed whitespace-pre-line">{!! str_replace(['<div>', '</div>'], ['', "\n"], $agenda->deskripsi) !!}</p>
        </div>

        <!-- Sidebar Terbaru -->
        <div class="p-4 rounded">
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h3 class="relative text-xl font-bold mb-4 text-gray-800 pl-4">
                    <span class="absolute left-0 top-0 h-full w-1 bg-gradient-to-b from-{{ $school->color }}-400 to-{{ $school->color }}-300 rounded-full"></span>
                    Terbaru
                </h3>

                <!-- Grid responsive -->
                <div class="grid gap-4 grid-cols-1">
                    @forelse($berita as $index => $news)
                        <div class="news-item p-3 sm:p-4 rounded-lg bg-white shadow-sm hover:shadow-md transition">
                            
                            <!-- Flex: mobile=column, lg=row -->
                            <div class="flex flex-col lg:flex-row gap-3">
                                
                                <!-- Gambar + Index -->
                                <div class="relative w-full h-40 lg:w-28 lg:h-28 flex-shrink-0">
                                    <img src="{{ asset('storage/' . $news->gambar_utama) }}" 
                                        alt="{{ $news->nama_berita }}" 
                                        class="w-full h-full object-cover rounded-md shadow-sm">
                                    <div class="absolute -top-2 -left-2 bg-{{ $school->color }}-400 text-white text-xs font-bold rounded-full w-6 h-6 flex items-center justify-center">
                                        {{ $index + 1 }}
                                    </div>
                                </div>

                                <!-- Konten -->
                                <div class="flex-1 min-w-0">
                                    <div class="flex flex-wrap items-center gap-2 mb-1 text-xs">
                                        <span class="px-2 py-0.5 bg-{{ $school->color }}-100 text-{{ $school->color }}-600 rounded capitalize">
                                            {{ $news->category_berita }}
                                        </span>
                                        <span class="text-gray-500">
                                            <i class="far fa-clock mr-1"></i>{{ $news->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <a href="{{ route('users.berita', $news->nama_berita) }}" 
                                    class="font-semibold text-gray-800 line-clamp-2 sm:line-clamp-3 text-sm hover:text-{{ $school->color }}-500 transition-colors">
                                        {{ $news->nama_berita }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5 col-span-full">
                            <i class="far fa-newspaper text-4xl text-gray-300 mb-3"></i>
                            <p class="text-gray-500">Tidak ada berita terbaru!</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection