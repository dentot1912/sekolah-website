@extends('users.navbar')
@section('title', $school->school . ' - Visi & Misi Sekolah')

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
            <a href="#" class="hover:underline">Visi & Misi</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-6 mt-12">
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-10 relative overflow-hidden">

        <!-- Efek Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-{{ $school->color }}-50 via-white to-purple-50 opacity-60 pointer-events-none"></div>

        <!-- Header -->
        <div class="relative text-center mb-12 md:data-aos='fade-down'">
            <h1 class="text-4xl font-extrabold text-gray-800 tracking-tight">Visi & Misi</h1>
            <p class="text-gray-500 max-w-2xl mx-auto mt-4">Visi, Misi, dan Tujuan {{ $school->school }} sebagai pedoman dalam menyelenggarakan pendidikan yang berkualitas</p>
            <div class="flex flex-wrap justify-center gap-4 text-sm text-gray-500 mt-3">
                <div class="flex items-center gap-1">
                    <i class="far fa-calendar-alt"></i>
                    <span>{{ \Carbon\Carbon::parse($vm->created_at)->locale('id')->isoFormat('dddd, D MMMM YYYY, HH:mm') }}</span>
                </div>
                <span class="hidden md:inline">•</span>
                <div class="flex items-center gap-1">
                    <i class="fas fa-edit"></i>
                    <span>{{ \Carbon\Carbon::parse($vm->updated_at)->format('d-m-Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Timeline -->
        <div class="space-y-12 relative">

            <!-- Garis timeline -->
            <div class="hidden md:block absolute left-5 top-0 bottom-0 w-1 bg-gradient-to-b from-{{ $school->color }}-200 via-green-200 to-yellow-200 rounded-full"></div>

            <!-- Visi -->
            <div class="relative flex md:items-start md:gap-5 flex-col md:flex-row md:data-aos='fade-right' md:data-aos-delay='100'">
                <div class="hidden md:flex w-12 h-12 items-center justify-center rounded-full bg-{{ $school->color }}-600 text-white shadow-lg z-10 shrink-0 transform hover:scale-110 transition">
                    <i class="fas fa-lightbulb text-lg"></i>
                </div>
                <div class="bg-gradient-to-r from-{{ $school->color }}-50 to-white p-7 rounded-2xl shadow-md w-full hover:shadow-lg transition transform hover:-translate-y-1">
                    <h2 class="text-xl font-bold text-{{ $school->color }}-700 mb-2">Visi</h2>
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $vm->visi }}</p>
                </div>
            </div>

            <!-- Misi -->
            <div class="relative flex md:items-start md:gap-5 flex-col md:flex-row md:data-aos='fade-left' md:data-aos-delay='200'">
                <div class="hidden md:flex w-12 h-12 items-center justify-center rounded-full bg-green-600 text-white shadow-lg z-10 shrink-0 transform hover:scale-110 transition">
                    <i class="fas fa-bullseye text-lg"></i>
                </div>
                <div class="bg-gradient-to-r from-green-50 to-white p-7 rounded-2xl shadow-md w-full hover:shadow-lg transition transform hover:-translate-y-1">
                    <h2 class="text-xl font-bold text-green-700 mb-2">Misi</h2>
                    <ul class="list-disc list-inside text-gray-700 leading-relaxed space-y-1">
                        @foreach(explode("\n", $vm->misi) as $misi)
                            @if(trim($misi) != "")
                                <li>{{ $misi }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Tujuan -->
            <div class="relative flex md:items-start md:gap-5 flex-col md:flex-row md:data-aos='fade-up' md:data-aos-delay='300'">
                <div class="hidden md:flex w-12 h-12 items-center justify-center rounded-full bg-yellow-500 text-white shadow-lg z-10 shrink-0 transform hover:scale-110 transition">
                    <i class="fas fa-flag-checkered text-lg"></i>
                </div>
                <div class="bg-gradient-to-r from-yellow-50 to-white p-7 rounded-2xl shadow-md w-full hover:shadow-lg transition transform hover:-translate-y-1">
                    <h2 class="text-xl font-bold text-yellow-700 mb-2">Tujuan</h2>
                    <ul class="list-disc list-inside text-gray-700 leading-relaxed space-y-1">
                        @foreach(explode("\n", $vm->tujuan) as $tujuan)
                            @if(trim($tujuan) != "")
                                <li>{{ $tujuan }}</li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Tambahkan AOS -->
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    if (window.innerWidth >= 768) { // hanya aktif di desktop
        AOS.init({
            once: true,
            duration: 900,
            easing: 'ease-in-out'
        });
    }
</script>
@endsection
