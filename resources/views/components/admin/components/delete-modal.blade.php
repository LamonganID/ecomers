@props([
    'model' => 'confirmingDelete',
    'itemType' => 'item',
    'deleteAction' => 'deleteItem'
])

<flux:modal wire:model="{{ $model }}" max-width="sm" dismissible>
    <div class="p-6">
        <flux:heading size="lg" class="mb-4">{{ __('Confirm Delete') }}</flux:heading>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">{{ __('Are you sure you want to delete this ' . $itemType . '? This action cannot be undone.') }}</p>
        <div class="flex justify-end gap-3">
            <flux:button variant="ghost" wire:click="$set('{{ $model }}', false)">
                {{ __('Cancel') }}
            </flux:button>
            <flux:button variant="danger" wire:click="{{ $deleteAction }}" autofocus>
                {{ __('Delete') }}
            </flux:button>
        </div>
    </div>
</flux:modal>
