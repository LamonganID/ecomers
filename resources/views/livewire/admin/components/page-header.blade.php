@props([
    'title' => '',
    'subtitle' => '',
    'addAction' => '',
    'addLabel' => 'Add',
    'showFilters' => true,
    'filters' => null
])

<div class="flex items-center justify-between">
    <div>
        <flux:heading size="xl" class="font-bold text-gray-900 dark:text-white">
            {{ __($title) }}
        </flux:heading>
        <flux:subheading class="text-gray-500 dark:text-gray-400">
            {{ __($subtitle) }}
        </flux:subheading>
    </div>

    <div class="flex items-center gap-2">
        @if($showFilters && $filters)
            <flux:dropdown position="bottom" align="end">
                <flux:button variant="ghost" size="sm" class="flex items-center" title="Filters">
                    <flux:icon name="funnel" class="w-5 h-5" />
                </flux:button>
                <flux:menu class="w-80 p-4 space-y-3">
                    {{ $filters }}
                </flux:menu>
            </flux:dropdown>
        @endif

        @if($addAction)
            <button wire:click="{{ $addAction }}" class="flex items-center px-4 py-2 text-sm font-medium text-white bg-slate-800 border border-transparent rounded-lg shadow-sm hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2">
                <flux:icon name="plus" class="w-4 h-4 mr-2"/>
                {{ __($addLabel) }}
            </button>
        @endif
    </div>
</div>
