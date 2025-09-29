@extends('layouts.dash')
@push('styles')
<link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
<style>
    .btn-primary {
        background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
        color: white;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.25);
        border: none;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(14, 165, 233, 0.35);
        background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
    }
    
    .btn-primary:active {
        transform: translateY(0);
        box-shadow: 0 4px 10px rgba(14, 165, 233, 0.2);
    }
    
    .btn-secondary {
        background: white;
        color: #334155;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border: 1px solid #e2e8f0;
    }
    
    .btn-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        background: #f8fafc;
        border-color: #cbd5e1;
    }
    
    .btn-secondary:active {
        transform: translateY(0);
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }
    
    .icon-spin {
        transition: transform 0.3s ease;
    }
    
    .btn-primary:hover .icon-spin {
        transform: rotate(10deg);
    }
    
    .btn-secondary:hover .icon-spin {
        transform: rotate(-10deg);
    }
</style>
@endpush

@push('scripts')
<script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
@endpush
@section('content')
<div class="flex-1 p-6 overflow-y-auto">
    <!-- Settings Panel -->
    <div class="backdrop-blur-xl bg-white/80 rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div class="flex items-start flex-col p-6 text-gray-900 shadow-md backdrop-blur-md">
            <div class="flex items-center justify-center gap-3">
                <i class="fas fa-sliders-h text-lg"></i>
                <h2 class="text-xl sm:text-2xl font-semibold tracking-wide">
                    Settings
                </h2>
            </div>
            <p class="text-sm text-gray-600">Manage your application preferences</p>
        </div>

        <!-- Tabs -->
        <div class="flex justify-center items-center w-full bg-white border-b border-gray-200 px-3 sm:px-6">
            <div class="flex flex-wrap sm:flex-nowrap gap-2 sm:gap-4 w-full py-2">
                <!-- General -->
                <button 
                    class="tab flex-1 px-4 sm:px-6 py-2 text-sm sm:text-base font-semibold rounded-lg transition 
                        data-[active=true]:bg-gradient-to-r data-[active=true]:from-blue-500 data-[active=true]:to-indigo-500 
                        data-[active=true]:text-white data-[active=true]:shadow-md
                        hover:bg-gray-100 hover:text-blue-600"
                    data-tab="general">
                    ⚙️ General
                </button>

                <!-- Appearance -->
                <button 
                    class="tab flex-1 px-4 sm:px-6 py-2 text-sm sm:text-base font-semibold rounded-lg transition 
                        data-[active=true]:bg-gradient-to-r data-[active=true]:from-pink-500 data-[active=true]:to-purple-500 
                        data-[active=true]:text-white data-[active=true]:shadow-md
                        hover:bg-gray-100 hover:text-pink-600"
                    data-tab="appearance">
                    🎨 Appearance
                </button>

                <!-- User Management -->
                <button 
                    class="tab flex-1 px-4 sm:px-6 py-2 text-sm sm:text-base font-semibold rounded-lg transition 
                        data-[active=true]:bg-gradient-to-r data-[active=true]:from-green-500 data-[active=true]:to-teal-500 
                        data-[active=true]:text-white data-[active=true]:shadow-md
                        hover:bg-gray-100 hover:text-green-600"
                    data-tab="users">
                    👥 User Management
                </button>
            </div>
        </div>

        <!-- Tab Content -->
        <div class="p-8 bg-white/70 backdrop-blur-md">
            <!-- General -->
            <form action="{{ route('generalSave') }}" class="tab-pane hidden space-y-5 transition duration-300 ease-in-out opacity-0 translate-y-0" method="POST" id="general">
                @csrf
                <div>
                    <label class="block text-gray-700 font-medium">Nama Sekolah</label>
                    <input type="text" name="school"
                        class="w-full mt-1 px-4 py-2.5 rounded-xl border border-gray-300/70 bg-white/60 
                        shadow-sm backdrop-blur-md placeholder-gray-400 
                        focus:border-{{ $school->color }}-400 focus:ring-2 focus:ring-{{ $school->color }}-300 
                        focus:outline-none transition-all duration-200" 
                        placeholder="Masukkan nama sekolah" value="{{ $school->school }}">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium">Alamat Sekolah</label>
                    <input type="text" name="address"
                        class="w-full mt-1 px-4 py-2.5 rounded-xl border border-gray-300/70 bg-white/60 
                        shadow-sm backdrop-blur-md placeholder-gray-400 
                        focus:border-{{ $school->color }}-400 focus:ring-2 focus:ring-{{ $school->color }}-300 
                        focus:outline-none transition-all duration-200" 
                        placeholder="Masukkan alamat sekolah" value="{{ $school->address }}">
                </div>
                <div>
                    <label class="block text-gray-700 font-medium">Jumlah Murid</label>
                    <input type="number" name="students"
                        class="w-full mt-1 px-4 py-2.5 rounded-xl border border-gray-300/70 bg-white/60 
                        shadow-sm backdrop-blur-md placeholder-gray-400 
                        focus:border-{{ $school->color }}-400 focus:ring-2 focus:ring-{{ $school->color }}-300 
                        focus:outline-none transition-all duration-200" 
                        placeholder="Masukkan jumlah murid" value="{{ $school->students }}">
                </div>
                <div>
                    <label for="sejarah" class="block text-sm font-medium text-gray-700 mb-2">Sejarah Sekolah</label>
                    <input id="sejarah" type="hidden" name="sejarah" value="{{ $school->sejarah }}">
                    <trix-editor input="sejarah"
                        class="trix-content block w-full rounded-lg border border-gray-300/70 bg-white/60 focus:border-blue-500 focus:ring focus:ring-blue-100 min-h-[200px] bg-white p-3">
                    </trix-editor>

                    @error('sejarah')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="relative dropdown w-full">
                    <label class="block text-gray-700 font-medium">Bahasa</label>
                    <button 
                        class="dropdown-btn w-full mt-1 px-4 py-2.5 rounded-xl border border-gray-300/70 bg-white/60 
                        shadow-sm backdrop-blur-md placeholder-gray-400 
                        focus:border-{{ $school->color }}-400 focus:ring-2 focus:ring-{{ $school->color }}-300 
                        focus:outline-none transition-all duration-200 flex justify-between items-center">
                        <span class="dropdown-label">{{ $school->language }}</span>
                        <i class="fa-solid fa-chevron-down ml-auto text-xs transition-transform duration-200"></i>
                    </button>
                    <div class="dropdown-menu overflow-hidden transform transition-all duration-300 max-h-0 opacity-0">
                        <div class="text-gray-500 rounded-lg border-gray-200 border mt-2 mb-2 flex flex-col w-full">
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">Indonesia</p>
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">English</p>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-floppy-disk icon-spin"></i>
                    Save General Settings
                </button>
            </form>

            <!-- Appearance -->
            <form action="{{ route('appearanceSave') }}" class="tab-pane hidden space-y-5 transition duration-300 ease-in-out opacity-0 translate-y-2" method="POST" id="appearance">
                @csrf
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Logo</label>

                    <!-- Preview Logo -->
                    <img id="previewLogo" 
                        class="w-16 h-16 rounded-lg border-2 border-gray-100 shadow-md mb-3"
                        src="{{ asset('frontend/logoh-removebg.png') }}" 
                        alt="Logo Sekolah">

                    <!-- Input File -->
                    <input type="file" name="logo" id="logoInput"
                        accept="image/*"
                        class="block w-full text-sm text-gray-600 
                                file:mr-4 file:py-2 file:px-4
                                file:rounded-lg file:border-0
                                file:text-sm file:font-semibold
                                file:bg-{{ $school->color }}-50 file:text-{{ $school->color }}-600
                                hover:file:bg-{{ $school->color }}-100">
                </div>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <label class="block text-gray-700 font-medium">Color:</label>
                        <div id="selectedColor" 
                            class="cursor-pointer rounded-xl w-12 h-12 shadow-md border border-gray-300 
                                    bg-gradient-to-r from-{{ $school->color }}-400 to-{{ $school->color }}-300 flex items-center justify-center">
                        </div>
                        <input type="hidden" id="colorSelect" name="color" value="{{ $school->color }}">
                    </div>
                    <div class="grid grid-cols-4 max-w-56 gap-3">
                        <div class="color-option relative cursor-pointer rounded-xl w-12 h-12 shadow-md 
                                    bg-gradient-to-r from-blue-400 to-blue-300 transition hover:scale-105" data-color="blue"></div>
                        <div class="color-option relative cursor-pointer rounded-xl w-12 h-12 shadow-md 
                                    bg-gradient-to-r from-red-400 to-red-300 transition hover:scale-105" data-color="red"></div>
                        <div class="color-option relative cursor-pointer rounded-xl w-12 h-12 shadow-md 
                                    bg-gradient-to-r from-green-400 to-green-300 transition hover:scale-105" data-color="green"></div>
                        <div class="color-option relative cursor-pointer rounded-xl w-12 h-12 shadow-md 
                                    bg-gradient-to-r from-yellow-400 to-yellow-300 transition hover:scale-105" data-color="yellow"></div>
                        <div class="color-option relative cursor-pointer rounded-xl w-12 h-12 shadow-md 
                                    bg-gradient-to-r from-indigo-400 to-indigo-300 transition hover:scale-105" data-color="indigo"></div>
                        <div class="color-option relative cursor-pointer rounded-xl w-12 h-12 shadow-md 
                                    bg-gradient-to-r from-purple-400 to-purple-300 transition hover:scale-105" data-color="purple"></div>
                        <div class="color-option relative cursor-pointer rounded-xl w-12 h-12 shadow-md 
                                    bg-gradient-to-r from-emerald-400 to-emerald-300 transition hover:scale-105" data-color="emerald"></div>
                        <div class="color-option relative cursor-pointer rounded-xl w-12 h-12 shadow-md 
                                    bg-gradient-to-r from-slate-400 to-slate-300 transition hover:scale-105" data-color="slate"></div>
                    </div>
                </div>
                <div class="relative dropdown w-full">
                    <label class="block text-gray-700 font-medium">Font</label>
                    <button 
                        class="dropdown-btn w-full mt-1 px-4 py-2.5 rounded-xl border border-gray-300/70 bg-white/60 
                        shadow-sm backdrop-blur-md focus:border-{{ $school->color }}-400 focus:ring-2 focus:ring-{{ $school->color }}-300 
                        focus:outline-none transition-all duration-200 flex justify-between items-center">
                        <span class="dropdown-label">{{ $school->font }}</span>
                        <i class="fa-solid fa-chevron-down ml-auto text-xs transition-transform duration-200"></i>
                    </button>
                    <div class="dropdown-menu overflow-hidden transform transition-all duration-300 max-h-0 opacity-0">
                        <div class="text-gray-500 rounded-lg border border-gray-200 mt-2 mb-2 flex flex-col w-full">
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">Roboto</p>
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">Montserrat</p>
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">Poppins</p>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-floppy-disk icon-spin"></i>
                    Save Appearance Settings
                </button>
            </form>

            <!-- User Management -->
            <div class="tab-pane hidden space-y-6 transition duration-300 ease-in-out opacity-0 translate-y-2" id="users">
                <div class="relative dropdown w-full">
                    <label class="block text-gray-700 font-medium">User Registration</label>
                    <button 
                        class="dropdown-btn w-full mt-1 px-4 py-2.5 rounded-xl border border-gray-300/70 bg-white/60 
                        shadow-sm backdrop-blur-md focus:border-{{ $school->color }}-400 focus:ring-2 focus:ring-{{ $school->color }}-300 
                        focus:outline-none transition-all duration-200 flex justify-between items-center">
                        <span class="dropdown-label">Enabled - Anyone can register</span>
                        <i class="fa-solid fa-chevron-down ml-auto text-xs transition-transform duration-200"></i>
                    </button>
                    <div class="dropdown-menu overflow-hidden transform transition-all duration-300 max-h-0 opacity-0">
                        <div class="text-gray-500 rounded-lg border border-gray-200 mt-2 mb-2 flex flex-col w-full">
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">Enabled - Anyone can register</p>
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">Disabled - Only admins can create accounts</p>
                        </div>
                    </div>
                </div>
                <div class="relative dropdown w-full">
                    <label class="block text-gray-700 font-medium">Default User Role</label>
                    <button 
                        class="dropdown-btn w-full mt-1 px-4 py-2.5 rounded-xl border border-gray-300/70 bg-white/60 
                        shadow-sm backdrop-blur-md focus:border-{{ $school->color }}-400 focus:ring-2 focus:ring-{{ $school->color }}-300 
                        focus:outline-none transition-all duration-200 flex justify-between items-center">
                        <span class="dropdown-label">User</span>
                        <i class="fa-solid fa-chevron-down ml-auto text-xs transition-transform duration-200"></i>
                    </button>
                    <div class="dropdown-menu overflow-hidden transform transition-all duration-300 max-h-0 opacity-0">
                        <div class="text-gray-500 rounded-lg border border-gray-200 mt-2 mb-2 flex flex-col w-full">
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">Subscriber</p>
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">Contributor</p>
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">User</p>
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">Administrator</p>
                        </div>
                    </div>
                </div>

                <h3 class="text-lg font-semibold text-gray-800">👨‍💼 Current Administrators</h3>
                <div class="divide-y divide-gray-200 rounded-xl border border-gray-200 overflow-hidden">
                    @forelse($admin as $admins)
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 hover:bg-gray-50 transition">
                            <img src="https://logodix.com/logo/1707102.png" class="w-12 h-12 rounded-full mx-auto sm:mx-0">
                            <div class="flex-1 text-center sm:text-left">
                                <p class="font-medium truncate">{{ $admins->name }}</p>
                                <p class="text-sm text-gray-500 truncate">{{ $admins->email }}</p>
                            </div>
                            <span class="px-3 py-1 text-xs sm:text-sm rounded-full bg-{{ $school->color }}-100 text-{{ $school->color }}-400 capitalize self-center sm:self-auto">
                                {{ $admins->jabatan }}
                            </span>
                        </div>
                    @empty
                        <p class="p-4 text-center text-gray-500">Tidak ada Administrator</p>
                    @endforelse
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-4 items-center justify-between">
                    <div class="flex gap-3 flex-wrap">
                        <button type="submit" class="btn-primary">
                            <i class="fa-solid fa-floppy-disk icon-spin"></i>
                            Save Settings
                        </button>
                        <button type="button" class="btn-secondary" onclick="openItemModal()">
                            <i class="fa-solid fa-plus icon-spin"></i>
                            Add New Administrator
                        </button>
                    </div>
                    <div class="w-full sm:w-auto overflow-x-auto">
                        {{ $users->appends(request()->except('page'))->links('vendor.pagination.custom') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Item Modal -->
<div id="item-modal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm items-center justify-center z-50 opacity-0 scale-100 pointer-events-none transition-all duration-300">
    <div class="bg-white rounded-lg w-full max-w-md">
        <div class="p-4 border-b">
            <h3 class="text-lg font-semibold" id="item-modal-title">Add Administrator</h3>
        </div>
        <div class="p-4">
            <form id="item-form" action="{{ route('storeAdmin') }}" method="POST">
                @csrf
                <input type="hidden" id="item-id">
                <div class="relative dropdown w-full mb-4">
                    <label class="block text-sm text-gray-700 font-medium">Admin name</label>
                    <button 
                        class="dropdown-btn w-full mt-1 px-4 py-2.5 rounded-xl border border-gray-300/70 bg-white/60 
                        shadow-sm backdrop-blur-md focus:border-{{ $school->color }}-400 focus:ring-2 focus:ring-{{ $school->color }}-300 
                        focus:outline-none transition-all duration-200 flex justify-between items-center">
                        <span class="dropdown-label">Select user</span>
                        <input class="dropdown-input" type="hidden" name="name" value="None">
                        <i class="fa-solid fa-chevron-down ml-auto text-xs transition-transform duration-200"></i>
                    </button>
                    <div class="dropdown-menu overflow-hidden transform transition-all duration-300 max-h-0 opacity-0">
                        <div class="text-gray-500 rounded-lg border border-gray-200 mt-2 mb-2 flex flex-col w-full">
                            @forelse($users as $admins)
                                <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">{{ $admins->name }}</p>
                            @empty
                                <p class="px-4 py-2 hover:text-gray-800 hover:bg-gray-100 cursor-not-allowed select-none">Tidak ada data user!</p>
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="relative dropdown w-full mb-4">
                    <label class="block text-sm text-gray-700 font-medium">Jabatan</label>
                    <button 
                        class="dropdown-btn w-full mt-1 px-4 py-2.5 rounded-xl border border-gray-300/70 bg-white/60 
                        shadow-sm backdrop-blur-md focus:border-{{ $school->color }}-400 focus:ring-2 focus:ring-{{ $school->color }}-300 
                        focus:outline-none transition-all duration-200 flex justify-between items-center">
                        <span class="dropdown-label">Admin</span>
                        <input class="dropdown-input" type="hidden" name="jabatan" value="Admin">
                        <i class="fa-solid fa-chevron-down ml-auto text-xs transition-transform duration-200"></i>
                    </button>
                    <div class="dropdown-menu overflow-hidden transform transition-all duration-300 max-h-0 opacity-0">
                        <div class="text-gray-500 rounded-lg border border-gray-200 mt-2 mb-2 flex flex-col w-full">
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">Kepala Sekolah</p>
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">Wakil Kepala Sekolah</p>
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">Guru</p>
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100">Admin</p>
                        </div>
                    </div>
                </div>
                <div class="p-4 border-t flex justify-end space-x-2">
                    <button type="button" onclick="closeItemModal()" class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">Cancel</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-{{ $school->color }}-400 text-white shadow hover:bg-{{ $school->color }}-500 transition-colors duration-200">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Preview otomatis ketika user pilih file
    document.getElementById('logoInput').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            document.getElementById('previewLogo').src = URL.createObjectURL(file);
        }
    });
    function openItemModal(id = null) {
        const modal = document.getElementById('item-modal');
        const form = document.getElementById('item-form');
        
        if (id) {
            // Edit mode
            document.getElementById('item-modal-title').textContent = 'Edit Item';
            let name = id.getAttribute('data-nama');
            let supplier = id.getAttribute('data-supplier');
            let category = id.getAttribute('data-category');
            let stock = id.getAttribute('data-stock');

            document.getElementById('item-name').value = name;
            document.getElementById('item-supplier').value = String(supplier);
            document.getElementById('item-category').value = String(category);
            document.getElementById('item-stock').value = stock;
        } else {
            // Add mode
            document.getElementById('item-modal-title').textContent = 'Add Administrator';
            form.reset();
        }
        
        modal.classList.remove('hidden', 'pointer-events-none');
        requestAnimationFrame(() => {
            modal.classList.add('flex');
            modal.classList.remove('opacity-0');
            modal.classList.add('opacity-100');
        });
    }
    
    function closeItemModal() {
        const modal = document.getElementById('item-modal');
        modal.classList.remove('opacity-100');
        modal.classList.add('opacity-0');

        // Tunggu sampai animasi selesai
        setTimeout(() => {
            modal.classList.remove('flex');
            modal.classList.add('hidden', 'pointer-events-none');
        }, 300); // durasi harus sesuai dengan transition Tailwind (300ms)
    }

    document.addEventListener("DOMContentLoaded", () => {
        const tabs = document.querySelectorAll(".tab");
        const tabPanes = document.querySelectorAll(".tab-pane");

        // Ambil tab terakhir dari localStorage, default ke "general"
        const savedTab = localStorage.getItem("activeTab") || "general";

        function activateTab(tabId) {
            // Simpan ke localStorage
            localStorage.setItem("activeTab", tabId);

            // Ubah status data-active
            tabs.forEach(tab => {
                tab.dataset.active = tab.getAttribute("data-tab") === tabId ? "true" : "false";
            });

            // Show/hide pane
            tabPanes.forEach(pane => {
                if (pane.id === tabId) {
                    pane.classList.remove("hidden");
                    requestAnimationFrame(() => {
                        pane.classList.remove("opacity-0", "translate-y-4", "pointer-events-none");
                        pane.classList.add("opacity-100", "translate-y-0");
                    });
                } else {
                    pane.classList.remove("opacity-100", "translate-y-0");
                    pane.classList.add("opacity-0", "translate-y-4", "pointer-events-none");
                    setTimeout(() => {
                        if (!pane.classList.contains("opacity-100")) {
                            pane.classList.add("hidden");
                        }
                    }, 300);
                }
            });
        }

        // Restore tab terakhir
        activateTab(savedTab);

        // Event listener klik tab
        tabs.forEach(tab => {
            tab.addEventListener("click", () => {
                activateTab(tab.dataset.tab);
            });
        });
    });

    // Dropdown logic
    document.querySelectorAll('.dropdown').forEach(dropdown => {
        const btn = dropdown.querySelector('.dropdown-btn');
        const menu = dropdown.querySelector('.dropdown-menu');
        const icon = btn.querySelector('i');
        const label = btn.querySelector('.dropdown-label');
        const input = btn.querySelector('.dropdown-input'); // mungkin bisa null
        const options = dropdown.querySelectorAll('.dropdown-option');

        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const isOpen = menu.style.maxHeight && menu.style.maxHeight !== '0px';
            document.querySelectorAll('.dropdown-menu').forEach(m => {
                m.style.maxHeight = '0';
                m.style.opacity = '0';
            });
            document.querySelectorAll('.dropdown i').forEach(ic => ic.style.transform = 'rotate(0deg)');

            if (!isOpen) {
                menu.style.maxHeight = menu.scrollHeight + 'px';
                menu.style.opacity = '1';
                icon.style.transform = 'rotate(180deg)';
            }
        });

        options.forEach(option => {
            option.addEventListener('click', () => {
                label.textContent = option.textContent;

                // cek dulu apakah input ada
                if (input) {
                    input.value = option.textContent;
                }

                menu.style.maxHeight = '0';
                menu.style.opacity = '0';
                icon.style.transform = 'rotate(0deg)';
            });
        });
    });

    document.addEventListener('click', (e) => {
        document.querySelectorAll('.dropdown').forEach(dropdown => {
            if (!dropdown.contains(e.target)) {
                const menu = dropdown.querySelector('.dropdown-menu');
                const icon = dropdown.querySelector('i');
                menu.style.maxHeight = '0';
                menu.style.opacity = '0';
                icon.style.transform = 'rotate(0deg)';
            }
        });
    });

    document.querySelectorAll('.color-option').forEach(option => {
        option.addEventListener('click', () => {
            // reset semua
            document.querySelectorAll('.color-option').forEach(o => o.innerHTML = "");
            
            // tandai terpilih
            option.innerHTML = `<div class="absolute inset-0 flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white drop-shadow-md" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>`;

            // update preview (copy style dari option)
            let selected = document.getElementById('selectedColor');
            selected.className = option.className;
            selected.classList.add("flex", "items-center", "justify-center");

            // simpan hanya nama warna (data-color)
            document.getElementById('colorSelect').value = option.getAttribute("data-color");
        });
    });
</script>
@endsection
