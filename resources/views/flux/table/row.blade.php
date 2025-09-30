@pure

@php
$classes = Flux::classes('hover:bg-gray-50 dark:hover:bg-gray-800')
    ;
@endphp

<tr {{ $attributes->class($classes) }} data-flux-table-row>
    {{ $slot }}
</tr>
