@extends('users.navbar')
@section('title', $school->school . ' - Program Keahlian')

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
            <a href="#" class="hover:underline">Program Keahlian</a>
            <span>/</span>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-6 mt-6">
        <div class="bg-white rounded-2xl shadow-md overflow-hidden">
            <!-- Gambar -->
            <div class="flex justify-center mt-6">
                <img src="{{ asset('storage/' . $keahlian->logo_program) }}" 
                    alt="{{ $keahlian->nama_program }}" 
                    class="w-64 h-64 object-cover">
            </div>

            <!-- Konten -->
            <div class="p-6 text-center">
                <h1 class="text-xl md:text-3xl font-bold text-gray-800 mb-3">{{ $keahlian->nama_program }}</h1>
                
                <div class="flex flex-wrap justify-center items-center text-xs text-gray-500 mb-4 gap-x-2 gap-y-1">
                    <div class="flex items-center gap-1">
                        <i class="far fa-calendar-alt"></i>
                        <span>{{ \Carbon\Carbon::parse($keahlian->created_at)->locale('id')->isoFormat('dddd, D MMMM YYYY, HH:mm') }}</span>
                    </div>

                    <span class="hidden md:inline">•</span> <!-- titik hanya muncul di layar medium ke atas -->

                    <div class="flex items-center gap-1">
                        <i class="fas fa-edit"></i>
                        <span>Update: {{ \Carbon\Carbon::parse($keahlian->updated_at)->format('d-m-Y') }}</span>
                    </div>
                </div>
                <hr class="border-gray-200 mb-4">
                <p class="text-gray-700 leading-relaxed whitespace-pre-line text-left">
                    {!! str_replace(['<div>', '</div>'], ['', "\n"], $keahlian->keterangan_program) !!}
                </p>
            </div>
        </div>
    </div>
</div>

@endsection
