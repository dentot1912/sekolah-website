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
            <p>Agenda Kegiatan</p>
        </nav>
    </div>

    <section class="max-w-7xl mx-auto p-6">
        <div class="flex flex-col items-center">
            @if($agenda->isEmpty())
                <p class="text-center text-gray-500 mt-6">Tidak ada agenda ditemukan.</p>
            @endif

             <!-- Card Berita -->
            <div class="mt-8 space-y-6 w-full max-w-3xl">
                @foreach($agenda as $item)
                    <div class="flex gap-4 rounded-xl transition overflow-hidden">
                        <!-- Gambar -->
                        <img src="{{ asset('storage/' . $item->poster) }}" 
                            alt="{{ $item->nama_kegiatan }}" 
                            class="w-36 h-24 object-cover flex-shrink-0">

                        <!-- Konten -->
                        <div class="p-2 flex flex-col justify-between">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">
                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->locale('id')->translatedFormat('d F Y') }}
                                </p>
                                <h3 class="text-md font-semibold text-gray-700 line-clamp-2">
                                    {{ $item->nama_kegiatan }}
                                </h3>
                                <p class="text-xs text-gray-600 line-clamp-2 mt-1">
                                    {{ Str::limit(strip_tags($item->deskripsi), 100, '...') }}
                                </p>
                            </div>
                            <a href="{{ route('users.agenda', $item->nama_kegiatan) }}" 
                            class="text-{{ $school->color }}-400 hover:text-{{ $school->color }}-600 text-xs font-medium mt-2">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">
                {{ $agenda->appends(request()->except('page'))->links('vendor.pagination.custom') }}
            </div>
        </div>
    </section>
@endsection