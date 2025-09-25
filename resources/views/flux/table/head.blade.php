@props([
    'variant' => 'default',
    'class' => ''
])

@php
    $baseClasses = 'px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100';
    $variantClasses = [
        'default' => '',
        'strong' => 'font-semibold',
        'muted' => 'text-gray-500 dark:text-gray-400'
    ];
@endphp

<th {{ $attributes->merge([
    'class' => $baseClasses . ' ' . $variantClasses[$variant] . ' ' . $class
]) }}>
    {{ $slot }}
</th>
