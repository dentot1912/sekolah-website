@extends('layouts.dash')

@section('content')
    <!-- Main Content Area -->
    <div class="grid px-6">
        <!-- News Management Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden mt-6">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-bold text-gray-800">Edit Slider</h2>
            </div>

            <!-- Form -->
            <div class="p-6">
                <form action="{{ route('sliderUpdate', $slide->id) }}" method="POST" class="space-y-4" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Status -->
                    <div class="relative w-full">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
    
                        <!-- Button dropdown -->
                        <button id="dropdownButton" type="button"
                            class="w-full bg-white border border-gray-300 rounded-lg shadow-sm px-4 py-2 text-left focus:outline-none focus:ring-1 focus:ring-blue-400 flex justify-between items-center">
                            <span id="dropdownValue" class="capitalize">{{ $slide->status }}</span>
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <!-- Dropdown list -->
                        <ul id="dropdownMenu" class="hidden absolute z-10 mt-1 w-full bg-white border border-gray-300 rounded-lg shadow-lg">
                            <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer" data-value="active">
                                <span class="text-gray-600 font-medium">Active ✔️</span>
                            </li>
                            <li class="px-4 py-2 hover:bg-gray-100 cursor-pointer" data-value="inactive">
                                <span class="text-gray-600 font-medium">Inactive ✖️</span>
                            </li>
                        </ul>

                        <input type="hidden" name="status" id="hiddenInput" value="{{ $slide->status }}">
                        
                        @error('status')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Judul -->
                    <div>
                        <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">Link</label>
                        <input id="judul" name="judul"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            placeholder="Masukkan link..." value ="{{ $slide->judul }}"/>
                        @error('judul')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Gambar -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Image</label>

                        <div class="flex items-center space-x-4 border border-gray-300 rounded-lg">
                            {{-- Button custom --}}
                            <label for="gambar" class="cursor-pointer rounded-lg inline-flex items-center gap-2 px-3 py-2 text-sm font-medium border border-blue-300 text-blue-700 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-200">
                                Choose File
                            </label>
                            <span id="file-name" class="text-gray-600">{{ isset($slide) ? basename($slide->gambar) : 'No file chosen' }}</span>
                        </div>

                        {{-- Hidden input --}}
                        <input id="gambar" name="gambar" type="file" accept="image/*" class="hidden">

                        {{-- Preview --}}
                        <div class="mt-2">
                            <img id="preview" src="{{ isset($slide) ? asset('storage/' . $slide->gambar) : '' }}" class="h-32 object-cover rounded" alt="">
                        </div>

                        @error('gambar')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end gap-2">
                        <a href="javascript:history.back()"
                            class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
                            Kembali
                        </a>
                        <button type="submit" 
                            class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-xl border border-blue-300 text-blue-700 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-200">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script>
        const dropdownButton = document.getElementById('dropdownButton');
        const dropdownMenu = document.getElementById('dropdownMenu');
        const dropdownValue = document.getElementById('dropdownValue');
        const hiddenInput = document.getElementById('hiddenInput');

        dropdownButton.addEventListener('click', () => {
            dropdownMenu.classList.toggle('hidden');
        });

        dropdownMenu.querySelectorAll('li').forEach(item => {
            item.addEventListener('click', () => {
                const value = item.getAttribute('data-value');
                dropdownValue.textContent = item.textContent;
                hiddenInput.value = value;
                dropdownMenu.classList.add('hidden');
            });
        });

        // Klik di luar dropdown untuk menutup
        document.addEventListener('click', (e) => {
            if (!dropdownButton.contains(e.target) && !dropdownMenu.contains(e.target)) {
                dropdownMenu.classList.add('hidden');
            }
        });
        const input = document.getElementById('gambar');
        const preview = document.getElementById('preview');
        const fileName = document.getElementById('file-name');

        // Ketika input file berubah
        input.addEventListener('change', function() {
            if (input.files && input.files.length > 0) {
                const file = input.files[0];
                preview.src = URL.createObjectURL(file);
                fileName.textContent = file.name; // update nama file
            } else {
                fileName.textContent = 'No file chosen';
                preview.src = '';
            }
        });
    </script>
@endsection