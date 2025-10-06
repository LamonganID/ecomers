<div>
    {{-- Close your eyes. Count to one. That is how long forever feels. --}}
    <flux:heading size="2xl">Create Category</flux:heading>
    <form wire:submit.prevent="save">
        <div class="mb-4">
            <flux:input id="name" label="Category Name" type="text" wire:model="name" />
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <flux:input id="slug" label="Slug" type="text" wire:model="slug" />
            @error('slug') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="mb-4">
            <flux:input type="file" id="image" label="Category Image" wire:model="image" />
            @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="flex items-center justify-between">
            <flux:button type="submit" variant="primary" wire:loading.attr="disabled" wire:loading.class="opacity-50 cursor-not-allowed">
                <span wire:loading.remove>Create Category</span>
                <span wire:loading class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Creating...
                </span>
            </flux:button>
            <flux:button type="button" variant="outline" wire:click="cancel">
                Cancel
            </flux:button>
            <flux:button type="button" variant="outline" wire:click="resetForm">
                Reset
            </flux:button>
        </div>
    </form>
</div>
