@extends('layouts.dash')
@push('styles')
<link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
@endpush

@push('scripts')
<script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
@endpush

@section('content')
    <!-- Main Content Area -->
    <div class="grid px-6">
        <!-- News Management Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden mt-6">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-bold text-gray-800">Edit Program</h2>
            </div>

            <!-- Form -->
            <div class="p-6">
                <form action="{{ route('programUpdate', $program->id) }}" method="POST" class="space-y-4" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Nama -->
                    <div>
                        <label for="nama_program" class="block text-sm font-medium text-gray-700 mb-2">Nama Program</label>
                        <input id="nama_program" name="nama_program"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            placeholder="Masukkan link..." value = "{{ $program->nama_program }}"/>
                        @error('nama_program')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Keterangan -->
                    <div>
                        <label for="keterangan_program" class="block text-sm font-medium text-gray-700 mb-2">Keterangan Program</label>
                        <input id="keterangan_program" type="hidden" name="keterangan_program" value="{{ $program->keterangan_program }}">
                        <trix-editor input="keterangan_program"
                            class="trix-content block w-full rounded-lg border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-100 min-h-[200px] bg-white p-3">
                        </trix-editor>

                        @error('keterangan_program')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Gambar -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Image</label>

                        <div class="flex items-center space-x-4 border border-gray-300 rounded-lg">
                            {{-- Button custom --}}
                            <label for="logo_program" class="cursor-pointer rounded-lg inline-flex items-center gap-2 px-3 py-2 text-sm font-medium border border-blue-300 text-blue-700 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-200">
                                Choose File
                            </label>
                            <span id="file-name" class="text-gray-600">{{ isset($program) ? basename($program->logo_program) : 'No file chosen' }}</span>
                        </div>

                        {{-- Hidden input --}}
                        <input id="logo_program" name="logo_program" type="file" accept="image/*" class="hidden">

                        {{-- Preview --}}
                        <div class="mt-2">
                            <img id="preview" src="{{ isset($program) ? asset('storage/' . $program->logo_program) : '' }}" class="h-32 object-cover rounded" alt="">
                        </div>

                        @error('logo_program')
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
        const input = document.getElementById('logo_program');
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