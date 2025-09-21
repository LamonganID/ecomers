@props([
    'variant' => 'primary',
    'size' => 'md'
])

@php
    $variantClasses = [
        'primary' => 'bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-300',
        'secondary' => 'bg-neutral-100 text-neutral-800 dark:bg-neutral-900 dark:text-neutral-300',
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
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center font-medium rounded-full ' .
               ($variantClasses[$variant] ?? $variantClasses['primary']) . ' ' .
               ($sizeClasses[$size] ?? $sizeClasses['md'])
]) }}>
    {{ $slot }}
</span>
