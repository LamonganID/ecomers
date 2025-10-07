@props([
    'icon' => 'archive-box',
    'title' => 'No items found',
    'message' => 'Get started by creating your first item.',
    'action' => '',
    'actionLabel' => 'Add Item',
    'colspan' => 9
])

<flux:table.row>
    <flux:table.cell colspan="{{ $colspan }}" class="text-center py-8">
        <div class="flex flex-col items-center gap-3">
            <flux:icon name="{{ $icon }}" class="h-12 w-12 text-gray-400" />
            <flux:heading size="lg" class="text-gray-900 dark:text-white">
                {{ __($title) }}
            </flux:heading>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ __($message) }}
            </p>
            @if($action)
                <flux:button variant="primary" wire:click="{{ $action }}">
                    <flux:icon name="plus" class="w-4 h-4 mr-2" />
                    {{ __($actionLabel) }}
                </flux:button>
            @endif
        </div>
    </flux:table.cell>
</flux:table.row>
