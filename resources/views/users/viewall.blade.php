@extends('users.navbar')
@section('title', $school->school . ' - Berita Sekolah')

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
            <a href="{{ route('users.viewall', ['category' => 'berita']) }}" 
                class="hover:underline {{ request('category') == 'berita' ? 'font-bold text-{{ $school->color }}-400' : '' }}">
                Berita
            </a>
            <span class="mx-1">|</span>
            <a href="{{ route('users.viewall', ['category' => 'utama', 'exclude_id' => $excludeId ?? null]) }}" 
                class="hover:underline {{ request('category') == 'utama' ? 'font-bold text-{{ $school->color }}-400' : '' }}">
                Utama
            </a>
            <span class="mx-1">|</span>
            <a href="{{ route('users.viewall', ['category' => 'prestasi']) }}" 
                class="hover:underline {{ request('category') == 'prestasi' ? 'font-bold text-{{ $school->color }}-400' : '' }}">
                Prestasi
            </a>
            <span class="mx-1">|</span>
            <a href="{{ route('users.viewall', ['category' => 'pengumuman']) }}" 
                class="hover:underline {{ request('category') == 'pengumuman' ? 'font-bold text-{{ $school->color }}-400' : '' }}">
                Pengumuman
            </a>
        </nav>
    </div>

    <section class="max-w-7xl mx-auto px-6 py-10">
        <!-- Judul -->
        <h2 class="text-3xl font-bold text-gray-700 mb-8 border-l-4 border-{{ $school->color }}-400 pl-3 capitalize">{{ $category }}</h2>

        <!-- Grid Card -->
        <div class="grid md:grid-cols-3 gap-6">
            @foreach($beritaUtama as $item)
                <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
                    <img src="{{ asset('storage/' . $item->gambar_utama) }}" alt="{{ $item->nama_berita }}" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <p class="text-xs text-gray-500 mb-1">{{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('d F Y') }}</p>
                        <h3 class="text-md font-semibold text-gray-700 mb-2 line-clamp-2">
                            {{ $item->nama_berita }}
                        </h3>
                        <a href="{{ route('users.berita', $item->nama_berita) }}" class="inline-block text-{{ $school->color }}-400 hover:text-{{ $school->color }}-600 text-xs font-medium">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Kolom Pencarian -->
        <div class="mt-10 flex flex-col items-center">
            <!-- Kolom Pencarian -->
            <form action="{{ route('users.viewall') }}" method="GET" class="flex items-center border border-gray-300 rounded-lg px-4 py-2 shadow-sm bg-white max-w-lg w-full">
                <input type="text" name="q" placeholder="Cari berita..." 
                    value="{{ request('q') }}" 
                    class="flex-1 outline-none px-2 text-gray-600">
                <button type="submit" class="text-gray-500 hover:text-{{ $school->color }}-600">
                    <i class="fas fa-search"></i>
                </button>
            </form>

            @if($beritaList->isEmpty())
                <p class="text-center text-gray-500 mt-6">Tidak ada berita ditemukan.</p>
            @endif

             <!-- Card Berita -->
            <div class="mt-8 space-y-6 w-full max-w-3xl">
                @foreach($beritaList  as $item)
                    <div class="flex gap-4 rounded-xl transition overflow-hidden">
                        <!-- Gambar -->
                        <img src="{{ asset('storage/' . $item->gambar_utama) }}" 
                            alt="{{ $item->nama_berita }}" 
                            class="w-36 h-24 object-cover flex-shrink-0">

                        <!-- Konten -->
                        <div class="p-2 flex flex-col justify-between">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">
                                    {{ \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('d F Y') }}
                                </p>
                                <h3 class="text-md font-semibold text-gray-700 line-clamp-2">
                                    {{ $item->nama_berita }}
                                </h3>
                                <p class="text-xs text-gray-600 line-clamp-2 mt-1">
                                    {{ Str::limit(strip_tags($item->keterangan_berita), 200, '...') }}
                                </p>
                            </div>
                            <a href="{{ route('users.berita', $item->nama_berita) }}" 
                            class="text-{{ $school->color }}-400 hover:text-{{ $school->color }}-600 text-xs font-medium mt-2">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">
                {{ $beritaList->appends(request()->except('page'))->links('vendor.pagination.custom') }}
            </div>
        </div>
    </section>
@endsection