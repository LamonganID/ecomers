{{-- Credit: Lucide (https://lucide.dev) --}}

@props([
    'variant' => 'outline',
])

@php
    $classes = Flux::classes('shrink-0')->add(
        match ($variant) {
            'outline' => '[:where(&)]:size-6',
            'solid' => '[:where(&)]:size-6',
            'mini' => '[:where(&)]:size-5',
            'micro' => '[:where(&)]:size-4',
        },
    );

    $strokeWidth = match ($variant) {
        'outline' => 2,
        'mini' => 2.25,
        'micro' => 2.5,
    };
@endphp

@if($variant === 'solid')
    <svg
        {{ $attributes->class($classes) }}
        data-flux-icon
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        fill="currentColor"
        aria-hidden="true"
        data-slot="icon"
    >
        <path d="M19.5 5.25a2.25 2.25 0 0 0-2.25-2.25h-10.5a2.25 2.25 0 0 0-2.25 2.25v13.5a2.25 2.25 0 0 0 2.25 2.25h10.5a2.25 2.25 0 0 0 2.25-2.25V5.25ZM3.75 5.25a3 3 0 0 1 3-3h10.5a3 3 0 0 1 3 3v13.5a3 3 0 0 1-3 3h-10.5a3 3 0 0 1-3-3V5.25Zm9 13.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0ZM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z" />
    </svg>
@elseif($variant === 'mini')
    <svg
        {{ $attributes->class($classes) }}
        data-flux-icon
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 20 20"
        fill="none"
        stroke="currentColor"
        stroke-width="{{ $strokeWidth }}"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
        data-slot="icon"
    >
        <path d="M4.5 3.75h9A2.25 2.25 0 0 1 16.5 6v10.5a2.25 2.25 0 0 1-2.25 2.25h-9a2.25 2.25 0 0 1-2.25-2.25V6a2.25 2.25 0 0 1 2.25-2.25Z" />
        <path d="M2.25 6a.75.75 0 0 1 .75-.75h13.5a.75.75 0 0 1 0 1.5H3a.75.75 0 0 1-.75-.75Z" />
        <path d="M6.5 12a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z" />
        <path d="M12.5 9.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" />
    </svg>
@elseif($variant === 'micro')
    <svg
        {{ $attributes->class($classes) }}
        data-flux-icon
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 16 16"
        fill="none"
        stroke="currentColor"
        stroke-width="{{ $strokeWidth }}"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
        data-slot="icon"
    >
        <path d="M3.5 3h7a1.5 1.5 0 0 1 1.5 1.5v8a1.5 1.5 0 0 1-1.5 1.5h-7a1.5 1.5 0 0 1-1.5-1.5v-8A1.5 1.5 0 0 1 3.5 3Z" />
        <path d="M2 4.5a.5.5 0 0 1 .5-.5h10a.5.5 0 0 1 0 1H2.5a.5.5 0 0 1-.5-.5Z" />
        <path d="M5.5 9a1 1 0 1 1 0-2 1 1 0 0 1 0 2Z" />
        <path d="M9.5 7.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z" />
    </svg>
@else
    <svg
        {{ $attributes->class($classes) }}
        data-flux-icon
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="{{ $strokeWidth }}"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
        data-slot="icon"
    >
        <rect width="20" height="16" x="2" y="4" rx="2" />
        <rect width="8" height="8" x="2" y="8" rx="0" />
        <circle cx="18" cy="12" r="2" />
    </svg>
@endif
