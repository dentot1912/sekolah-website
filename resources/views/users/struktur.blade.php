@extends('users.navbar')
@section('title', $school->school . ' - Struktur Sekolah')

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
            <a href="#" class="hover:underline">Struktur Organisasi</a>
            <span>/</span>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-3 gap-6 md:gap-10 p-4 md:p-6 mt-6 md:mt-8">
        
        <!-- Artikel -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-md p-4 sm:p-6">
            <!-- Judul -->
            <h1 class="text-2xl md:text-3xl text-center font-extrabold text-gray-700 mb-4 border-b pb-3">
                Struktur Organisasi
            </h1>

            <!-- Gambar Utama -->
            <div class="overflow-hidden rounded-xl mb-6">
                <img src="https://web.smkn4pyk.sch.id/wp-content/uploads/2024/12/Struktur-Organisasi.png" 
                    alt="Struktur Organisasi" 
                    class="w-full h-auto md:h-[500px] object-contain hover:scale-105 transition-transform duration-500">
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