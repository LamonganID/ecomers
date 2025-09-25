@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
    'disabled' => false,
    'icon' => null,
    'inset' => null
])

@php
    $variantClasses = [
        'primary' => 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-500 text-white',
        'secondary' => 'bg-gray-600 hover:bg-gray-700 focus:ring-gray-500 text-white',
        'success' => 'bg-green-600 hover:bg-green-700 focus:ring-green-500 text-white',
        'warning' => 'bg-yellow-600 hover:bg-yellow-700 focus:ring-yellow-500 text-white',
        'danger' => 'bg-red-600 hover:bg-red-700 focus:ring-red-500 text-white',
        'ghost' => 'bg-transparent hover:bg-gray-100 focus:ring-gray-500 text-gray-700 dark:text-gray-300 dark:hover:bg-gray-800',
        'outline-primary' => 'bg-transparent hover:bg-blue-50 focus:ring-blue-500 text-blue-600 border border-blue-600',
        'outline-secondary' => 'bg-transparent hover:bg-gray-50 focus:ring-gray-500 text-gray-600 border border-gray-600',
        'outline-success' => 'bg-transparent hover:bg-green-50 focus:ring-green-500 text-green-600 border border-green-600',
        'outline-warning' => 'bg-transparent hover:bg-yellow-50 focus:ring-yellow-500 text-yellow-600 border border-yellow-600',
        'outline-danger' => 'bg-transparent hover:bg-red-50 focus:ring-red-500 text-red-600 border border-red-600',
    ];

    $sizeClasses = [
        'xs' => 'px-2.5 py-1.5 text-xs',
        'sm' => 'px-3 py-2 text-sm',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-4 py-2 text-base',
        'xl' => 'px-6 py-3 text-base',
    ];

    $baseClasses = 'inline-flex items-center justify-center font-medium rounded-lg transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed';
@endphp

@php
    $iconSizeClasses = [
        'xs' => 'w-3 h-3',
        'sm' => 'w-4 h-4',
        'md' => 'w-5 h-5',
        'lg' => 'w-6 h-6',
        'xl' => 'w-7 h-7',
    ];

    $iconSpacing = [
        'xs' => 'space-x-1',
        'sm' => 'space-x-1.5',
        'md' => 'space-x-2',
        'lg' => 'space-x-2',
        'xl' => 'space-x-2',
    ];
@endphp

@if($href)
    <a {{ $attributes->merge([
        'href' => $href,
        'class' => $baseClasses . ' ' .
                  ($variantClasses[$variant] ?? $variantClasses['primary']) . ' ' .
                  ($sizeClasses[$size] ?? $sizeClasses['md']) . ' ' .
                  ($icon ? $iconSpacing[$size] ?? $iconSpacing['md'] : '')
    ]) }}>
        @if($icon)
            <x-flux.icon.{{ $icon }} class="{{ $iconSizeClasses[$size] ?? $iconSizeClasses['md'] }}" />
        @endif
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge([
        'type' => $type,
        'disabled' => $disabled,
        'class' => $baseClasses . ' ' .
                  ($variantClasses[$variant] ?? $variantClasses['primary']) . ' ' .
                  ($sizeClasses[$size] ?? $sizeClasses['md']) . ' ' .
                  ($icon ? $iconSpacing[$size] ?? $iconSpacing['md'] : '')
    ]) }}>
        @if($icon)
            <x-flux.icon.{{ $icon }} class="{{ $iconSizeClasses[$size] ?? $iconSizeClasses['md'] }}" />
        @endif
        {{ $slot }}
    </button>
@endif
