@extends('users.navbar')
@section('title', $school->school . ' - Lokasi Sekolah')

@section('content')
    <!-- Sosial Media -->
    <div class="max-w-7xl mx-auto px-6 mt-24">
        <nav class="flex space-x-4 text-gray-600">
            <a href="https://www.facebook.com/smkn4pyk" target="_blank" class="hover:text-{{ $school->color }}-600 transition"><i class="fab fa-facebook fa-lg"></i></a>
            <a href="https://www.instagram.com/smkn4pyk" target="_blank" class="hover:text-pink-500 transition"><i class="fab fa-instagram fa-lg"></i></a>
            <a href="https://x.com/smkn4pyk" target="_blank" class="hover:text-black transition"><i class="fab fa-x-twitter fa-lg"></i></a>
            <a href="https://www.tiktok.com/@smkn4pyk" target="_blank" class="hover:text-gray-900 transition"><i class="fab fa-tiktok fa-lg"></i></a>
            <a href="https://www.youtube.com/channel/UCWJuzkAF3bf25QDCsDICWsA" target="_blank" class="hover:text-red-600 transition"><i class="fab fa-youtube fa-lg"></i></a>
        </nav>
    </div>

    <!-- Breadcrumb -->
    <div class="max-w-7xl mx-auto px-6 text-xs text-gray-500 mt-3">
        <nav class="flex items-center space-x-1">
            <a href="{{ route('users.index') }}" class="hover:underline">Beranda</a>
            <span>/</span>
            <a href="#" class="hover:underline">Lokasi Sekolah</a>
            <span>/</span>
        </nav>
    </div>

    <!-- Main Content -->
     <!-- Main Content -->
    <div class="max-w-7xl mx-auto grid lg:grid-cols-3 gap-10 p-6 mt-8">
        
        <!-- Artikel -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-md p-6">
            <!-- Judul -->
            <h1 class="text-2xl md:text-3xl text-center font-extrabold text-gray-700 mb-4 border-b pb-3">Lokasi Sekolah</h1>

            <!-- Google Maps Responsive -->
            <div class="overflow-hidden rounded-xl mb-6">
                <iframe 
                    src="https://www.google.com/maps?q=-0.217410,100.599833&hl=id&z=16&output=embed"
                    class="w-full h-[300px] sm:h-[350px] md:h-[400px] lg:h-[500px] rounded-xl"
                    style="border:0;" allowfullscreen="" loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <!-- Info Alamat -->
            <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6 bg-white/80 backdrop-blur">
                <!-- Telepon -->
                <div class="flex items-start gap-3">
                    <div class="bg-green-100 text-green-600 p-3 rounded-xl">
                        <i class="fas fa-phone-alt text-lg"></i>
                    </div>
                    <div>
                        <h2 class="font-semibold text-gray-800">Telepon</h2>
                        <p class="text-gray-600 text-sm">+62 8123 4567 8901</p>
                    </div>
                </div>
                
                <!-- Alamat -->
                <div class="flex items-start gap-3">
                    <div class="bg-{{ $school->color }}-100 text-{{ $school->color }}-600 p-3 rounded-xl">
                        <i class="fas fa-map-marker-alt text-lg"></i>
                    </div>
                    <div>
                        <h2 class="font-semibold text-gray-800">Alamat</h2>
                        <p class="text-gray-600 text-sm">
                            Jl. Muchtar Latief, Padang Sikabu, Kec. Lamposi Tigo Nagori, Kota Payakumbuh, Sumatera Barat 26219
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-700 mb-4">Profil Sekolah</h2>
                <nav class="space-y-3">
                    <a href="{{ route('users.sejarah') }}" 
                        class="block text-sm font-medium text-gray-600 hover:text-blue-600 transition">
                        📜 Sejarah
                    </a>
                    <a href="{{ route('users.visi-misi') }}" 
                        class="block text-sm font-medium text-gray-600 hover:text-blue-600 transition">
                        🎯 Visi & Misi
                    </a>
                    <a href="{{ route('users.struktur') }}" 
                        class="block text-sm font-medium text-gray-600 hover:text-blue-600 transition">
                        🏫 Struktur Organisasi
                    </a>
                    <a href="{{ route('users.lokasi') }}" 
                        class="block text-sm font-medium text-gray-600 hover:text-blue-600 transition">
                        📍 Lokasi Sekolah
                    </a>
                </nav>
            </div>
        </div>
    </div>
@endsection