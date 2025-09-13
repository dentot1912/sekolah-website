@extends('layouts.dash')

@section('content')
    <!-- Main Content Area -->
    <div class="grid px-6">
        <!-- News Management Table -->
        <div class="px-6 py-4 bg-white border-b border-gray-200 flex flex-col md:flex-row md:justify-between md:items-center mt-3 rounded-lg shadow rounded-b-none gap-3">
            <h2 class="text-lg font-bold text-gray-600">Manage Visi & Misi</h2>
            <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto md:items-center md:justify-end">
                <form method="GET" action="{{ route('visi') }}" class="relative flex items-center w-full sm:w-auto">
                    <div class="relative w-full sm:w-48">
                        <input type="text" 
                            name="search" 
                            value="{{ request('search') }}"
                            placeholder="Cari visi misi..." 
                            class="pl-4 pr-10 py-2 w-full text-sm border border-gray-300 rounded-lg focus:ring-1 focus:ring-gray-400 focus:border-gray-400 outline-none shadow-sm transition">
                        
                        <!-- Tombol cari icon -->
                        <button type="submit" 
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-400 transition">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
                <a href="{{ route('visiCreate') }}"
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
                            <th scope="col" class="px-6 py-3">Visi</th>
                            <th scope="col" class="px-6 py-3">Misi</th>
                            <th scope="col" class="px-6 py-3">Tujuan</th>
                            <th scope="col" class="px-6 py-3">Date</th>
                            <th scope="col" class="px-6 py-3">Status</th>
                            <th scope="col" class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="skeleton" class="bg-white divide-y divide-gray-200">
                        @for($i = 0; $i < $visiMisi->count(); $i++)
                        <tr class="animate-pulse">
                            <td class="px-6 py-4"><div class="h-6 w-48 bg-gray-200 rounded"></div></td>
                            <td class="px-6 py-4"><div class="h-6 w-48 bg-gray-200 rounded"></div></td>
                            <td class="px-6 py-4"><div class="h-6 w-24 bg-gray-200 rounded"></div></td>
                            <td class="px-6 py-4"><div class="h-6 w-20 bg-gray-200 rounded"></div></td>
                            <td class="px-6 py-4"><div class="h-6 w-20 bg-gray-200 rounded-full"></div></td>
                            <td class="px-6 py-4 text-right"><div class="h-6 w-32 bg-gray-200 rounded"></div></td>
                        </tr>
                        @endfor
                    </tbody>
                    <tbody id="data-table" class="bg-white divide-y divide-gray-200 hidden">
                        @forelse($visiMisi as $VM)
                            <tr id="table-row-{{ $VM->id }}" class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-sm text-gray-900 max-w-[200px] truncate" title="{{ $VM->visi }}">
                                    {{ $VM->visi }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 max-w-[200px] truncate" title="{{ $VM->misi }}">
                                    {{ $VM->misi }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 max-w-[200px] truncate" title="{{ $VM->tujuan }}">
                                    {{ $VM->tujuan }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $VM->created_at }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($VM->status === 'Published')
                                        <span class="btnPublish px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Published
                                        </span>
                                    @else
                                        <button type="button" 
                                                data-id="{{ $VM->id }}" 
                                                data-action="{{ route('visimisi.publish', $VM->id) }}" 
                                                class="btnPublish inline-flex items-center text-xs gap-2 px-2 py-1 font-medium rounded-lg border border-blue-200 text-blue-700 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-200">
                                            Publish
                                        </button>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('visiEdit', $VM->id) }}" class="inline-flex items-center gap-2 px-3 py-2 text-xs font-medium rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-200">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>
                                    <button data-id="{{ $VM->id }}" data-action="{{ route('visiDestroy', $VM->id) }}" class="btnOpenConfirm inline-flex items-center gap-2 px-3 py-2 text-xs font-medium rounded-xl border border-red-200 text-red-700 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-200">
                                        <i class="fas fa-trash"></i>
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                    Tidak ada data
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @include('components.pagination', ['data' => $visiMisi])
        </div>
    </div>

    <script>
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
                let btn = e.currentTarget;
                let url = btn.dataset.action;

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
                        // Kalau hanya 1 yg boleh aktif, reset semua tombol dulu
                        document.querySelectorAll(".btnPublish").forEach(b => {
                            b.textContent = "Publish";
                            b.className = "btnPublish inline-flex items-center text-xs gap-2 px-2 py-1 font-medium rounded-lg border border-blue-200 text-blue-700 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-200";
                        });

                        // Update tombol yg dipilih
                        if (result.status === "Published") {
                            btn.textContent = "Published";
                            btn.className = "btnPublish px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800";
                        }

                        showToast(result.message, 'success');
                    } else {
                        showToast(result.message, 'error');
                    }
                } catch (err) {
                    console.error(err);
                    showToast('Terjadi kesalahan saat update data.', 'error');
                }
            });
        });
    </script>
@endsection