@pure

@php
$classes = Flux::classes('px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white')
    ;
@endphp

<td {{ $attributes->class($classes) }} data-flux-table-cell>
    {{ $slot }}
</td>
