@extends('layouts.dash')
@push('styles')
    <style>
        .status-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 6px 12px;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            outline: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.07);
        }
        
        .status-btn.active {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
        
        .status-btn.inactive {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            color: #64748b;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        
        .status-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.12);
        }
        
        .status-btn.active:hover {
            box-shadow: 0 6px 12px rgba(16, 185, 129, 0.4);
        }
        
        .status-btn .icon {
            font-size: 0.875rem;
        }
    </style>
@endpush
@section('content')
    <!-- Main Content Area -->
    <div class="grid px-6">
        <!-- News Management Table -->
        <div class="px-6 py-4 bg-white border-b border-gray-200 flex justify-between items-center mt-3 rounded-lg shadow rounded-b-none">
            <h2 class="text-lg font-bold text-gray-600">Manage Slider</h2>
            <a href="{{ route('sliderCreate') }}" class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
                <i class="fas fa-plus mr-1"></i> Create
            </a>
        </div>
        <div class="bg-white rounded-lg rounded-t-none shadow overflow-y-auto mt-3">
            <div class="overflow-x-auto bg-white shadow-sm border border-gray-200">
                <table class="min-w-full text-sm text-left text-gray-600">
                    <thead class="bg-gray-100 text-gray-700 text-xs uppercase tracking-wider">
                        <tr>
                            <th scope="col" class="px-6 py-3">Logo</th>
                            <th scope="col" class="px-6 py-3">Link</th>
                            <th scope="col" class="px-6 py-3">Date</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                            <th scope="col" class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>

                    <!-- Skeleton Loader -->
                    <tbody id="skeleton" class="divide-y divide-gray-100">
                        @for($i = 0; $i < $slider->count(); $i++)
                        <tr class="animate-pulse">
                            <td class="px-6 py-4"><div class="h-16 w-32 bg-gray-200 rounded-lg"></div></td>
                            <td class="px-6 py-4"><div class="h-5 w-40 bg-gray-200 rounded"></div></td>
                            <td class="px-6 py-4"><div class="h-5 w-28 bg-gray-200 rounded"></div></td>
                            <td class="px-6 py-4"><div class="h-5 w-16 bg-gray-200 rounded-full"></div></td>
                            <td class="px-6 py-4 text-right"><div class="h-5 w-28 bg-gray-200 rounded"></div></td>
                        </tr>
                        @endfor
                    </tbody>

                    <!-- Data -->
                    <tbody id="data-table" class="divide-y divide-gray-100 hidden">
                        @forelse($slider as $SL)
                        <tr id="table-row-{{ $SL->id }}" class="hover:bg-gray-50 transition">
                            <!-- Logo -->
                            <td class="px-6 py-4">
                                <img 
                                    src="{{ asset('storage/' . $SL->gambar) }}" 
                                    alt="Program Logo"
                                    class="h-16 w-32 object-contain cursor-pointer"
                                    onclick="openImage('{{ asset('storage/' . $SL->gambar) }}')">
                            </td>

                            <!-- Link -->
                            <td class="px-6 py-4 max-w-[200px] truncate">
                                <a href="{{ $SL->judul }}" target="_blank" class="text-blue-600 hover:underline">
                                    {{ $SL->judul }}
                                </a>
                            </td>

                            <!-- Date -->
                            <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                                {{ $SL->created_at->format('d M Y, H:i') }}
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 whitespace-nowrap"> 
                                <button class="btnPublish status-btn {{ $SL->status === 'active' ? 'active' : 'inactive' }}" 
                                    data-id="{{ $SL->id }}" 
                                    data-action="{{ route('slider.publish', $SL->id) }}"> 
                                    <i class="{{ $SL->status === 'active' ? 'fas fa-check-circle' : 'fas fa-times-circle' }} icon"></i> 
                                </button> 
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-right font-medium">
                                <a href="{{ route('sliderEdit', $SL->id) }}" class="inline-flex items-center gap-2 px-3 py-2 text-xs font-medium rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-200">
                                    <i class="fas fa-edit"></i>Edit
                                </a>
                                <button data-id="{{ $SL->id }}" data-action="{{ route('sliderDestroy', $SL->id) }}" class="btnOpenConfirm inline-flex items-center gap-2 px-3 py-2 text-xs font-medium rounded-xl border border-red-200 text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-200">
                                    <i class="fas fa-trash"></i>Hapus
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">Tidak ada data</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('components.pagination', ['data' => $slider])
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

        // Publish
        document.querySelectorAll(".btnPublish").forEach(button => {
            button.addEventListener("click", async (e) => {
                e.preventDefault();
                let url = button.dataset.action;

                try {
                    let response = await fetch(url, {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                            "Accept": "application/json"
                        }
                    });

                    let result = await response.json();

                    if (result.success) {
                        // Update tampilan tombol
                        if (result.status === "active") {
                            button.innerHTML = `
                                <i class="fas fa-check-circle icon"></i>
                            `;
                            button.className = "btnPublish status-btn active";
                        } else {
                            button.innerHTML = `
                                <i class="fas fa-times-circle icon"></i>
                            `;
                            button.className = "btnPublish status-btn inactive";
                        }
                        showToast(result.message, 'success');
                    } else {
                        showToast(result.message, 'error');
                    }
                } catch (err) {
                    console.error(err);
                    showToast('Terjadi kesalahan saat update slider.', 'error');
                }
            });
        });
    </script>
@endsection