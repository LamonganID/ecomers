<div class="space-y-6">
    {{-- Flash message --}}
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-md text-sm flex items-center gap-2">
            <flux:icon name="check-circle" class="w-5 h-5 text-green-500" />
            {{ session('message') }}
        </div>
    @endif

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl" class="font-bold text-gray-900 dark:text-white">
                {{ __('Variants') }}
            </flux:heading>
            <flux:subheading class="text-gray-500 dark:text-gray-400">
                {{ __('Manage product variants') }}
            </flux:subheading>
        </div>
        <button wire:click="addvarian" class="flex items-center px-4 py-2 text-sm font-medium text-white bg-slate-800 border border-transparent rounded-lg shadow-sm hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2">
            <flux:icon name="plus" class="w-4 h-4 mr-2"/>
            {{ __('Add Varian') }}
        </button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap gap-4 items-center">
        <flux:input size="md" placeholder="Search variant size or color..."
            class="w-64" wire:model.live="search" />
    </div>

    {{-- Variants Table --}}
    <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900">
        <flux:table>
            <flux:table.head class="bg-gray-100 dark:bg-gray-800">
                <flux:table.row>
                    <flux:table.heading class="px-4 py-3">#</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Size</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Color</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Stock</flux:table.heading>
                    <flux:table.heading class="px-4 py-3 text-right">Actions</flux:table.heading>
                </flux:table.row>
            </flux:table.head>

            <flux:table.body>
                @forelse ($varians as $varian)
                    <flux:table.row :key="$varian->id"
                        class="hover:bg-gray-50 dark:hover:bg-gray-800 transition duration-200">

                        {{-- Number --}}
                        <flux:table.cell>
                            {{ ($varians->currentPage() - 1) * $varians->perPage() + $loop->iteration }}
                        </flux:table.cell>

                        {{-- Size --}}
                        <flux:table.cell class="text-sm text-gray-900 dark:text-gray-200">
                            {{ $varian->size }}
                        </flux:table.cell>

                        {{-- Color --}}
                        <flux:table.cell class="text-sm text-gray-900 dark:text-gray-200">
                            {{ $varian->color }}
                        </flux:table.cell>

                        {{-- Stock --}}
                        <flux:table.cell>
                            <flux:badge size="sm" :color="$varian->stock > 0 ? 'success' : 'danger'">
                                {{ $varian->stock }}
                            </flux:badge>
                        </flux:table.cell>

                        {{-- Actions --}}
                        <flux:table.cell>
                            <div class="flex justify-end">
                                <flux:dropdown position="bottom" align="end">
                                    <flux:button variant="ghost" size="sm" icon="ellipsis-vertical" />
                                    <flux:menu>
                                        <flux:menu.item as="button" wire:click="editvarian({{ $varian->id }})" icon="pencil">
                                            Edit
                                        </flux:menu.item>
                                        <flux:menu.item as="button" wire:click="confirmDelete({{ $varian->id }})" icon="trash">
                                            Delete
                                        </flux:menu.item>
                                    </flux:menu>
                                </flux:dropdown>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="5" class="text-center py-8">
                            <div class="flex flex-col items-center gap-3">
                                <flux:icon name="package" class="h-12 w-12 text-gray-400" />
                                <flux:heading size="lg" class="text-gray-900 dark:text-white">
                                    No variants found
                                </flux:heading>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Get started by creating your first variant.
                                </p>
                                <flux:button variant="primary" wire:click="addvarian">
                                    <flux:icon name="plus" class="w-4 h-4 mr-2" />
                                    Add Variant
                                </flux:button>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.body>
        </flux:table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $varians->links() }}
    </div>

    {{-- Delete Confirmation Modal --}}
    <flux:modal wire:model="confirmingDelete" max-width="sm" dismissible>
        <div class="p-6">
            <flux:heading size="lg" class="mb-4">{{ __('Confirm Delete') }}</flux:heading>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">{{ __('Are you sure you want to delete this variant? This action cannot be undone.') }}</p>
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('confirmingDelete', false)">
                    {{ __('Cancel') }}
                </flux:button>
                <flux:button variant="danger" wire:click="delete" autofocus>
                    {{ __('Delete') }}
                </flux:button>
            </div>
        </div>
    </flux:modal>

</div>
