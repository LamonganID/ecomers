@pure

@php
$classes = Flux::classes('bg-gray-50 dark:bg-gray-800')
    ;
@endphp

<thead {{ $attributes->class($classes) }} data-flux-table-head>
    {{ $slot }}
</thead>
