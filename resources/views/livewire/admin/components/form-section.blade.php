@props([
    'title' => '',
    'subtitle' => ''
])

<div class="bg-white dark:bg-zinc-900 shadow rounded-lg p-6 space-y-4">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">{{ __($title) }}</h2>
        @if($subtitle)
            <span class="text-xs text-gray-500 dark:text-gray-400">{{ __($subtitle) }}</span>
        @endif
    </div>
    @yield('default')
</div>
