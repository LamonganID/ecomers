@pure

@php
$classes = Flux::classes('bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700')
    ;
@endphp

<tbody {{ $attributes->class($classes) }} data-flux-table-body>
    {{ $slot }}
</tbody>
