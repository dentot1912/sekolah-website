@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex justify-center mt-6">
        <ul class="flex items-center space-x-1 text-sm">

            {{-- Tombol Previous --}}
            @if ($paginator->onFirstPage())
                <li class="px-3 py-2 rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">
                    ‹
                </li>
            @else
                <li>
                    <a href="{{ $paginator->previousPageUrl() }}" 
                       class="px-3 py-2 rounded-lg bg-white border hover:bg-{{ $school->color }}-400 hover:text-white transition">
                        ‹
                    </a>
                </li>
            @endif

            {{-- Nomor Halaman --}}
            @foreach ($elements as $element)
                {{-- Separator --}}
                @if (is_string($element))
                    <li class="px-3 py-2 text-gray-400">...</li>
                @endif

                {{-- Link Halaman --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="px-3 py-2 rounded-lg bg-navbar text-white font-semibold">
                                {{ $page }}
                            </li>
                        @else
                            <li>
                                <a href="{{ $url }}" 
                                   class="px-3 py-2 rounded-lg bg-white border hover:bg-{{ $school->color }}-400 hover:text-white transition">
                                    {{ $page }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol Next --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="{{ $paginator->nextPageUrl() }}" 
                       class="px-3 py-2 rounded-lg bg-white border hover:bg-{{ $school->color }}-400 hover:text-white transition">
                        ›
                    </a>
                </li>
            @else
                <li class="px-3 py-2 rounded-lg bg-gray-100 text-gray-400 cursor-not-allowed">
                    ›
                </li>
            @endif
        </ul>
    </nav>
@endif
