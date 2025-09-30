@pure

@php
$classes = Flux::classes('w-full text-sm text-left')
    ->add('border-collapse')
    ;
@endphp

<table {{ $attributes->class($classes) }} data-flux-table>
    {{ $slot }}
</table>
