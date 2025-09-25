@props([
    'sortable' => false,
    'sorted' => false,
    'direction' => 'asc'
])

<th {{ $attributes->merge([
    'class' => 'px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider ' .
              ($sortable ? 'cursor-pointer hover:text-gray-700 dark:hover:text-gray-200' : '')
]) }}>
    @if($sortable)
        <div class="flex items-center space-x-1">
            <span>{{ $slot }}</span>
            @if($sorted)
                <svg class="w-4 h-4 {{ $direction === 'desc' ? 'rotate-180' : '' }} transform transition-transform duration-150" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            @endif
        </div>
    @else
        {{ $slot }}
    @endif
</th>
