@props([
    'color' => 'primary',
    'size' => 'md',
    'inset' => null
])

@php
    $colorClasses = [
        'primary' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
        'secondary' => 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-300',
        'success' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
        'warning' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
        'danger' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
        'info' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
    ];

    $sizeClasses = [
        'sm' => 'px-2 py-1 text-xs',
        'md' => 'px-2.5 py-1 text-sm',
        'lg' => 'px-3 py-1.5 text-base',
    ];

    $insetClasses = [
        'top' => 'rounded-t-none',
        'bottom' => 'rounded-b-none',
        'top bottom' => 'rounded-none',
        'left' => 'rounded-l-none',
        'right' => 'rounded-r-none',
        'left right' => 'rounded-none',
    ];

    $baseClasses = 'inline-flex items-center font-medium rounded-full';
    $classes = $baseClasses . ' ' . ($colorClasses[$color] ?? $colorClasses['primary']) . ' ' . ($sizeClasses[$size] ?? $sizeClasses['md']);

    if ($inset) {
        $insetClass = $insetClasses[$inset] ?? '';
        $classes .= ' ' . $insetClass;
    }
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
