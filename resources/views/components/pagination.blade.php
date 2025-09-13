@php
    $totalBoxes = 2; // total kotak aktif
    $lastPage = $data->lastPage();
    $current = $data->currentPage();

    // hitung start dan end
    $start = $current;
    $end = $start + $totalBoxes - 1;

    // geser jika end melebihi lastPage
    if ($end > $lastPage) {
        $end = $lastPage;
        $start = max($end - $totalBoxes + 1, 1);
    }
@endphp

<div class="px-6 py-4 border-t border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-3">
    <div class="text-sm text-gray-500">
        Showing 
        <span class="font-medium">{{ $data->firstItem() }}</span> 
        to 
        <span class="font-medium">{{ $data->lastItem() }}</span> 
        of 
        <span class="font-medium">{{ $data->total() }}</span> 
        entries
    </div>

    <div class="flex space-x-2">
        {{-- Halaman pertama + ... --}}
        @if($start > 1)
            <a href="{{ $data->url(1) }}" class="px-3 py-1 border rounded text-sm hover:bg-gray-100">1</a>
            @if($start > 2)
                <span class="px-3 py-1 text-sm">...</span>
            @endif
        @endif

        {{-- 2 kotak aktif --}}
        @for ($i = $start; $i <= $end; $i++)
            @if ($i == $current)
                <span class="px-3 py-1 border rounded bg-gradient-to-b from-gray-800 to-gray-600 text-white text-sm">{{ $i }}</span>
            @else
                <a href="{{ $data->url($i) }}" class="px-3 py-1 border rounded text-sm hover:bg-gray-100">{{ $i }}</a>
            @endif
        @endfor

        {{-- ... + halaman terakhir --}}
        @if($end < $lastPage)
            @if($end < $lastPage - 1)
                <span class="px-3 py-1 text-sm">...</span>
            @endif
            <a href="{{ $data->url($lastPage) }}" class="px-3 py-1 border rounded text-sm hover:bg-gray-100">{{ $lastPage }}</a>
        @endif
    </div>
</div>