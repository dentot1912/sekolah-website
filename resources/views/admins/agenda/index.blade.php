@extends('layouts.dash')

@section('content')
    <!-- Main Content Area -->
    <div class="grid px-6">
        <!-- News Management Table -->
        <div class="px-6 py-4 bg-white border-b border-gray-200 flex flex-col md:flex-row md:justify-between md:items-center mt-3 rounded-lg shadow rounded-b-none gap-3">
            <h2 class="text-lg font-bold text-gray-600">Manage Agenda</h2>
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto md:items-center md:justify-end">
                <form method="GET" action="{{ route('agenda') }}" class="relative flex items-center w-full sm:w-auto">
                    <div class="relative w-full sm:w-48">
                        <input type="text" 
                            name="search" 
                            value="{{ request('search') }}"
                            placeholder="Cari agenda..." 
                            class="pl-4 pr-10 py-2 w-full text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-gray-400 focus:border-gray-400 outline-none shadow-sm transition">
                        
                        <!-- Tombol cari icon -->
                        <button type="submit" 
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-400 transition">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
                <a href="{{ route('agendaCreate') }}"
                    class="inline-flex items-center justify-center gap-2 px-3 py-2 text-sm font-medium rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
                    <i class="fas fa-plus mr-1"></i> Create
                </a>
            </div>
        </div>
        <div class="bg-white rounded-lg rounded-t-none shadow overflow-y-auto mt-3">
            <div class="overflow-x-auto bg-white shadow-sm border border-gray-200">
                <table class="min-w-full text-sm text-left text-gray-600">
                    <thead class="bg-gray-100 text-gray-700 text-xs uppercase tracking-wider">
                        <tr>
                            <th scope="col" class="px-6 py-3">Poster</th>
                            <th scope="col" class="px-6 py-3">Nama</th>
                            <th scope="col" class="px-6 py-3">Url</th>
                            <th scope="col" class="px-6 py-3">Deskripsi</th>
                            <th scope="col" class="px-6 py-3">Tanggal</th>
                            <th scope="col" class="px-6 py-3">Jam</th>
                            <th scope="col" class="px-6 py-3">Tempat</th>
                            <th scope="col" class="px-6 py-3">Penyelenggara</th>
                            <th scope="col" class="px-6 py-3">Peserta</th>
                            <th scope="col" class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <!-- Skeleton Loader -->
                    <tbody id="skeleton" class="divide-y divide-gray-100">
                        @for($i = 0; $i < $agenda->count(); $i++)
                        <tr class="animate-pulse">
                            <td class="px-6 py-4"><div class="h-16 w-32 bg-gray-200 rounded-lg"></div></td>
                            <td class="px-6 py-4"><div class="h-5 w-40 bg-gray-200 rounded"></div></td>
                            <td class="px-6 py-4"><div class="h-5 w-24 bg-gray-200 rounded"></div></td>
                            <td class="px-6 py-4"><div class="h-5 w-28 bg-gray-200 rounded"></div></td>
                            <td class="px-6 py-4"><div class="h-5 w-24 bg-gray-200 rounded"></div></td>
                            <td class="px-6 py-4"><div class="h-5 w-20 bg-gray-200 rounded"></div></td>
                            <td class="px-6 py-4"><div class="h-5 w-32 bg-gray-200 rounded"></div></td>
                            <td class="px-6 py-4"><div class="h-5 w-24 bg-gray-200 rounded"></div></td>
                            <td class="px-6 py-4"><div class="h-5 w-20 bg-gray-200 rounded"></div></td>
                            <td class="px-6 py-4 text-right"><div class="h-5 w-28 bg-gray-200 rounded"></div></td>
                        </tr>
                        @endfor
                    </tbody>

                    <!-- Data -->
                    <tbody id="data-table" class="divide-y divide-gray-100 hidden">
                        @forelse($agenda as $agendas)
                        <tr id="table-row-{{ $agendas->id }}" class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <img src="{{ asset('storage/' . $agendas->poster) }}" 
                                    alt="Poster" 
                                    class="h-16 w-32 object-contain rounded-lg shadow-sm cursor-pointer"
                                    onclick="openImage('{{ asset('storage/' . $agendas->poster) }}')">
                            </td>
                            <td class="px-6 py-4 font-medium text-gray-800 max-w-[200px] truncate capitalize" title="{{ $agendas->nama_kegiatan }}">
                                {{ $agendas->nama_kegiatan }}
                            </td>
                            <td class="px-6 py-4 max-w-[200px] truncate" title="{{ $agendas->url }}">
                                <a href="{{ $agendas->url }}" target="_blank" class="text-blue-600 hover:underline">{{ $agendas->url }}</a>
                            </td>
                            <td class="px-6 py-4 max-w-[200px] truncate" title="{{ $agendas->deskripsi }}">
                                {{ Str::limit(strip_tags($agendas->deskripsi), 50, '...') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $agendas->tanggal_mulai }} - {{ $agendas->tanggal_selesai }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $agendas->waktu_mulai }} - {{ $agendas->waktu_selesai }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $agendas->tempat }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $agendas->penyelenggara }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $agendas->peserta }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('agendaEdit', $agendas->id) }}" 
                                    class="inline-flex items-center gap-2 px-3 py-2 text-xs font-medium rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-200">
                                    <i class="fas fa-edit"></i> Edit 
                                </a>
                                <button data-id="{{ $agendas->id }}" 
                                        data-action="{{ route('agendaDestroy', $agendas->id) }}" 
                                        class="btnOpenConfirm inline-flex items-center gap-2 px-3 py-2 text-xs font-medium rounded-xl border border-red-200 text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-200"> 
                                        <i class="fas fa-trash"></i> Hapus 
                                </button> 
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="px-6 py-4 text-center text-gray-500">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('components.pagination', ['data' => $agenda])
        </div>
    </div>

    <!-- Modal Overlay -->
    <div id="imageModal" onclick="closeImage()" 
        class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 transition-opacity duration-300 opacity-0">
        
        <div class="bg-white p-4 rounded-lg relative max-w-[90%] max-h-[90%] transform transition-transform duration-300 scale-95 flex items-center justify-center">
            <button onclick="closeImage()" 
                class="absolute -top-1 right-2 text-gray-500 hover:text-gray-900 text-2xl">&times;</button>
            
            <img id="modalImage" src="" alt="Preview" 
                class="max-w-full max-h-[80vh] mx-auto my-4 rounded shadow-lg transition-all duration-300 transform scale-95 opacity-0">
        </div>
    </div>

    <script>
        function openImage(src) {
            const modal = document.getElementById("imageModal");
            const img = document.getElementById("modalImage");
            img.src = src;

            modal.classList.remove("hidden");
            modal.classList.add("flex");

            // animasi
            setTimeout(() => {
                modal.classList.add("opacity-100");
                img.classList.remove("scale-95", "opacity-0");
                img.classList.add("scale-100", "opacity-100");
            }, 10);
        }

        function closeImage() {
            const modal = document.getElementById("imageModal");
            const img = document.getElementById("modalImage");

            modal.classList.remove("opacity-100");
            img.classList.remove("scale-100", "opacity-100");
            img.classList.add("scale-95", "opacity-0");

            setTimeout(() => {
                modal.classList.add("hidden");
                modal.classList.remove("flex");
            }, 300);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const skeleton = document.getElementById('skeleton');
            const dataTable = document.getElementById('data-table');

            // Tampilkan skeleton dulu
            skeleton.classList.remove('hidden');
            dataTable.classList.add('hidden');

            // Simulasi load data (bisa diganti dengan fetch/axios)
            setTimeout(() => {
                skeleton.classList.add('hidden');   // sembunyikan skeleton
                dataTable.classList.remove('hidden'); // tampilkan tabel data
            }, 300); // durasi animasi skeleton 1 detik
        });
    </script>
@endsection