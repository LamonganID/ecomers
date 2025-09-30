@pure

@php
$classes = Flux::classes('px-6 py-3 text-xs font-medium tracking-wider text-left text-gray-700 uppercase dark:text-gray-400')
    ;
@endphp

<th {{ $attributes->class($classes) }} data-flux-table-heading>
    {{ $slot }}
</th>
