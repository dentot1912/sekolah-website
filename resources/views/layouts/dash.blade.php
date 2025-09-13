<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $school->school }} | Dashboard</title> 
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/logoh-removebg.png') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('frontend/logoh-removebg.png') }}">
    @stack('styles')
    <style>
        #skeleton, #data-table {
            transition: opacity 0.3s ease;
        }
        #sidebar{
            scrollbar-width: none; /* Firefox */
            -ms-overflow-style: none; /* IE lama */
        }
        .hidden {
            opacity: 0;
            display: none;
        }
        .scroll-container {
            scrollbar-width: thin;
            scrollbar-color: #3b82f6 #f1f1f1;
        }
        .scroll-container::-webkit-scrollbar {
            height: 8px;
            width: 8px;
        }
        .scroll-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        .scroll-container::-webkit-scrollbar-thumb {
            background-color: #3b82f6;
            border-radius: 10px;
        }
        .logo{
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .backdrop-enter { opacity: 0; }
        .backdrop-enter-active { opacity: 1; transition: opacity 150ms; }
        .backdrop-leave { opacity: 1; }
        .backdrop-leave-active { opacity: 0; transition: opacity 150ms; }
    </style>
</head>
<body class="bg-gray-50 font-sans">
    <div class="flex h-screen overflow-hidden">
        <div id="overlay" class="fixed inset-0 bg-black bg-opacity-50 hidden z-20 md:hidden"></div>
        <!-- Sidebar -->
        <div class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-white to-gray-50 text-gray-300 transform -translate-x-full transition-transform duration-300 ease-in-out z-30 overflow-y-auto
            md:translate-x-0 md:static md:inset-0" id="sidebar">
            <div class="flex flex-col w-64 bg-gradient-to-b from-white to-gray-50 text-gray-300">
                <a href="{{ route('profile') }}" class="flex items-center justify-between h-16 px-6 bg-white border-b border-gray-200 cursor-pointer">
                    <div class="flex items-center gap-3">
                        <img class="w-11 h-11 rounded-lg border-4 border-gray-200 shadow-md"
                            src="{{ Auth::user()->profile ? asset('storage/'.Auth::user()->profile) : asset('frontend/logoh-removebg.png') }}" 
                            alt="Logo Sekolah">

                        <div class="leading-tight">
                            <span class="block text-sm font-semibold text-gray-700">{{ Auth::user()->name }}</span>
                            <span class="block text-xs text-{{ $school->color }}-400 capitalize">{{ Auth::user()->jabatan }}</span>
                        </div>
                    </div>
                </a>
                <div class="w-64 bg-gradient-to-b from-white to-gray-50 text-gray-300 h-screen p-4 space-y-6">
                    <!-- MENU UTAMA -->
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Menu Utama</p>
                        <a href="{{ route('dashboard') }}" class="flex items-center px-3 py-2 rounded-md text-gray-500 hover:bg-gray-100 hover:shadow-lg transition {{ Request::is('dashboard') ? 'bg-gray-100 shadow-lg border text-gray-900' : '' }}">
                            <i class="fas fa-home mr-3"></i>
                            Beranda
                        </a>
                    </div>

                    <!-- MONITOR -->
                    <div class="flex flex-col gap-2">
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Manage</p>

                        <!-- Dropdown Berita -->
                        <div class="relative">
                            <button id="btnDropdownBerita" 
                                class="flex items-center w-full px-3 py-2 rounded-md text-gray-500 hover:bg-gray-100 hover:shadow-lg transition
                                {{ Request::is('berita') || Request::is('berita/*') ? 'bg-gray-100 shadow-lg border text-gray-900' : '' }}">
                                <i class="fa-solid fa-newspaper mr-3"></i>
                                News Menu
                                <i class="fa-solid fa-chevron-down ml-auto text-xs transition-transform duration-200 
                                {{ Request::is('berita') || Request::is('berita/*') ? 'rotate-180' : '' }}" 
                                id="iconDropdownBerita"></i>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div id="dropdownBeritaMenu" 
                                class="overflow-hidden transform transition-all duration-300
                                {{ Request::is('berita') || Request::is('berita/*') ? 'max-h-screen opacity-100 translate-x-0' : 'max-h-0 opacity-0 translate-x-2' }}">
                                
                                <div class="text-gray-500 rounded-md shadow-lg mt-2 mb-2 flex flex-col justify-center align-center translate-x-6 w-48">
                                    <a href="{{ route('pengumuman') }}" 
                                    class="text-sm block px-4 py-2 rounded-md text-gray-500 border-gray-800 transition 
                                    {{ Request::is('berita/pengumuman') ? 'border-l-2 border-r-2 shadow-sm' : 'hover:border-l-2 hover:border-r-2' }}">
                                    <i class="fa-solid fa-bullhorn mr-3"></i>Pengumuman</a>
                                    
                                    <a href="{{ route('utama') }}" 
                                    class="text-sm block px-4 py-2 rounded-md text-gray-500 border-gray-800 transition 
                                    {{ Request::is('berita/utama') ? 'border-l-2 border-r-2 shadow-sm' : 'hover:border-l-2 hover:border-r-2' }}">
                                    <i class="fa-solid fa-envelope-open-text mr-3"></i>Berita Utama</a>
                                    
                                    <a href="{{ route('prestasi') }}" 
                                    class="text-sm block px-4 py-2 rounded-md text-gray-500 border-gray-800 transition 
                                    {{ Request::is('berita/prestasi') ? 'border-l-2 border-r-2 shadow-sm' : 'hover:border-l-2 hover:border-r-2' }}">
                                    <i class="fas fa-trophy mr-3"></i>Prestasi</a>
                                    
                                    <a href="{{ route('artikel') }}" 
                                    class="text-sm block px-4 py-2 rounded-md text-gray-500 border-gray-800 transition 
                                    {{ Request::is('berita/artikel') ? 'border-l-2 border-r-2 shadow-sm' : 'hover:border-l-2 hover:border-r-2' }}">
                                    <i class="fa-solid fa-newspaper mr-3"></i>Berita</a>
                                </div>
                            </div>
                        </div>
                        
                        <a href="{{ route('visi') }}" class="flex items-center px-3 py-2 rounded-md text-gray-500 hover:bg-gray-100 hover:shadow-lg transition {{ Request::is('visimisi') || Request::is('visimisi/*') ? 'bg-gray-100 shadow-lg border text-gray-900' : '' }}">
                            <i class="fa-solid fa-clipboard mr-3"></i>
                            Visi & Misi
                        </a>
                        <a href="{{ route('program') }}" class="flex items-center px-3 py-2 rounded-md text-gray-500 hover:bg-gray-100 hover:shadow-lg transition {{ Request::is('program') || Request::is('program/*') ? 'bg-gray-100 shadow-lg border text-gray-900' : '' }}">
                            <i class="fa-solid fa-globe mr-3"></i>
                            Program Keahlian
                        </a>
                        <a href="{{ route('agenda') }}" class="flex items-center px-3 py-2 rounded-md text-gray-500 hover:bg-gray-100 hover:shadow-lg transition {{ Request::is('agenda') || Request::is('agenda/*') ? 'bg-gray-100 shadow-lg border text-gray-900' : '' }}">
                            <i class="fa-solid fa-calendar-week mr-3"></i>
                            Agenda
                        </a>
                        <a href="{{ route('slider') }}#" class="flex items-center px-3 py-2 rounded-md text-gray-500 hover:bg-gray-100 hover:shadow-lg transition {{ Request::is('slider') || Request::is('slider/*') ? 'bg-gray-100 shadow-lg border text-gray-900' : '' }}">
                            <i class="fa-solid fa-pager mr-3"></i>
                            Slider
                            <span class="ml-auto bg-gradient-to-r from-red-600 to-red-500 text-white text-xs px-2 py-0.5 rounded">NEW</span>
                        </a>
                    </div>

                    <!-- ANOTHER -->
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Another Menu</p>
                        <form method="POST" action="{{ route('logout') }}" class="flex items-center px-3 py-2 rounded-md text-gray-500 hover:bg-gray-100 hover:shadow-lg transition">
                            @csrf
                            <button type="submit" class="flex items-center w-full">
                                <i class="fa-solid fa-arrow-right-from-bracket mr-3"></i>
                                {{ __('Log Out') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Navigation -->
        <div class="flex flex-col flex-1 overflow-y-auto">
            <header class="flex items-center justify-between h-16 p-6 bg-white border-b border-gray-200 shadow-sm">
                <!-- Left -->
                <div class="flex items-center gap-3">
                    <!-- Sidebar toggle -->
                    <button id="openSidebar" 
                        class="md:hidden p-2 rounded-lg hover:bg-gray-100 hover:shadow-lg transition-colors text-gray-500">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>

                <!-- Right -->
                <div class="flex items-center gap-4">
                    <!-- Notification -->
                    <div class="relative">
                        <button class="p-2 rounded-lg hover:bg-gray-100 hover:shadow-lg transition-colors text-gray-500">
                            <i class="fas fa-bell"></i>
                        </button>
                        <span class="absolute top-1 right-1 h-2.5 w-2.5 rounded-full bg-orange-500 border border-white"></span>
                    </div>

                    <div class="relative">
                        <button class="p-2 rounded-lg hover:bg-gray-100 hover:shadow-lg transition-colors text-gray-500">
                            <i class="fas fa-message"></i>
                        </button>
                        <span class="absolute top-1 right-1 h-2.5 w-2.5 rounded-full bg-green-500 border border-white"></span>
                    </div>

                    <!-- Settings -->
                    <a href="{{ route('settings') }}" class="p-2 rounded-lg {{ Request::is('settings') ? 'bg-gray-100 shadow-lg px-6' : 'hover:bg-gray-100 hover:shadow-lg' }} transition-colors text-gray-500">
                        <i class="fa-solid fa-gear"></i>
                    </a>
                </div>
            </header>

            @yield('content')
        </div>
    </div>

    <!-- Modal Backdrop -->
    <div id="backdrop" class="hidden fixed inset-0 z-40 items-center justify-center bg-black/40 backdrop-blur-sm">
      <!-- Modal -->
      <div role="dialog" aria-modal="true" aria-labelledby="modalTitle" class="w-full max-w-md">
        <form class="mx-4 rounded-2xl bg-white shadow-xl ring-1 ring-black/5" id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="p-5">
                <div class="flex items-start gap-3">
                    <div class="shrink-0 mt-0.5">
                        <!-- warning icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-amber-500">
                        <path fill-rule="evenodd" d="M10.29 3.86a2.25 2.25 0 0 1 3.42 0l7.36 9.18c1.12 1.39.12 3.46-1.71 3.46H4.64c-1.83 0-2.83-2.07-1.71-3.46l7.36-9.18ZM12 8.25a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5a.75.75 0 0 1 .75-.75Zm0 8.25a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="">
                        <h3 id="modalTitle" class="text-lg font-semibold text-gray-900">Hapus item ini?</h3>
                        <p class="mt-1 text-sm text-gray-500">Aksi ini tidak dapat dibatalkan. Item yang dihapus akan hilang secara permanen.</p>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2">
                    <button id="btnCancel" class="select-none px-4 py-2 rounded-xl text-sm font-medium border border-gray-200 text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-200">Batal</button>
                    <button id="btnConfirm" class="select-none px-4 py-2 rounded-xl text-sm font-semibold bg-red-600 text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300">Ya, hapus</button>
                </div>
            </div>
        </form>
      </div>
    </div>

    <!-- Toast Container -->
    <div id="toastStack" class="fixed top-4 right-4 z-[60] space-y-3"></div>
    <script>
        // Sidebar
        const sideBar = document.getElementById('sidebar');
        const sideBarBtn = document.getElementById('openSidebar');
        const overlay = document.getElementById('overlay');

        const btnBerita = document.getElementById('btnDropdownBerita');
        const menuBerita = document.getElementById('dropdownBeritaMenu');
        const iconBerita = document.getElementById('iconDropdownBerita');

        btnBerita.addEventListener('click', (e) => {
            e.preventDefault();
            if(menuBerita.style.maxHeight && menuBerita.style.maxHeight !== '0px'){
                // Close dropdown
                menuBerita.style.maxHeight = '0';
                menuBerita.style.opacity = '0';
                menuBerita.style.transform = 'translateX(2px)';
                iconBerita.style.transform = 'rotate(0deg)';
                btnBerita.classList.remove('bg-gray-100', 'shadow-lg');
            } else {
                // Open dropdown
                menuBerita.style.maxHeight = menuBerita.scrollHeight + 'px';
                menuBerita.style.opacity = '1';
                menuBerita.style.transform = 'translateX(0)';
                iconBerita.style.transform = 'rotate(180deg)';
                btnBerita.classList.add('bg-gray-100', 'shadow-lg');
            }
        });

        // Tutup dropdown kalau klik di luar
        document.addEventListener('click', (e) => {
            if (!btnBerita.contains(e.target) && !menuBerita.contains(e.target)) {
                menuBerita.style.maxHeight = '0';
                menuBerita.style.opacity = '0';
                menuBerita.style.transform = 'translateX(2px)';
                iconBerita.style.transform = 'rotate(0deg)';
            }
        });
        
        function toggleSidebar() {
            sideBar.classList.toggle('-translate-x-full'); // geser masuk/keluar
            overlay.classList.toggle('hidden'); // tampilkan / sembunyikan overlay
        }

        sideBarBtn.addEventListener('click', toggleSidebar);
        overlay.addEventListener('click', toggleSidebar);
        
        // Dashboard functionality
        document.addEventListener('DOMContentLoaded', function() {
            let backdrop = document.getElementById('backdrop');
            let btnCancel = document.getElementById('btnCancel');
            let btnConfirm = document.getElementById('btnConfirm');
            let toastStack = document.getElementById('toastStack');
            let deleteForm = document.getElementById('deleteForm');
            let deleteUrl  = "";
            let deleteId   = "";

            function openModal() {
                backdrop.classList.remove('hidden');

                // simple fade-in
                backdrop.classList.add('backdrop-enter');
                requestAnimationFrame(() => {
                    backdrop.classList.add('backdrop-enter-active');
                    backdrop.classList.remove('backdrop-enter');
                });
                // focus the first focusable (confirm)
                btnConfirm.focus();
                document.addEventListener('keydown', onEscClose);
            }

            function closeModal() {
                // fade-out
                backdrop.classList.add('backdrop-leave');
                backdrop.classList.add('backdrop-leave-active');
                setTimeout(() => {
                    backdrop.classList.add('hidden');
                    backdrop.classList.remove('backdrop-leave', 'backdrop-leave-active', 'backdrop-enter-active');
                }, 150);
                document.removeEventListener('keydown', onEscClose);
            }

            function onEscClose(e){
                if(e.key === 'Escape') closeModal();
            }

            function showToast(message, variant = 'success') {
                if (toastStack.children.length >= 3) {
                    toastStack.firstChild.remove(); // hapus toast paling lama
                }

                const el = document.createElement('div');
                el.className = `pointer-events-auto w-80 rounded-2xl shadow-lg ring-1 ring-black/5 bg-white overflow-hidden animate-[fadeIn_.2s_ease-out]`;
                el.innerHTML = `
                    <div class="p-4 flex gap-3 items-start">
                        <div class="mt-0.5">
                            ${variant === 'success' ? `
                            <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='currentColor' class='w-5 h-5 text-emerald-600'>
                                <path fill-rule='evenodd' d='M2.25 12a9.75 9.75 0 1 1 19.5 0 9.75 9.75 0 0 1-19.5 0Zm14.03-2.28a.75.75 0 0 0-1.06-1.06l-4.72 4.72-1.72-1.72a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.06 0l5.25-5.25Z' clip-rule='evenodd' />
                            </svg>` : `
                            <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='currentColor' class='w-5 h-5 text-red-600'>
                                <path fill-rule='evenodd' d='M10.29 3.86a2.25 2.25 0 0 1 3.42 0l7.36 9.18c1.12 1.39.12 3.46-1.71 3.46H4.64c-1.83 0-2.83-2.07-1.71-3.46l7.36-9.18ZM12 8.25a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5a.75.75 0 0 1-.75-.75Zm0 8.25a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z' clip-rule='evenodd' />
                            </svg>`}
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-900">${message}</p>
                        </div>
                        <button class="shrink-0 rounded-lg p-1 text-gray-400 hover:text-gray-500" aria-label="Tutup" onclick="dismiss(this)">
                            <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='currentColor' class='w-5 h-5'>
                            <path fill-rule='evenodd' d='M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 0 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z' clip-rule='evenodd' />
                            </svg>
                        </button>
                    </div>`;
                
                toastStack.appendChild(el);
                setTimeout(() => fadeOutAndRemove(el), 2500);
            }
            window.showToast = showToast;
            window.dismiss = function(btn){
                const el = btn.closest('div.pointer-events-auto');
                fadeOutAndRemove(el);
            };

            function fadeOutAndRemove(el){
                if(!el) return;
                    el.style.transition = 'opacity .2s ease-in, transform .2s ease-in';
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(-4px)';
                    setTimeout(() => el.remove(), 200);
                }

                // Wire events
                let lastBtnOpen = null;
                document.querySelectorAll('.btnOpenConfirm').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const action = btn.getAttribute('data-action');
                        deleteForm.setAttribute('action', action); // set action form
                        lastBtnOpen = btn;
                        deleteUrl = btn.dataset.action;  // simpan route
                        deleteId  = btn.dataset.id;      // simpan id row

                        backdrop.classList.remove('hidden');
                        backdrop.classList.add('flex');
                    });
                });
                btnCancel.addEventListener('click', (e) => {
                    e.preventDefault();
                    backdrop.classList.add('hidden');
                    backdrop.classList.remove("flex");
                    if (lastBtnOpen) lastBtnOpen.focus();
                }); 
                backdrop.addEventListener('click', (e) => {
                if(e.target === backdrop) closeModal(); // click outside closes
            });

            btnConfirm.addEventListener("click", async (e) => {
                e.preventDefault();
                try {
                    let response = await fetch(deleteUrl, {
                        method: "DELETE",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                            "Accept": "application/json"
                        }
                    });

                    let result = await response.json();
                    if (result.success) {
                        document.getElementById(`table-row-${deleteId}`).remove();
                        closeModal();
                        showToast(result.message, 'success');
                    }
                } catch (err) {
                    closeModal();
                    showToast('Terjadi kesalahan saat menghapus data.', 'error');
                }
            });

            @if(session('success'))
                showToast('{{ session('success') }}', 'success');
            @elseif(session('error'))
                showToast('{{ session('error') }}', 'error');
            @endif
        });
    </script>
    @stack('scripts')
</body>
</html>