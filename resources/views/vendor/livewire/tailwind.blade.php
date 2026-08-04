@if ($paginator->hasPages())
<nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between">
    <div class="flex-1">
        <ul class="inline-flex items-center -space-x-px">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li><span class="px-3 py-2 ml-0 leading-tight text-gray-500 bg-white border border-gray-300 rounded-l cursor-not-allowed">Previous</span></li>
            @else
                <li><button wire:click="previousPage" class="px-3 py-2 ml-0 leading-tight text-gray-700 bg-white border border-gray-300 rounded-l hover:bg-gray-100">Previous</button></li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="px-3 py-2 leading-tight text-gray-500 bg-white border border-gray-300">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="px-3 py-2 leading-tight text-white bg-indigo-600 border border-indigo-600">{{ $page }}</span></li>
                        @else
                            <li><button wire:click="gotoPage({{ $page }})" class="px-3 py-2 leading-tight text-gray-700 bg-white border border-gray-300 hover:bg-gray-100">{{ $page }}</button></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li><button wire:click="nextPage" class="px-3 py-2 leading-tight text-gray-700 bg-white border border-gray-300 rounded-r hover:bg-gray-100">Next</button></li>
            @else
                <li><span class="px-3 py-2 leading-tight text-gray-500 bg-white border border-gray-300 rounded-r cursor-not-allowed">Next</span></li>
            @endif
        </ul>
    </div>
</nav>
@endif
