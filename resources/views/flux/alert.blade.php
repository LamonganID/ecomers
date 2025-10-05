@props([
    'type' => 'info',
    'variant' => 'filled',
])

@php
    $typeClasses = [
        'success' => [
            'filled' => 'bg-green-100 text-green-800 border-green-200 dark:bg-green-900 dark:text-green-300 dark:border-green-800',
            'outline' => 'border border-green-200 text-green-800 bg-white dark:bg-gray-900 dark:text-green-300 dark:border-green-800',
        ],
        'error' => [
            'filled' => 'bg-red-100 text-red-800 border-red-200 dark:bg-red-900 dark:text-red-300 dark:border-red-800',
            'outline' => 'border border-red-200 text-red-800 bg-white dark:bg-gray-900 dark:text-red-300 dark:border-red-800',
        ],
        'warning' => [
            'filled' => 'bg-yellow-100 text-yellow-800 border-yellow-200 dark:bg-yellow-900 dark:text-yellow-300 dark:border-yellow-800',
            'outline' => 'border border-yellow-200 text-yellow-800 bg-white dark:bg-gray-900 dark:text-yellow-300 dark:border-yellow-800',
        ],
        'info' => [
            'filled' => 'bg-blue-100 text-blue-800 border-blue-200 dark:bg-blue-900 dark:text-blue-300 dark:border-blue-800',
            'outline' => 'border border-blue-200 text-blue-800 bg-white dark:bg-gray-900 dark:text-blue-300 dark:border-blue-800',
        ],
    ];

    $baseClasses = 'px-4 py-3 rounded-lg border';
    $classes = $baseClasses . ' ' . ($typeClasses[$type][$variant] ?? $typeClasses['info']['filled']);
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
