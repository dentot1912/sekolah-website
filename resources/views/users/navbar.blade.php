<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Website resmi {{ $school->school }}. Informasi sekolah, berita terbaru, program keahlian, dan layanan untuk siswa, guru, serta masyarakat.">
    <title>@yield('title', $school->school)</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous"/>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/logoh-removebg.png') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('frontend/logoh-removebg.png') }}">
    <link rel="stylesheet" href="{{ asset('frontend/style.css') }}">
    <link rel="preload" as="image" href="{{ asset('frontend/logoh-removebg.png') }}">
</head>
<body class="bg-gray-50 overflow-hidden">
    <!-- Loading Screen -->
    <div id="loading-screen" class="fixed inset-0 flex flex-col items-center justify-center z-[60] bg-gradient-to-r from-gray-100 to-gray-50">
        <div class="logo-container">
            <div class="logo-icon">
            <img 
                    class="w-64 h-64 logo-fade" 
                    src="{{ asset('frontend/logoh-removebg.png') }}" 
                    alt="{{ $school->school }}" 
                    loading="eager"
                >
            </div>
        </div>
    </div>

    <!-- Navbar -->
    <nav class="bg-white shadow-md fixed top-0 w-full z-50" x-data="{ open:false }">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-6 py-4">
            <!-- Logo -->
            <div class="flex flex-wrap items-center gap-2">
                <img 
                    class="w-10 h-10 logo-fade" 
                    src="{{ asset('frontend/logo-binary-coding-space.png') }}" 
                    alt="{{ $school->school }}" 
                    loading="eager"
                >
                <p class="text-{{ $school->color }}-400 font-semibold text-sm">{{ $school->school }}</p>
            </div>

            <!-- Menu Desktop -->
            <div class="hidden md:flex items-center space-x-6">
                <a href="{{ route('users.index') }}"
                    class="relative text-sm font-semibold {{ Request::is('/') ? 'text-' . $school->color . '-400' : 'text-gray-700 hover:text-' . $school->color . '-400' }} transition">
                        Home
                        <span class="absolute left-0 -bottom-1 h-0.5 bg-gradient-to-r from-{{ $school->color }}-400 to-{{ $school->color }}-300 transition-all duration-300 {{ Request::is('/') ? 'w-full' : 'w-0' }}"></span>
                </a>

                <!-- Profil Sekolah -->
                <div class="relative" x-data="{ open:false }">
                    <button @click="open = !open"
                            class="flex items-center gap-2 text-sm font-semibold text-gray-700 hover:text-{{ $school->color }}-400 transition">
                        Profil Sekolah
                        <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transform transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" @click.away="open = false"
                        x-transition
                        class="absolute left-0 mt-2 w-56 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
                        <a href="{{ route('users.sejarah') }}" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 text-sm">Sejarah</a>
                        <a href="{{ route('users.visi-misi') }}" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 text-sm">Visi & Misi</a>
                        <a href="{{ route('users.struktur') }}" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 text-sm">Struktur Organisasi</a>
                        <a href="{{ route('users.lokasi') }}" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 text-sm">Lokasi Sekolah</a>
                    </div>
                </div>

                <!-- Program Keahlian -->
                <div class="relative" x-data="{ open:false }">
                    <button @click="open = !open"
                            class="flex items-center gap-2 text-sm font-semibold text-gray-700 hover:text-{{ $school->color }}-400 transition">
                        Program Keahlian
                        <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transform transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" @click.away="open = false"
                        x-transition
                        class="absolute left-0 mt-2 w-56 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
                        @forelse($program as $jurusan)
                            <a href="{{ route('users.keahlian', $jurusan->nama_program) }}" class="block px-4 py-2 text-gray-700 text-sm hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400">
                                {{ $jurusan->nama_program }}
                            </a>
                        @empty
                            <p class="px-4 py-2 text-sm text-gray-400">Tidak ada data</p>
                        @endforelse
                    </div>
                </div>

                <!-- Layanan -->
                <div class="relative" x-data="{ open:false }">
                    <button @click="open = !open"
                            class="flex items-center gap-2 text-sm font-semibold text-gray-700 hover:text-{{ $school->color }}-400 transition">
                        Layanan
                        <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transform transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" @click.away="open = false"
                        x-transition
                        class="absolute left-0 mt-2 w-56 bg-white border border-gray-200 rounded-xl shadow-lg overflow-hidden">
                        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 text-sm">Perpustakaan</a>
                        <a href="https://bk.smkn4pyk.sch.id/" target="_blank" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 text-sm">Bimbingan Konseling</a>
                        <a href="https://skl.smkn4pyk.sch.id/" target="_blank" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 text-sm">Kelulusan Siswa</a>
                        <a href="https://bkk.smkn4pyk.sch.id/home/alumni" target="_blank" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 text-sm">Alumni</a>
                    </div>
                </div>
            </div>

            <!-- Hamburger -->
            <button @click="open = !open" class="md:hidden text-gray-700 focus:outline-none">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div x-show="open" x-transition
            x-init="$watch('open', val => { document.body.classList.toggle('overflow-hidden', val) })"
            class="fixed inset-0 bg-white z-40 md:hidden overflow-y-auto">
            <div class="px-6 py-6 space-y-4">
                <!-- Header -->
                <div class="flex justify-between items-center mb-4">
                    <div class="flex items-center gap-3">
                        <img 
                            class="w-12 h-12 logo-fade" 
                            src="{{ asset('frontend/logo-binary-coding-space.png') }}" 
                            alt="{{ $school->school }}" 
                            loading="eager"
                        >
                        <p class="text-{{ $school->color }}-400 font-semibold text-base">{{ $school->school }}</p>
                    </div>
                    <button @click="open = false" class="text-2xl text-gray-700">✕</button>
                </div>

                <!-- Links -->
                <a href="{{ route('users.index') }}" class="block px-4 py-2 rounded-lg font-medium text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400">Home</a>

                <!-- Profil Sekolah -->
                <div x-data="{ open1:false }">
                    <button @click="open1 = !open1" class="w-full flex justify-between items-center px-4 py-2 rounded-lg font-medium text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400">
                        Profil Sekolah
                        <svg :class="open1 ? 'rotate-180' : ''" class="w-4 h-4 transform transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open1" x-transition class="mt-2 pl-4 space-y-2">
                        <a href="{{ route('users.sejarah') }}" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 rounded-lg">Sejarah</a>
                        <a href="{{ route('users.visi-misi') }}" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 rounded-lg">Visi & Misi</a>
                        <a href="{{ route('users.struktur') }}" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 rounded-lg">Struktur Organisasi</a>
                        <a href="{{ route('users.lokasi') }}" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 rounded-lg">Lokasi Sekolah</a>
                    </div>
                </div>

                <!-- Program Keahlian -->
                <div x-data="{ open2:false }">
                    <button @click="open2 = !open2" class="w-full flex justify-between items-center px-4 py-2 rounded-lg font-medium text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400">
                        Program Keahlian
                        <svg :class="open2 ? 'rotate-180' : ''" class="w-4 h-4 transform transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open2" x-transition class="mt-2 pl-4 space-y-2">
                        @forelse($program as $kejuruan)
                            <a href="{{ route('users.keahlian', $kejuruan->nama_program) }}" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 rounded-lg">
                                {{ $kejuruan->nama_program }}
                            </a>
                        @empty
                            <p class="px-4 py-2 text-sm text-gray-400">Tidak ada data</p>
                        @endforelse
                    </div>
                </div>

                <!-- Layanan -->
                <div x-data="{ open3:false }">
                    <button @click="open3 = !open3" class="w-full flex justify-between items-center px-4 py-2 rounded-lg font-medium text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400">
                        Layanan
                        <svg :class="open3 ? 'rotate-180' : ''" class="w-4 h-4 transform transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open3" x-transition class="mt-2 pl-4 space-y-2">
                        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 rounded-lg">Perpustakaan</a>
                        <a href="https://bk.smkn4pyk.sch.id/" target="_blank" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 rounded-lg">Bimbingan Konseling</a>
                        <a href="https://skl.smkn4pyk.sch.id/" target="_blank" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 rounded-lg">Kelulusan Siswa</a>
                        <a href="https://bkk.smkn4pyk.sch.id/home/alumni" target="_blank" class="block px-4 py-2 text-gray-700 hover:bg-{{ $school->color }}-50 hover:text-{{ $school->color }}-400 rounded-lg">Alumni</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="bg-gray-50 border-t mt-16">
        <div class="max-w-7xl mx-auto px-6 py-12">
            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-5 text-sm gap-4 text-gray-700">
                <!-- Profil Sekolah -->
                <div x-data="{ open: false }" class="md:block">
                    <h3 @click="open = !open" 
                        :class="open ? 'border-b border-gray-800' : 'border-b border-gray-200 md:border-none'"
                        class="font-semibold mb-4 md:mb-1 text-gray-600 text-base md:text-sm py-2 flex justify-between items-center cursor-pointer">
                        Profil Sekolah
                        <span class="md:hidden">
                            <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transform transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </h3>
                    <ul x-ref="menu1"
                        :style="open ? 'max-height:' + $refs.menu1.scrollHeight + 'px' : 'max-height:0px'"
                        class="overflow-hidden transition-all duration-500 ease-in-out space-y-2 md:overflow-visible md:max-h-full md:block">
                        <li><a href="{{ route('users.sejarah') }}" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">Sejarah</a></li>
                        <li><a href="{{ route('users.visi-misi') }}" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">Visi & Misi</a></li>
                        <li><a href="{{ route('users.struktur') }}" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">Struktur Organisasi</a></li>
                        <li><a href="{{ route('users.lokasi') }}" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">Lokasi Sekolah</a></li>
                    </ul>
                </div>

                <!-- Penerimaan -->
                <div x-data="{ open: false }" class="md:block">
                    <h3 @click="open = !open" 
                        :class="open ? 'border-b border-gray-800' : 'border-b border-gray-200 md:border-none'"
                        class="font-semibold mb-4 md:mb-1 text-gray-600 text-base md:text-sm py-2 flex justify-between items-center cursor-pointer">
                        Penerimaan Peserta Didik
                        <span class="md:hidden">
                            <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transform transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </h3>
                    <ul x-ref="menu2"
                        :style="open ? 'max-height:' + $refs.menu2.scrollHeight + 'px' : 'max-height:0px'"
                        class="overflow-hidden transition-all duration-500 ease-in-out space-y-2 md:overflow-visible md:max-h-full md:block">
                        <li><a target="_blank" href="https://spmb.sumbarprov.go.id/" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">PPDB Online</a></li>
                        <li><a target="_blank" href="https://bantuan.ppdb.id/ch06/6-2-pendaftaran.html" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">Panduan Pendaftaran</a></li>
                        <li><a href="#" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">Beasiswa</a></li>
                        <li><a href="#" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">FAQ</a></li>
                    </ul>
                </div>

                <!-- Program Keahlian -->
                <div x-data="{ open: false }" class="md:block">
                    <h3 @click="open = !open" 
                        :class="open ? 'border-b border-gray-800' : 'border-b border-gray-200 md:border-none'"
                        class="font-semibold mb-4 md:mb-1 text-gray-600 text-base md:text-sm py-2 flex justify-between items-center cursor-pointer">
                        Program Keahlian
                        <span class="md:hidden">
                            <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transform transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </h3>
                    <ul x-ref="menu3"
                        :style="open ? 'max-height:' + $refs.menu3.scrollHeight + 'px' : 'max-height:0px'"
                        class="overflow-hidden transition-all duration-500 ease-in-out space-y-2 md:overflow-visible md:max-h-full md:block">
                        @forelse($program as $kejuruan)
                            <li><a href="{{ route('users.keahlian', $kejuruan->nama_program) }}" class="capitalize hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">{{ $kejuruan->nama_program }}</a></li>
                        @empty
                            <li class="text-gray-500">Tidak ada data saat ini</li>
                        @endforelse
                    </ul>
                </div>

                <!-- Layanan -->
                <div x-data="{ open: false }" class="md:block">
                    <h3 @click="open = !open" 
                        :class="open ? 'border-b border-gray-800' : 'border-b border-gray-200 md:border-none'"    
                        class="font-semibold mb-4 md:mb-1 text-gray-600 text-base md:text-sm py-2 flex justify-between items-center cursor-pointer">
                        Layanan
                        <span class="md:hidden">
                            <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transform transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </h3>
                    <ul x-ref="menu4"
                        :style="open ? 'max-height:' + $refs.menu4.scrollHeight + 'px' : 'max-height:0px'"
                        class="overflow-hidden transition-all duration-500 ease-in-out space-y-2 md:overflow-visible md:max-h-full md:block">
                        <li><a href="#" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">Perpustakaan</a></li>
                        <li><a href="https://bk.smkn4pyk.sch.id/" target="_blink" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">Bimbingan Konseling</a></li>
                        <li><a href="https://skl.smkn4pyk.sch.id/" target="_blank" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">Kelulusan Siswa</a></li>
                        <li><a href="https://bkk.smkn4pyk.sch.id/home/alumni" target="_blank" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">Alumni</a></li>
                    </ul>
                </div>

                <!-- Prestasi -->
                <div x-data="{ open: false }" class="md:block">
                    <h3 @click="open = !open" 
                        :class="open ? 'border-b border-gray-800' : 'border-b border-gray-200 md:border-none'"    
                        class="font-semibold mb-4 md:mb-1 text-gray-600 text-base md:text-sm py-2 flex justify-between items-center cursor-pointer">
                        Prestasi
                        <span class="md:hidden">
                            <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transform transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </h3>
                    <ul x-ref="menu5"
                        :style="open ? 'max-height:' + $refs.menu5.scrollHeight + 'px' : 'max-height:0px'"
                        class="overflow-hidden transition-all duration-500 ease-in-out space-y-2 md:overflow-visible md:max-h-full md:block">
                        <li><a href="{{ route('users.viewall', ['category' => 'prestasi']) }}" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">Akademik</a></li>
                        <li><a href="{{ route('users.viewall', ['category' => 'prestasi']) }}" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">Non-Akademik</a></li>
                        <li><a href="{{ route('users.viewall', ['category' => 'prestasi']) }}" class="hover:text-{{ $school->color }}-400 text-md md:text-xs font-medium md:font-normal transition">Kegiatan Siswa</a></li>
                    </ul>
                </div>
            </div>

            <!-- Social & Copyright -->
            <div class="mt-12 md:mt-48 pt-8 md:border-t">
                <div class="flex justify-center space-x-6 text-gray-600 text-2xl mb-6">
                    <a aria-label="Facebook" href="https://www.facebook.com/smkn4pyk" target="_blank" class="hover:text-{{ $school->color }}-400 transition"><i class="fab fa-facebook"></i></a>
                    <a aria-label="Instagram" href="https://www.instagram.com/smkn4pyk" target="_blank" class="hover:text-pink-500 transition"><i class="fab fa-instagram"></i></a>
                    <a aria-label="Twitter" href="https://x.com/smkn4pyk" target="_blank" class="hover:text-black transition"><i class="fab fa-x-twitter"></i></a>
                    <a aria-label="Tiktok" href="https://www.tiktok.com/@smkn4pyk" target="_blank" class="hover:text-gray-900 transition"><i class="fab fa-tiktok"></i></a>
                    <a aria-label="Youtube" href="https://www.youtube.com/channel/UCWJuzkAF3bf25QDCsDICWsA" target="_blank" class="hover:text-red-600 transition"><i class="fab fa-youtube"></i></a>
                </div>
                <p class="text-center text-sm text-gray-500">&copy; {{ \Carbon\Carbon::now()->year }} {{ $school->school }}. Seluruh Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>

    <button id="backToTop" aria-label="backTop"
        class="hidden fixed bottom-6 right-6 text-gray-800 px-4 py-3 text-xs rounded-lg shadow-lg 
        transition-colors duration-300">
        <i class="fa-solid fa-arrow-up"></i>
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                let loadingScreen = document.getElementById('loading-screen');
                loadingScreen.classList.add('fade-out');
                
                // Hapus dari DOM setelah transisi selesai
                setTimeout(function() {
                    loadingScreen.style.display = 'none';
                    document.body.classList.remove('overflow-hidden');
                }, 600); // sesuai durasi transition
            }, 600); // waktu loading
        });

        // saat scroll
        const backToTop = document.getElementById("backToTop");
        window.addEventListener("scroll", () => {
            if (window.scrollY > 200) { 
                backToTop.classList.remove("hidden");
            } else {
                backToTop.classList.add("hidden");
            }
            });

            // klik untuk scroll ke atas
            backToTop.addEventListener("click", () => {
            window.scrollTo({
                top: 0,
                behavior: "smooth"
            });
        });
    </script>
</body>
</html>