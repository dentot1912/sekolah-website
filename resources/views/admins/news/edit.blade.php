@extends('layouts.dash')
@push('styles')
<link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
@endpush

@push('scripts')
<script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
@endpush
@section('content')
<div class="grid px-6">
    <div class="bg-white rounded-lg shadow overflow-hidden mt-6">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-lg font-bold text-gray-800">Edit News</h2>
        </div>

        <div class="p-6">
            <form action="{{ route('beritaUpdate', $berita->id) }}" method="POST" class="space-y-4" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Category -->
                <div class="relative dropdown w-full">
                    <label for="category_berita" class="block text-sm font-medium text-gray-700 mb-2">Category Berita</label>
                    <button type="button"
                        class="dropdown-btn w-full mt-1 px-4 py-2.5 rounded-lg border border-gray-300/70 bg-white/60 
                        shadow-sm backdrop-blur-md focus:border-blue-500 focus:ring focus:ring-blue-100
                        focus:outline-none transition-all duration-200 flex justify-between items-center">
                        <span class="dropdown-label capitalize">{{ $berita->category_berita }}</span>
                        <i class="fa-solid fa-chevron-down ml-auto text-xs transition-transform duration-200"></i>
                        <input class="dropdown-input" type="hidden" name="category_berita" value="{{ $berita->category_berita }}">
                    </button>
                    <div class="dropdown-menu overflow-hidden transform transition-all duration-300 max-h-0 opacity-0">
                        <div class="text-gray-500 rounded-lg border border-gray-200 mt-2 mb-2 flex flex-col w-full">
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100 capitalize">berita</p>
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100 capitalize">pengumuman</p>
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100 capitalize">prestasi</p>
                            <p class="dropdown-option px-4 py-2 cursor-pointer hover:text-gray-800 hover:bg-gray-100 capitalize">berita utama</p>
                        </div>
                    </div>

                    @error('category_berita')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama Berita -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Berita</label>
                    <input name="nama_berita" class="block w-full px-3 py-2 border border-gray-300/70 bg-white/60 rounded-lg focus:outline-none focus:border-blue-500 focus:ring focus:ring-blue-100" value="{{ $berita->nama_berita }}">
                </div>

                <!-- Keterangan -->
                <div>
                    <label for="keterangan_berita" class="block text-sm font-medium text-gray-700 mb-2">Keterangan Berita</label>
                    <input id="keterangan_berita" type="hidden" name="keterangan_berita" value="{{ $berita->keterangan_berita }}">
                    <trix-editor input="keterangan_berita"
                        class="trix-content block w-full rounded-lg border border-gray-300/70 bg-white/60 focus:border-blue-500 focus:ring focus:ring-blue-100 min-h-[200px] bg-white p-3">
                    </trix-editor>

                    @error('keterangan_berita')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Gambar -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Gambar (Maks 10)</label>
                    <input id="gambar_berita" name="gambar_berita[]" type="file" accept="image/*" multiple class="hidden">

                    <label for="gambar_berita" class="cursor-pointer inline-flex items-center gap-2 px-3 py-2 border border-blue-300 text-blue-700 rounded hover:bg-blue-100">
                        Pilih Gambar
                    </label>

                    <div id="preview-images" class="mt-2 flex flex-wrap gap-2">
                        @php
                            $images = is_array($berita->gambar_berita) 
                                ? $berita->gambar_berita 
                                : json_decode($berita->gambar_berita, true) ?? [];
                            $gambarUtamaIndex = array_search($berita->gambar_utama, $images);
                        @endphp
                        @foreach($images as $index => $img)
                            <div class="relative group" data-index="{{ $index }}">
                                <img src="{{ asset('storage/' . $img) }}" 
                                    class="w-24 h-24 object-cover rounded cursor-pointer border {{ $img == $berita->gambar_utama ? 'border-4 border-' . $school->color . '-500' : '' }}" 
                                    title="Klik untuk pilih gambar utama">
                                
                                <!-- Tombol hapus -->
                                <button type="button" 
                                    class="absolute top-1 right-1 bg-red-600 text-white rounded-full px-1 opacity-0 group-hover:opacity-100 transition"
                                    onclick="hapusGambar({{ $index }})">✕</button>
                            </div>
                        @endforeach
                    </div>

                    <input type="hidden" name="gambar_utama" id="gambar_utama" value="{{ $gambarUtamaIndex }}">
                    <input type="hidden" name="hapus_gambar" id="hapus_gambar" value=""> <!-- simpan index gambar yg dihapus -->
                </div>

                <!-- Submit -->
                <div class="flex justify-end gap-2">
                    <a href="javascript:history.back()" class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-xl border border-gray-300/70 bg-white/60 text-gray-700 hover:bg-gray-100">Kembali</a>
                    <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-xl border border-blue-300 text-blue-700 hover:bg-blue-100">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let gambarDihapus = [];

    function hapusGambar(index) {
        // sembunyikan div preview
        const imgDiv = document.querySelector(`[data-index='${index}']`);
        if (imgDiv) imgDiv.remove();

        // simpan index ke hidden input
        gambarDihapus.push(index);
        document.getElementById('hapus_gambar').value = JSON.stringify(gambarDihapus);
    }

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
                input.value = option.textContent.trim();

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

    // Preview Multiple Images + pilih gambar utama
    const input = document.getElementById('gambar_berita');
    const preview = document.getElementById('preview-images');
    const gambarUtamaInput = document.getElementById('gambar_utama');

    // Klik gambar lama untuk pilih gambar utama
    preview.querySelectorAll('img').forEach(img => {
        img.addEventListener('click', function() {
            preview.querySelectorAll('img').forEach(i => i.classList.remove('border-4', 'border-blue-500'));
            this.classList.add('border-4', 'border-blue-500');
            gambarUtamaInput.value = this.dataset.index;
        });
    });

    // Upload gambar baru
    input.addEventListener('change', function() {
        if (this.files.length > 10) {
            alert("Maksimal 10 gambar!");
            this.value = "";
            return;
        }
        Array.from(this.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.dataset.index = preview.children.length; // urutan baru
                img.classList.add('w-24','h-24','object-cover','rounded','cursor-pointer','border');
                img.title = "Klik untuk pilih gambar utama";
                img.addEventListener('click', function() {
                    preview.querySelectorAll('img').forEach(i => i.classList.remove('border-4','border-blue-500'));
                    this.classList.add('border-4','border-blue-500');
                    gambarUtamaInput.value = this.dataset.index;
                });
                preview.appendChild(img);
            }
            reader.readAsDataURL(file);
        });
    });
</script>
@endsection
