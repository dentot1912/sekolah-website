@extends('users.navbar')
@section('title', $school->school . ' - Berita Sekolah')

@section('content')
    <style>
        .gradient-border::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(to bottom, #60a5fa, #93c5fd);
            border-radius: 8px 8px 0 0;
        }
        
        .news-item {
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .news-item:hover {
            transform: translateX(5px);
            background-color: #f8fafc;
        }
        
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        .time-ago {
            font-size: 0.75rem;
            color: #64748b;
        }
        
        .category-tag {
            font-size: 0.7rem;
            padding: 2px 8px;
            border-radius: 12px;
            background-color: #e0e7ff;
            color: #3730a3;
        }
        
        .view-count {
            font-size: 0.75rem;
            color: #64748b;
        }
        
        .shadow-soft {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }
    </style>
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
            <a href="{{ route('users.viewall', ['category' => 'berita']) }}" class="hover:underline">Berita</a>
            <span class="mx-1">/</span>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-8">   
        <!-- Artikel -->
        <div class="md:col-span-2 p-6 rounded">
            <h1 class="text-2xl font-bold text-gray-600 mb-2 capitalize">{{ $berita->nama_berita }}</h1>
            <p class="text-gray-600 text-sm mb-4">
                {{ \Carbon\Carbon::parse($berita->created_at)->locale('id')->isoFormat('dddd, D - MMMM - YYYY, HH:mm:ss') }}
                - (update: {{ \Carbon\Carbon::parse($berita->updated_at)->format('d-m-Y') }})
            </p>
            <hr class="border-gray-300 mb-4">

            <!-- Gambar Utama -->
            @if($gambarUtama)
                <img src="{{ asset('storage/' . $gambarUtama) }}" alt="News Image" class="w-full mb-4 rounded">
            @endif
            
            <!-- Other Images -->
            @if(!empty($otherImages))
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 mt-4">
                    @foreach(array_slice($otherImages, 0, 10) as $index => $img)
                        <div class="overflow-hidden rounded-lg cursor-pointer group">
                            <img src="{{ asset('storage/' . $img) }}" 
                                alt="Other News Image"
                                class="w-full h-32 object-cover transform transition duration-500 group-hover:scale-110"
                                onclick="openModal({{ $index }})"
                                data-src="{{ asset('storage/' . $img) }}">
                        </div>
                    @endforeach
                </div>

                <!-- Modal -->
                <div id="imageModal" 
                    class="fixed inset-0 bg-black/80 flex flex-col items-center justify-center opacity-0 scale-100 pointer-events-none transition-all duration-300 z-50 select-none">

                    <!-- Tombol Close -->
                    <span class="absolute top-6 right-6 text-gray-400 text-3xl cursor-pointer select-none" onclick="closeModal()">&times;</span>

                    <!-- Tombol Prev / Next (Hanya tampil di desktop) -->
                    <button class="absolute left-4 text-gray-400 text-lg top-1/2 -translate-y-1/2 
                                select-none bg-gray-700 px-3 py-1 rounded-lg border border-gray-500 
                                hover:bg-gray-800 hidden md:block"
                            onclick="prevImage()">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>

                    <button class="absolute right-4 text-gray-400 text-lg top-1/2 -translate-y-1/2 
                                select-none bg-gray-700 px-3 py-1 rounded-lg border border-gray-500 
                                hover:bg-gray-800 hidden md:block"
                            onclick="nextImage()">
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    <!-- Gambar utama -->
                    <img id="modalImg" src="" 
                        class="max-w-[90vw] max-h-[80vh] w-auto h-auto object-contain rounded-lg shadow-lg transition-transform duration-300 bg-black" />

                    <!-- Versi Mobile: Thumbnail klikable -->
                    <div class="w-full overflow-x-auto flex gap-3 mt-4 px-4 md:hidden fixed bottom-0 left-0 py-2 shadow-lg z-50">
                        @foreach(array_slice($otherImages, 0, 10) as $index => $img)
                            <img src="{{ asset('storage/' . $img) }}" 
                                class="w-24 h-20 object-cover rounded-md cursor-pointer border-2 border-transparent hover:border-{{ $school->color }}-500 transition"
                                onclick="changeImage('{{ asset('storage/' . $img) }}', {{ $index }})">
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Keterangan Berita -->
            <p class="text-gray-800 leading-relaxed whitespace-pre-line">
                {!! str_replace(['<div>', '</div>'], ['', "\n"], $berita->keterangan_berita) !!}
            </p>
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
                    @forelse($terbaru as $index => $news)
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
    <script>
        const modal = document.getElementById('imageModal');
        const modalImg = document.getElementById('modalImg');
        let currentIndex = 0;
        let images = [];

        function openModal(index) {
            images = document.querySelectorAll('[data-src]');
            currentIndex = index;
            modalImg.src = images[currentIndex].dataset.src;

            modal.classList.remove('opacity-0', 'pointer-events-none');
            modal.classList.add('opacity-100');
            document.body.classList.add("overflow-hidden");
        }

        function closeModal() {
            modal.classList.add('opacity-0', 'pointer-events-none');
            modal.classList.remove('opacity-100');
            document.body.classList.remove("overflow-hidden");
        }

        function nextImage() {
            currentIndex = (currentIndex + 1) % images.length;
            modalImg.src = images[currentIndex].dataset.src;
        }

        function prevImage() {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            modalImg.src = images[currentIndex].dataset.src;
        }

        function changeImage(src, index) {
            document.getElementById("modalImg").src = src;
            currentIndex = index;
        }

        // Klik di luar gambar untuk tutup modal
        modal.addEventListener('click', (e) => {
            if(e.target === modal) closeModal();
        });

        // Animasi hover gambar
        images?.forEach(img => {
            img.classList.add('transition-transform', 'duration-300', 'hover:scale-105');
        });
    </script>
@endsection