@extends('users.navbar')
@section('title', $school->school . ' - Sejarah Sekolah')

@section('content')
    <!-- Header dengan Background -->
    <div class="relative w-full h-[70vh]">
        <img src="{{ asset('frontend/Gemini_Generated_Image_glfx8kglfx8kglfx.png') }}" 
             alt="Background Sekolah" 
             class="absolute inset-0 w-full h-full object-cover select-none">
        <div class="absolute inset-0 bg-black/50"></div>
        <div class="relative flex flex-col justify-center items-center h-full text-center text-white px-6">
            <h1 class="text-3xl md:text-4xl font-bold select-none">Sejarah Sekolah</h1>
        </div>
    </div>

    <!-- Cerita Sekolah -->
    <div class="max-w-7xl mx-auto px-6 py-12">
        <div class="text-gray-800 font-medium text-center leading-relaxed">
            {{ Str::limit(preg_replace('/<\/?div>/', '', strip_tags($school->sejarah)), 440, '...') }}
        </div>
        <div class="flex justify-center mt-6">
            <a href="{{ route('users.view-sejarah') }}" class="px-4 py-3 border border-{{ $school->color }}-400 text-{{ $school->color }}-400 text-xs font-bold rounded-lg hover:bg-gradient-to-br from-{{ $school->color }}-400 to-{{ $school->color }}-300 hover:text-white transition">
                Selengkapnya
            </a>
        </div>
    </div>

    <section class="max-w-7xl mx-auto px-6 py-10">
        <!-- Judul -->
        <h2 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
            Profil
        </h2>
        <div class="w-16 h-1 bg-gradient-to-br from-{{ $school->color }}-400 to-{{ $school->color }}-300 rounded-full mt-2"></div>

        <!-- Video -->
        <div class="mt-6 rounded-2xl border-2 border-{{ $school->color }}-300 shadow-lg overflow-hidden p-2">
            <iframe class="w-full h-[450px] md:h-[550px] rounded-2xl select-none" 
                src="https://www.youtube.com/embed/jOCA49SebzE"
                title="YouTube video player" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen>
            </iframe>
        </div>
    </section>

    <!-- Kepala Sekolah -->
    <section class="max-w-7xl mx-auto px-6 py-16">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <!-- Bagian Kiri -->
            <div>
                <h2 class="text-3xl font-bold mb-6 relative inline-block">
                    Kepala Sekolah
                    <span class="absolute -bottom-2 left-0 w-12 h-[6px] bg-gradient-to-br from-{{ $school->color }}-400 to-{{ $school->color }}-300 rounded-xl"></span>
                </h2>

                <p class="font-bold text-gray-900 mb-4">
                    N?A
                </p>

                <p class="text-gray-700 leading-relaxed mb-6">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Aut reiciendis vero dicta. Aut vero consequatur, possimus provident suscipit ab, adipisci quam labore illum omnis laborum, eum nihil explicabo atque velit.
                </p>
            </div>

            <!-- Bagian Kanan -->
            <div class="flex justify-center relative">
                <div class="relative">
                    <img src="{{ asset('userpage/kepalasekolah.png') }}" alt="Kepala Sekolah" class="mx-auto w-96 rounded">
                </div>
            </div>
        </div>
    </section>

    <!-- Galeri Sekolah -->
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-6">
        <h2 class="text-2xl font-semibold text-gray-800 mb-6">Galeri Sekolah</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            <div class="overflow-hidden rounded-xl shadow hover:shadow-lg transition cursor-pointer">
                <img src="{{ asset('frontend/galery-sekolah1.png') }}" 
                     class="w-full h-40 object-cover" 
                     alt="Galeri 1"
                     onclick="openModal(0)">
            </div>
            <div class="overflow-hidden rounded-xl shadow hover:shadow-lg transition cursor-pointer">
                <img src="{{ asset('frontend/galery-sekolah2.png') }}" 
                     class="w-full h-40 object-cover" 
                     alt="Galeri 2"
                     onclick="openModal(1)">
            </div>
            <div class="overflow-hidden rounded-xl shadow hover:shadow-lg transition cursor-pointer">
                <img src="{{ asset('frontend/galery-sekolah3.png') }}" 
                     class="w-full h-40 object-cover" 
                     alt="Galeri 3"
                     onclick="openModal(2)">
            </div>
            <div class="overflow-hidden rounded-xl shadow hover:shadow-lg transition cursor-pointer">
                <img src="{{ asset('frontend/galery-sekolah4.png') }}" 
                     class="w-full h-40 object-cover" 
                     alt="Galeri 4"
                     onclick="openModal(3)">
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="imageModal" 
    class="fixed inset-0 bg-black/90 flex flex-col items-center justify-center opacity-0 pointer-events-none transition-all duration-300 z-50 select-none">

    <!-- Tombol Close -->
    <span class="absolute top-6 right-6 text-gray-400 text-3xl cursor-pointer select-none" onclick="closeModal()">&times;</span>

    <!-- Tombol Prev / Next (Desktop only) -->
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
    <div class="flex-1 flex items-center justify-center px-4 pt-10 pb-4">
        <img id="modalImg" src="" 
            class="max-w-[90vw] max-h-[70vh] w-auto h-auto object-contain rounded-lg shadow-lg bg-black" />
    </div>

    <!-- Versi Mobile: Thumbnail selalu tampil di bawah -->
    <div id="thumbnailContainer" class="w-full overflow-x-auto flex gap-3 px-4 py-3 bg-black/50 md:hidden"></div>
</div>

<!-- Script -->
<script>
    let modal = document.getElementById('imageModal');
    let currentIndex = 0;
    let images = [
        "{{ asset('frontend/galery-sekolah1.png') }}",
        "{{ asset('frontend/galery-sekolah2.png') }}",
        "{{ asset('frontend/galery-sekolah3.png') }}",
        "{{ asset('frontend/galery-sekolah4.png') }}"
    ];

    function openModal(index) {
        currentIndex = index;
        document.getElementById("modalImg").src = images[currentIndex];
        document.getElementById("imageModal").classList.remove("opacity-0", "pointer-events-none");
        renderThumbnails();
        document.body.classList.add("overflow-hidden");
    }

    function closeModal() {
        document.body.classList.remove("overflow-hidden");
        document.getElementById("imageModal").classList.add("opacity-0", "pointer-events-none");
    }

    function prevImage() {
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        document.getElementById("modalImg").src = images[currentIndex];
        renderThumbnails();
    }

    function nextImage() {
        currentIndex = (currentIndex + 1) % images.length;
        document.getElementById("modalImg").src = images[currentIndex];
        renderThumbnails();
    }

    function renderThumbnails() {
        let container = document.getElementById("thumbnailContainer");
        container.innerHTML = "";
        images.forEach((src, index) => {
            let thumb = document.createElement("img");
            thumb.src = src;
            thumb.className = "w-20 h-16 object-cover rounded-md cursor-pointer border-2 transition " + 
                              (index === currentIndex ? "border-{{ $school->color }}-500" : "border-transparent hover:border-{{ $school->color }}-500");
            thumb.onclick = () => changeImage(index);
            container.appendChild(thumb);
        });
    }

    function changeImage(index) {
        currentIndex = index;
        document.getElementById("modalImg").src = images[currentIndex];
        renderThumbnails();
    }

    modal.addEventListener('click', (e) => {
        if(e.target === modal) closeModal();
    });
</script>

@endsection