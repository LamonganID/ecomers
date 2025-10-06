<div class="max-w-2xl mx-auto space-y-6">
    {{-- Header --}}
    <div>
        <flux:heading size="xl" class="font-bold text-gray-900 dark:text-white">
            {{ __('Edit FAQ') }}
        </flux:heading>
        <flux:subheading class="text-gray-500 dark:text-gray-400">
            {{ __('Update the frequently asked question') }}
        </flux:subheading>
    </div>

    {{-- Form --}}
    <form wire:submit="update" class="space-y-6">
        <flux:fieldset>
            <flux:field>
                <flux:label>{{ __('Question') }}</flux:label>
                <flux:input wire:model="question" placeholder="Enter the FAQ question" />
                @error('question') <flux:error>{{ $message }}</flux:error> @enderror
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Answer') }}</flux:label>
                <flux:textarea wire:model="answer" rows="6" placeholder="Enter the FAQ answer" />
                @error('answer') <flux:error>{{ $message }}</flux:error> @enderror
            </flux:field>

            <flux:field>
                <flux:label>{{ __('Order') }}</flux:label>
                <flux:input type="number" wire:model="order" placeholder="0" />
                @error('order') <flux:error>{{ $message }}</flux:error> @enderror
            </flux:field>
        </flux:fieldset>

        {{-- Actions --}}
        <div class="flex justify-end gap-3">
            <flux:button variant="ghost" href="{{ route('admin.faqs.index') }}">
                {{ __('Cancel') }}
            </flux:button>
            <flux:button type="submit" variant="primary" wire:loading.attr="disabled">
                {{ __('Update FAQ') }}
            </flux:button>
        </div>
    </form>
</div>
