<div class="space-y-6">
    {{-- Flash message --}}
    <livewire:admin.components.flash-message />

    {{--  Header --}}
    <livewire:admin.components.page-header
        title="Categories"
        subtitle="Manage product categories"
        addAction="addCategory"
        addLabel="Add Category">
        <div>
            <flux:input size="md" placeholder="Search category name..."
                class="w-full" wire:model.lazy="search" />
        </div>
        <div class="flex items-center justify-between pt-2 border-t border-gray-100 dark:border-gray-800">
            <button type="button"
                class="text-xs text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white"
                wire:click="resetFilters">
                Clear filters
            </button>
            <button type="button"
                class="flex items-center px-3 py-1 text-xs font-medium text-white bg-slate-800 border border-transparent rounded-lg shadow-sm hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2"
                wire:click="addCategory">
                <flux:icon name="plus" class="w-4 h-4 mr-1"/>
                Add Category
            </button>
        </div>
    </livewire:admin.components.page-header>

    {{-- Statistics --}}
    <livewire:admin.partials.statistic />

    {{-- Categories Table --}}
    <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900">
        <flux:table wire:loading.class="opacity-50 cursor-not-allowed" >
            <flux:table.head class="bg-gray-100 dark:bg-gray-800">
                <flux:table.row>
                    <flux:table.heading class="px-4 py-3">#</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Category</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Slug</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Image</flux:table.heading>
                    <flux:table.heading sortable :sorted="$sortBy === 'created_at'" :direction="$sortDirection"
                        wire:click="sort('created_at')" class="px-4 py-3">Date</flux:table.heading>
                    <flux:table.heading class="px-4 py-3 text-right">Actions</flux:table.heading>
                </flux:table.row>
            </flux:table.head>

            <flux:table.body>
                @forelse ($categories as $category)
                {{-- @dd($category) --}}
                    <flux:table.row :key="$category->id"
                        class="hover:bg-gray-50 dark:hover:bg-gray-800 transition duration-200">
                        
                        {{-- Number --}}
                        <flux:table.cell>
                            {{ ($categories->currentPage() - 1) * $categories->perPage() + $loop->iteration }}
                        </flux:table.cell>

                        {{-- Category --}}
                        <flux:table.cell class="flex items-center gap-3">
                            <div>
                                <span class="font-medium text-gray-900 dark:text-gray-200">
                                    {{ $category->name }}
                                </span>
                            </div>
                        </flux:table.cell>

                        {{-- Slug --}}
                        <flux:table.cell class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $category->slug }}
                        </flux:table.cell>

                        {{-- Image --}}
                        <flux:table.cell>
                            @if ($category->path_gambar)
                                <img src="{{ asset('storage/' . $category->path_gambar) }}" alt="{{ $category->name }}" class="w-16 h-16 object-cover rounded" loading="lazy" />
                            @else
                                <div class="w-16 h-16 bg-gray-200 dark:bg-gray-700 rounded flex items-center justify-center">
                                    <flux:icon name="image" class="w-6 h-6 text-gray-400" />
                                </div>
                            @endif
                        </flux:table.cell>

                        {{-- Date --}}
                        <flux:table.cell class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $category->created_at->format('Y-m-d') }}
                        </flux:table.cell>

                        {{-- Actions --}}
                        <flux:table.cell>
                            <div class="flex justify-end">
                                <x-admin.components.action-dropdown>
                                    <flux:menu.item as="button" wire:click="editCategory({{ $category->id }})" wire:loading.attr="disabled" wire:loading.class="opacity-50" icon="pencil">
                                        <span wire:loading.remove>Edit</span>
                                        <span wire:loading>Editing...</span>
                                    </flux:menu.item>
                                    <flux:menu.item as="button" wire:click="confirmDelete({{ $category->id }})" wire:loading.attr="disabled" wire:loading.class="opacity-50" icon="trash">
                                        <span wire:loading.remove>Delete</span>
                                        <span wire:loading>Deleting...</span>
                                    </flux:menu.item>
                                </x-admin.components.action-dropdown>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <livewire:admin.components.empty-state
                        icon="folder"
                        title="No categories found"
                        message="Get started by creating your first category."
                        action="addCategory"
                        actionLabel="Add Category"
                        colspan="6" />
                @endforelse
            </flux:table.body>
        </flux:table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $categories->links() }}
    </div>

    {{-- Delete Confirmation Modal --}}
    <x-admin.components.delete-modal
        model="confirmingDelete"
        itemType="category"
        deleteAction="deleteCategory" />

</div>
