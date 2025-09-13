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
            <a href="#" class="hover:underline">Profil Sekolah</a>
            <span class="mx-1">/</span>
            <a href="{{ route('users.viewall', ['category' => 'berita']) }}" class="hover:underline">Sejarah</a>
            <span class="mx-1">/</span>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto grid lg:grid-cols-3 gap-10 p-6 mt-8">
        
        <!-- Artikel -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-md p-6">
            <!-- Judul -->
            <h1 class="text-2xl md:text-3xl text-center font-extrabold text-gray-700 mb-4 border-b pb-3">Sejarah Sekolah</h1>

            <!-- Gambar Utama -->
            <div class="overflow-hidden rounded-xl mb-6">
                <img src="{{ asset('frontend/Gemini_Generated_Image_glfx8kglfx8kglfx.png') }}" 
                    alt="Sejarah Image" 
                    class="w-full h-80 object-cover hover:scale-105 transition-transform duration-500">
            </div>

            <!-- Isi Artikel -->
            <p class="text-gray-700 leading-relaxed text-justify whitespace-pre-line">
                {!! str_replace(['<div>', '</div>'], ['', "\n"], $school->sejarah) !!}
            </p>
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