@extends('layouts.dash')

@section('content')
    <!-- Main Content Area -->
    <div class="grid px-6">
        <!-- News Management Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden mt-6">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-bold text-gray-800">Edit Visi & Misi</h2>
            </div>

            <!-- Form -->
            <div class="p-6">
                <form action="{{ route('visiUpdate', $vm->id) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <!-- Visi -->
                    <div>
                        <label for="visi" class="block text-sm font-medium text-gray-700 mb-2">Visi</label>
                        <textarea id="visi" name="visi" rows="3" 
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            placeholder="Masukkan visi...">{{ $vm->visi }}</textarea>
                        @error('visi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Misi -->
                    <div>
                        <label for="misi" class="block text-sm font-medium text-gray-700 mb-2">Misi</label>
                        <textarea id="misi" name="misi" rows="5" 
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            placeholder="Masukkan misi...">{{ $vm->misi }}</textarea>
                        @error('misi')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tujuan -->
                    <div>
                        <label for="misi" class="block text-sm font-medium text-gray-700 mb-2">Tujuan</label>
                        <textarea id="tujuan" name="tujuan" rows="5" 
                            class="block w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100"
                            placeholder="Masukkan tujuan...">{{ $vm->tujuan }}</textarea>
                        @error('tujuan')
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
@endsection