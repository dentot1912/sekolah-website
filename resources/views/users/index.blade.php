@extends('users.navbar')

@section('content')
    <link rel="stylesheet" href="{{ asset('frontend/slider.css') }}">

    <section class="slider-container">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                @forelse($slider as $sliders)
                    <a href="{{ $sliders->judul }}" target="_blank" class="swiper-slide">
                        <img src="{{ asset('storage/' . $sliders->gambar) }}" alt="Mountain Landscape" class="slide-image object-top" width="1920" height="1080">
                    </a>
                @empty
                    <p>Tidak ada slider</p>
                @endforelse
            </div>
            
            <div class="swiper-pagination [&_.swiper-pagination-bullet-active]:bg-{{ $school->color }}-400"></div>
        </div>
    </section>
    
    <!-- Sambutan -->
    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 transition-all duration-1000 ease-in-out">
            <div class="grid md:grid-cols-2 gap-8">
                <!-- Sambutan Kepala Sekolah -->
                <div class="bg-white cursor-pointer shadow rounded-lg overflow-hidden transform transition-all duration-1000 ease-in-out hover:shadow-lg">
                    <div class="relative group overflow-hidden">
                        <!-- Label -->
                        <span class="absolute hidden md:block top-4 left-4 bg-gradient-to-r from-{{ $school->color }}-400 to-{{ $school->color }}-300 text-white text-xs px-3 py-1 rounded font-semibold z-10">
                            Sambutan Kepala Sekolah
                        </span>
                        <!-- Gambar -->
                        <a href="{{ route('users.sambutan') }}">
                            <img src="{{ asset('userpage/kepalasekolah.png') }}" 
                                title="Sambutan Kepala Sekolah"
                                alt="Sambutan Kepala Sekolah" 
                                class="w-full h-64 object-cover object-top transform transition-transform duration-1000 group-hover:scale-125">
                        </a>
                    </div>
                    <div class="p-6">
                        <h3 class="text-sm font-bold mb-2">Sambutan Kepala Sekolah</h3>
                        <p class="text-gray-700 text-xs leading-relaxed">
                            Perkembangan Ilmu Pengetahuan dan Teknologi dari tahun ke tahun harus diakui terus mengalami peningkatan dan ini adalah bukti dari proses pendidikan yang dilakukan pada setiap jenjang pendidikan dan nyata dalam dunia kerja dewasa ini.
                            Dari perkembangan ini kita dibawa untuk mampu beradaptasi, berprestasi dan bersaing di era kompetitif ini...
                        </p>
                    </div>
                </div>

                <!-- Sorotan -->
                <div class="bg-white cursor-pointer shadow rounded-lg overflow-hidden transform transition-all duration-1000 ease-in-out hover:shadow-lg">
                    <div class="relative group overflow-hidden">
                        <!-- Label -->
                        <span class="absolute hidden md:block top-4 left-4 bg-gradient-to-r from-{{ $school->color }}-400 to-{{ $school->color }}-300 text-white text-xs px-3 py-1 rounded font-semibold z-10">
                            Sorotan
                        </span>
                        <!-- Gambar -->
                        <a href="#">
                            <img src="{{ asset('userpage/kepalasekolah.png') }}" 
                                alt="Museum ITB" 
                                class="w-full h-64 object-cover object-top transform transition-transform duration-1000 group-hover:scale-125">
                        </a>
                    </div>
                    <div class="p-6">
                        <h3 class="text-md font-bold mb-2">N/A</h3>
                        <p class="text-gray-700 text-xs leading-relaxed">
                            Lorem ipsum, dolor sit amet consectetur adipisicing elit. Doloremque, aspernatur nobis laboriosam fuga ad ipsa esse voluptatum magni tempore accusamus dolorum eius, obcaecati voluptas quae ipsum sequi, officiis temporibus! Eum!...
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Judul -->
            <h2 class="text-3xl font-bold mb-8 relative inline-block">
                Berita Utama
                <span class="absolute left-0 -bottom-2 w-12 h-1 bg-gradient-to-br from-{{ $school->color }}-400 to-{{ $school->color }}-300"></span>
            </h2>

            <!-- Grid Berita -->
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                @forelse($berita_utama as $hotnews)
                    <div class="group rounded-lg overflow-hidden shadow hover:shadow-lg transition duration-300">
                        <div class="overflow-hidden relative">
                            <a href="{{ route('users.berita', $hotnews->nama_berita) }}">
                                <img src="{{ asset('storage/' . $hotnews->gambar_utama) }}"
                                    alt="{{ asset('storage/' . $hotnews->nama_berita) }}"
                                    class="w-full h-80 object-cover transform group-hover:scale-125 transition duration-1000 cursor-pointer ease-in-out">
                            </a>
                            <div class="absolute bottom-0 bg-gradient-to-t from-black/70 to-transparent w-full p-4">
                                <h3 class="text-white font-semibold text-sm">
                                    {{ $hotnews->nama_berita }}
                                </h3>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>Tidak ada berita utama</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="bg-white py-12">
        <div class="max-w-7xl mx-auto px-6">
            <!-- Judul -->
            <h2 class="text-3xl font-bold mb-8 relative inline-block">
                Berita Terbaru
                <span class="absolute left-0 -bottom-2 w-12 h-1 bg-gradient-to-br from-{{ $school->color }}-400 to-{{ $school->color }}-300"></span>
            </h2>

            <!-- Grid Berita -->
            <div class="grid md:grid-cols-4 gap-8">
                <!-- Card -->
                @forelse($berita_terbaru as $news)
                    <div class="group rounded-2xl overflow-hidden bg-white shadow-md hover:shadow-2xl transition-all duration-500">
                        <!-- Image -->
                        <div class="relative w-full aspect-[16/9] overflow-hidden">
                            <a href="{{ route('users.berita', $news->nama_berita) }}">
                                <img src="{{ asset('storage/' . $news->gambar_utama) }}"
                                    alt="{{ $news->nama_berita }}"
                                    class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                <!-- Gradient Overlay -->
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-70 group-hover:opacity-90 transition"></div>
                                <!-- Label -->
                                <span class="absolute top-3 left-3 px-2 py-1 text-[10px] font-bold rounded-lg bg-gradient-to-r from-{{ $school->color }}-400 to-{{ $school->color }}-300 text-white shadow">
                                    Utama
                                </span>
                            </a>
                        </div>

                        <!-- Content -->
                        <div class="p-4">
                            <a href="{{ route('users.berita', $news->nama_berita) }}" 
                            class="text-base font-bold text-gray-900 group-hover:text-{{ $school->color }}-400 line-clamp-2 transition">
                                {{ $news->nama_berita }}
                            </a>
                            <div class="flex items-center gap-2 mt-3 text-xs text-gray-500">
                                <i class="fas fa-calendar-day text-{{ $school->color }}-400"></i>
                                <span class="font-medium">
                                    {{ \Carbon\Carbon::parse($news->created_at)->locale('id')->translatedFormat('d F Y') }}
                                </span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 italic">Tidak ada berita terbaru</p>
                @endforelse
            </div>
            <div class="flex justify-end mt-8">
                <a href="{{ route('users.viewall', ['category' => 'berita']) }}" class="px-4 py-3 border border-{{ $school->color }}-400 text-{{ $school->color }}-400 text-xs font-bold rounded-lg hover:bg-gradient-to-br from-{{ $school->color }}-400 to-{{ $school->color }}-300 hover:text-white transition">
                    Selengkapnya
                </a>
            </div>
        </div>
    </section>

    <section class="bg-gray-50 py-12">
        <div class="container max-w-7xl mx-auto px-6">
            <!-- Judul -->
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900">Agenda</h2>
            </div>

            <!-- Grid Agenda -->
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Card -->
                @forelse($agenda as $agendas)
                    @php
                        $tanggal = \Carbon\Carbon::parse($agendas->tanggal_mulai);
                    @endphp
                    <div class="bg-white rounded-2xl shadow-md hover:shadow-xl transition-all duration-300 p-5 flex gap-4 items-center">
                        <!-- Tanggal -->
                        <div class="flex flex-col items-center justify-center bg-gradient-to-br from-{{ $school->color }}-400 to-{{ $school->color }}-300 text-white rounded-xl px-5 py-4 shadow">
                            <div class="text-3xl font-extrabold">{{ $tanggal->format('d') }}</div>
                            <div class="text-sm uppercase font-semibold text-white tracking-wide">{{ $tanggal->format('M') }}</div>
                        </div>
                        <!-- Info -->
                        <div class="flex-1">
                            <a href="{{ route('users.agenda', $agendas->nama_kegiatan) }}" 
                            class="block text-sm line-clamp-2 font-bold text-gray-800 hover:underline transition">
                                {{ Str::limit(strip_tags($agendas->nama_kegiatan), 50) }}
                            </a>
                            <p class="text-xs text-gray-500 mt-1">
                                📍 {{ $agendas->tempat }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl shadow-md p-5 flex gap-4 items-center">
                        <div class="flex flex-col items-center justify-center bg-gray-300 text-white rounded-xl px-5 py-4 shadow">
                            <div class="text-3xl font-extrabold">00</div>
                            <div class="text-sm uppercase font-semibold text-yellow-300 tracking-wide">---</div>
                        </div>
                        <div class="flex-1">
                            <span class="block text-lg font-bold text-gray-800">
                                Tidak ada agenda saat ini
                            </span>
                            <p class="text-sm text-gray-500 mt-1">
                                📍 N/A
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>
            <div class="flex justify-end mt-8">
                <a href="{{ route('users.viewagenda') }}" class="px-4 py-3 border border-{{ $school->color }}-400 text-{{ $school->color }}-400 text-xs font-bold rounded-lg hover:bg-gradient-to-br from-{{ $school->color }}-400 to-{{ $school->color }}-300 hover:text-white transition">
                    Selengkapnya
                </a>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const swiper = new Swiper('.mySwiper', {
                direction: 'horizontal',
                loop: true,
                speed: 1000,
                autoplay: {
                    delay: 6000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.swiper-pagination',
                    clickable: true,
                },
                effect: 'fade',
                fadeEffect: {
                    crossFade: true
                }
            });
        });
    </script>
@endsection