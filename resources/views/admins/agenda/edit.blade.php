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
                <h2 class="text-lg font-bold text-gray-800">Edit Agenda</h2>
            </div>

            <!-- Form -->
            <div class="p-6">
                <form action="{{ route('agendaUpdate', $agenda->id) }}" method="POST" class="space-y-4" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Nama -->
                    <div>
                        <label for="nama_kegiatan" class="block text-sm font-medium text-gray-700 mb-2">Nama Kegiatan</label>
                        <input id="nama_kegiatan" name="nama_kegiatan"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            placeholder="Masukkan nama kegiatan..." value="{{ $agenda->nama_kegiatan }}"/>
                        @error('nama_kegiatan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Keterangan -->
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Kegiatan</label>
                        <input id="deskripsi" type="hidden" name="deskripsi" value="{{ $agenda->deskripsi }}">
                        <trix-editor input="deskripsi"
                            class="trix-content block w-full rounded-lg border border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-100 min-h-[200px] bg-white p-3">
                        </trix-editor>

                        @error('deskripsi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal Mulai Dan Selesai -->
                    <div class="mb-4">
                        <div class="flex gap-4">
                            <!-- Tanggal Mulai -->
                            <div class="flex-1">
                                <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                                <input type="date" id="tanggal_mulai" name="tanggal_mulai"
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                                    value="{{ $agenda->tanggal_mulai }}" min="{{ date('Y-m-d') }}" ... />
                                @error('tanggal_mulai')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tanggal Selesai -->
                            <div class="flex-1">
                                <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai</label>
                                <input type="date" id="tanggal_selesai" name="tanggal_selesai"
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                                    value="{{ $agenda->tanggal_selesai }}" min="{{ date('Y-m-d') }}" ... />
                                @error('tanggal_selesai')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Waktu Mulai Dan Selesai -->
                    <div class="mb-4">
                        <div class="flex gap-4">
                            <!-- Waktu Mulai -->
                            <div class="flex-1">
                                <label for="waktu_mulai" class="block text-sm font-medium text-gray-700 mb-1">Waktu Mulai</label>
                                <input type="time" id="waktu_mulai" name="waktu_mulai"
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                                    value="{{ $agenda->waktu_mulai }}" />
                                @error('waktu_mulai')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Waktu Selesai -->
                            <div class="flex-1">
                                <label for="waktu_selesai" class="block text-sm font-medium text-gray-700 mb-1">Waktu Selesai</label>
                                <input type="time" id="waktu_selesai" name="waktu_selesai"
                                    class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                                    value="{{ $agenda->waktu_selesai }}" />
                                @error('waktu_selesai')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Tempat -->
                    <div>
                        <label for="tempat" class="block text-sm font-medium text-gray-700 mb-2">Tempat</label>
                        <input id="tempat" name="tempat"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            placeholder="Masukkan tempat..." value = "{{ $agenda->tempat }}"/>
                        @error('tempat')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Penyelenggara -->
                    <div>
                        <label for="penyelenggara" class="block text-sm font-medium text-gray-700 mb-2">Penyelenggara</label>
                        <input id="penyelenggara" name="penyelenggara"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            placeholder="Masukkan penyelenggara..." value = "{{ $agenda->penyelenggara }}"/>
                        @error('penyelenggara')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Peserta -->
                    <div>
                        <label for="peserta" class="block text-sm font-medium text-gray-700 mb-2">Peserta</label>
                        <input id="peserta" name="peserta"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            placeholder="Masukkan peserta..." value = "{{ $agenda->peserta }}"/>
                        @error('peserta')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Url -->
                    <div>
                        <label for="url" class="block text-sm font-medium text-gray-700 mb-2">Url</label>
                        <input id="url" name="url"
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            placeholder="Masukkan url..." value = "{{ $agenda->url }}"/>
                        @error('url')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Gambar -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Poster</label>

                        <div class="flex items-center space-x-4 border border-gray-300 rounded-lg">
                            {{-- Button custom --}}
                            <label for="poster" class="cursor-pointer rounded-lg inline-flex items-center gap-2 px-3 py-2 text-sm font-medium border border-blue-300 text-blue-700 hover:bg-blue-100 focus:outline-none focus:ring-2 focus:ring-blue-200">
                                Choose File
                            </label>
                            <span id="file-name" class="text-gray-600">{{ isset($agenda) ? basename($agenda->poster) : 'No file chosen' }}</span>
                        </div>

                        {{-- Hidden input --}}
                        <input id="poster" name="poster" type="file" accept="image/*" class="hidden">

                        {{-- Preview --}}
                        <div class="mt-2">
                            <img id="preview" src="{{ isset($agenda) ? asset('storage/' . $agenda->poster) : '' }}" class="h-32 object-cover rounded" alt="">
                        </div>

                        @error('poster')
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
        const input = document.getElementById('poster');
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