@extends('layouts.dash')

@section('content')
    <!-- Tambahin AOS CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />

    <style>
        /* Hover interaktif untuk desktop saja */
        @media (min-width: 768px) {
            .item-hover {
                transition: all 0.4s ease;
            }
            .item-hover:hover {
                transform: scale(1.02);
                box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            }
        }

        /* Efek hover untuk card stats */
        .stat-card {
            transition: all 0.3s ease;
        }
        
        /* Memastikan animasi tidak berat di mobile */
        @media (max-width: 768px) {
            [data-aos] {
                transition-duration: 0.5s !important;
            }
        }

        /* Line clamp untuk teks panjang */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        /* Perbaikan spacing untuk mobile */
        .mobile-spacing {
            padding: 1rem;
        }
        
        /* Menu toggle untuk sidebar di mobile jika ada */
        .menu-toggle {
            display: none;
        }
        
        @media (max-width: 768px) {
            .mobile-spacing {
                padding: 0.75rem;
            }
            
            .mobile-text-lg {
                font-size: 1.125rem;
            }
            
            .mobile-text-base {
                font-size: 0.875rem;
            }
            
            .mobile-p-4 {
                padding: 1rem;
            }
        }
    </style>

    <!-- Beranda Content -->
    <div class="flex-1 p-4 md:p-6 bg-gradient-to-br from-gray-50 to-blue-50 min-h-screen">
            <div class="mobile-spacing" data-aos="fade-down">
                <div class="bg-gradient-to-r from-{{ $school->color }}-500 to-{{ $school->color }}-400 rounded-2xl p-6 shadow-lg flex flex-col md:flex-row items-start md:items-center gap-4">
                    
                    <!-- Left Content -->
                    <div>
                        <h1 class="text-2xl md:text-3xl font-extrabold text-white mb-1">
                            Welcome back, <span class="underline decoration-white/60">{{ Str::limit(strip_tags(Auth::user()->name), 10, '...') }}</span>
                        </h1>
                        <p class="text-white/90">
                            Here's what's happening at 
                            <span class="font-semibold text-yellow-200">{{ $school->school }}</span> today
                        </p>
                    </div>
                </div>
            </div>
            <!-- Stats Cards - Grid diperbaiki untuk mobile -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6 md:mb-8 mobile-spacing">
                <!-- News Card -->
                <div class="bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl shadow-lg p-4 md:p-6 text-white stat-card"
                     data-aos="fade-down" data-aos-delay="100">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-whiet text-sm font-medium">Total News</p>
                            <p class="text-2xl md:text-3xl font-bold">{{ $berita }}</p>
                            <p class="text-white text-xs mt-1">
                                {{ $percentage > 0 ? '+' : '' }}{{ number_format($percentage, 2) }}% from last month
                            </p>
                        </div>
                        <div class="p-2 md:p-3 rounded-full bg-white bg-opacity-20">
                            <i class="fas fa-newspaper text-lg md:text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Events Card -->
                <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl shadow-lg p-4 md:p-6 text-white stat-card"
                     data-aos="fade-down" data-aos-delay="200">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white text-sm font-medium">Upcoming Events</p>
                            <p class="text-2xl md:text-3xl font-bold">{{ $agenda->count() }}</p>
                            <p class="text-white text-xs mt-1">Next event in 3 days</p>
                        </div>
                        <div class="p-2 md:p-3 rounded-full bg-white bg-opacity-20">
                            <i class="fas fa-calendar-check text-lg md:text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Students Card -->
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl shadow-lg p-4 md:p-6 text-white stat-card"
                     data-aos="fade-down" data-aos-delay="300">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white text-sm font-medium">Students</p>
                            <p class="text-2xl md:text-3xl font-bold">{{ $school->students }}</p>
                            <p class="text-white text-xs mt-1">+8% enrollment</p>
                        </div>
                        <div class="p-2 md:p-3 rounded-full bg-white bg-opacity-20">
                            <i class="fas fa-user-graduate text-lg md:text-xl"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Faculty Card -->
                <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-xl shadow-lg p-4 md:p-6 text-white stat-card"
                     data-aos="fade-down" data-aos-delay="400">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-white text-sm font-medium">Program Keahlian</p>
                            <p class="text-2xl md:text-3xl font-bold">{{ $program }}</p>
                            <p class="text-white text-xs mt-1">+1 new</p>
                        </div>
                        <div class="p-2 md:p-3 rounded-full bg-white bg-opacity-20">
                            <i class="fas fa-chalkboard-teacher text-lg md:text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Area -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6 lg:gap-8 mobile-spacing">
                <!-- News Feed -->
                <div class="lg:col-span-2" data-aos="fade-right">
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                        <!-- Header -->
                        <div class="px-4 py-4 sm:px-6 sm:py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <h2 class="text-lg md:text-xl font-bold text-gray-800">Latest Activity</h2>
                                <div class="flex flex-wrap gap-2">
                                    <button class="px-3 py-1 text-xs bg-blue-100 text-blue-600 rounded-full font-medium">All</button>
                                    <button class="px-3 py-1 text-xs text-gray-500 hover:text-gray-700 rounded-full">News</button>
                                    <button class="px-3 py-1 text-xs text-gray-500 hover:text-gray-700 rounded-full">Events</button>
                                </div>
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="divide-y divide-gray-100">
                            @forelse($last as $activity)
                                <!-- News Item -->
                                <div class="p-4 md:p-6 item-hover cursor-pointer group">
                                    <div class="flex items-start space-x-3 md:space-x-4">
                                        <div class="flex-shrink-0">
                                            <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-300">
                                                <i class="{{ $activity->icon }} text-sm md:text-lg"></i>
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-2">
                                                <h3 class="text-base md:text-lg max-w-xl font-semibold text-gray-800 group-hover:text-blue-600 transition-colors">
                                                    {{ $activity->title }}
                                                </h3>
                                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full mt-1 sm:mt-0">2 hours ago</span>
                                            </div>
                                            <p class="text-gray-600 text-sm md:text-base leading-relaxed line-clamp-2 mb-3">
                                                {{ $activity->keterangan }}
                                            </p>
                                            <div class="flex flex-wrap gap-2 text-xs md:text-sm">
                                                <span class="inline-flex items-center text-blue-600 font-medium">
                                                    <i class="fas fa-calendar-day mr-1 md:mr-2"></i> {{ \Carbon\Carbon::parse($activity->created_at)->locale('id')->translatedFormat('d F Y') }}
                                                </span>
                                                <span class="inline-flex items-center text-gray-500">
                                                    <i class="fas fa-user mr-1 md:mr-2"></i> {{ $activity->admins }}
                                                </span>
                                                <span class="inline-flex items-center text-green-600 font-medium">
                                                    <i class="fas fa-check-circle mr-1 md:mr-2"></i> Confirmed
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="p-4 md:p-6">Tidak ada activity</p>
                            @endforelse
                        </div>

                        <!-- Footer -->
                        <div class="px-4 py-4 md:px-6 md:py-5 border-t border-gray-100 bg-gradient-to-r from-gray-50 to-white text-center">
                            <button class="w-full md:w-auto inline-flex items-center justify-center px-5 py-2.5 md:px-6 md:py-3 bg-gradient-to-r from-blue-500 to-blue-600 text-white text-sm md:text-base font-medium rounded-xl hover:from-blue-600 hover:to-blue-700 transform hover:scale-105 transition-all duration-300 shadow-lg">
                                View All News <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar -->
                <div class="space-y-6 md:space-y-8" data-aos="fade-left">
                    <!-- Upcoming Events -->
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                        <div class="px-4 py-4 md:px-6 md:py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                            <div class="flex items-center justify-between">
                                <h2 class="text-lg md:text-xl font-bold text-gray-800">Agenda</h2>
                                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                                    <i class="fas fa-calendar-alt text-blue-600 text-sm"></i>
                                </div>
                            </div>
                        </div>
                        <div class="divide-y divide-gray-100">
                            @forelse($agenda as $agendas)
                                @php
                                    $tanggal = \Carbon\Carbon::parse($agendas->tanggal_mulai);
                                @endphp
                                <div class="p-4 md:p-6 item-hover cursor-pointer group" data-aos="fade-up">
                                    <div class="flex items-center space-x-3 md:space-x-4">
                                        <div class="flex-shrink-0">
                                            <div class="w-14 h-14 md:w-16 md:h-16 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition-transform duration-300">
                                                <div class="text-center">
                                                    <div class="text-xs font-bold">{{ $tanggal->format('M') }}</div>
                                                    <div class="text-lg md:text-xl font-bold">{{ $tanggal->format('d') }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-sm font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">{{ $agendas->nama_kegiatan }}</h3>
                                            <p class="text-xs text-gray-500 mt-1">{{ $agendas->waktu_mulai }} - {{ $agendas->waktu_selesai }}</p>
                                            <p class="text-xs text-blue-600 font-medium mt-1">{{ $agendas->tempat }}</p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="p-4 md:p-6">Kosong</p>
                            @endforelse
                        </div>
                        <div class="px-4 py-4 md:px-6 md:py-5 border-t border-gray-100 bg-gradient-to-r from-gray-50 to-white text-center">
                            <button class="inline-flex items-center px-3 py-2 md:px-4 md:py-2 bg-gradient-to-r from-gray-500 to-gray-600 text-white font-medium rounded-lg hover:from-gray-600 hover:to-gray-700 transform hover:scale-105 transition-all duration-300 shadow-md text-sm md:text-base">
                                View Calendar <i class="fas fa-calendar-alt ml-2"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AOS JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Inisialisasi AOS dengan pengaturan yang lebih baik untuk mobile
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 600,
                once: true,
                offset: 100,
                disable: window.innerWidth < 640 ? false : false, // Selalu aktif, tapi dengan durasi berbeda
                startEvent: 'DOMContentLoaded'
            });
        });
        
        // Refresh AOS saat resize window untuk memastikan animasi tetap bekerja
        window.addEventListener('resize', function() {
            AOS.refresh();
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (window.innerWidth < 1024) { 
            // Hapus semua atribut AOS di mobile
            document.querySelectorAll("[data-aos]").forEach(el => {
                el.removeAttribute("data-aos");
            });
            }
            AOS.init(); // inisialisasi AOS
        });
    </script>
@endsection