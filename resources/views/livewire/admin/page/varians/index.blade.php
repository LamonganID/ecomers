<div class="space-y-6">
    {{-- Flash message --}}
    <livewire:admin.components.flash-message />

    {{--  Header --}}
    <livewire:admin.components.page-header
        title="Variants"
        subtitle="Manage product variants"
        addAction="addvarian"
        addLabel="Add Variant">
        <div>
            <flux:input size="md" placeholder="Search variant size or color..."
                class="w-full" wire:model.lazy="search" />
        </div>
        <div class="flex items-center justify-between pt-2 border-t border-gray-100 dark:border-gray-800">
            <button type="button"
                class="text-xs text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white"
                wire:click="resetFilters">
                Clear filters
            </button>
        </div>
    </livewire:admin.components.page-header>

    {{-- Statistics --}}
    <livewire:admin.partials.statistic />

    {{-- Variants Table --}}
    <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900">
        <flux:table wire:loading.class="opacity-50 cursor-not-allowed" >
            <flux:table.head class="bg-gray-100 dark:bg-gray-800">
                <flux:table.row>
                    <flux:table.heading class="px-4 py-3">#</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Size</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Color</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Stock</flux:table.heading>
                    <flux:table.heading sortable :sorted="$sortBy === 'created_at'" :direction="$sortDirection"
                        wire:click="sort('created_at')" class="px-4 py-3">Date</flux:table.heading>
                    <flux:table.heading class="px-4 py-3 text-right">Actions</flux:table.heading>
                </flux:table.row>
            </flux:table.head>

            <flux:table.body>
                @forelse ($varians as $varian)
                {{-- @dd($varian) --}}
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

                        {{-- Date --}}
                        <flux:table.cell class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $varian->created_at->format('Y-m-d') }}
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
                    <livewire:admin.components.empty-state
                        icon="package"
                        title="No variants found"
                        message="Get started by creating your first variant."
                        action="addvarian"
                        actionLabel="Add Variant"
                        colspan="6" />
                @endforelse
            </flux:table.body>
        </flux:table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $varians->links() }}
    </div>

    {{-- Delete Confirmation Modal --}}
    <x-admin.components.delete-modal
        model="confirmingDelete"
        itemType="variant"
        deleteAction="delete" />

</div>
