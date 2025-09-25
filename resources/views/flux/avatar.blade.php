@props([
    'src' => null,
    'size' => 'md',
    'alt' => '',
    'fallback' => null
])

@php
    $sizeClasses = [
        'xs' => 'w-6 h-6 text-xs',
        'sm' => 'w-8 h-8 text-sm',
        'md' => 'w-10 h-10 text-base',
        'lg' => 'w-12 h-12 text-lg',
        'xl' => 'w-16 h-16 text-xl',
    ];

    $baseClasses = 'inline-block rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center overflow-hidden';
@endphp

@if($src)
    <img {{ $attributes->merge([
        'src' => $src,
        'alt' => $alt ?: 'Avatar',
        'class' => $baseClasses . ' ' . ($sizeClasses[$size] ?? $sizeClasses['md'])
    ]) }}>
@else
    <div {{ $attributes->merge([
        'class' => $baseClasses . ' ' . ($sizeClasses[$size] ?? $sizeClasses['md'])
    ]) }}>
        @if($fallback)
            <span class="font-medium text-gray-600 dark:text-gray-300">{{ $fallback }}</span>
        @else
            <svg class="w-full h-full text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
            </svg>
        @endif
    </div>
@endif
