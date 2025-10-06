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
                {{ __('Categories') }}
            </flux:heading>
            <flux:subheading class="text-gray-500 dark:text-gray-400">
                {{ __('Manage product categories') }}
            </flux:subheading>
        </div>
        <button wire:click="addCategory" wire:loading.attr="disabled" wire:loading.class="opacity-50 cursor-not-allowed" class="flex items-center px-4 py-2 text-sm font-medium text-white bg-slate-800 border border-transparent rounded-lg shadow-sm hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2">
            <span wire:loading.remove wire:target="addCategory">
                <flux:icon name="plus" class="w-4 h-4 mr-2"/>
                {{ __('Add Product') }}
            </span>
            <span wire:loading wire:target="addCategory" class="flex items-center">
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Loading...
            </span>
        </button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap gap-4 items-center">
        <flux:input size="md" placeholder="Search category name..."
            class="w-64" wire:model.live.debounce.500ms="search" />
    </div>

    {{-- Categories Table --}}
    <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900">
        <flux:table>
            <flux:table.head class="bg-gray-100 dark:bg-gray-800">
                <flux:table.row>
                    <flux:table.heading class="px-4 py-3">#</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Category</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Slug</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Image</flux:table.heading>
                    <flux:table.heading class="px-4 py-3 text-right">Actions</flux:table.heading>
                </flux:table.row>
            </flux:table.head>

            <flux:table.body>
                @forelse ($categories as $category)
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

                        {{-- Actions --}}
                        <flux:table.cell>
                            <div class="flex justify-end">
                                <flux:dropdown position="bottom" align="end">
                                    <flux:button variant="ghost" size="sm" icon="ellipsis-vertical" />
                                    <flux:menu>
                                        <flux:menu.item as="button" wire:click="editCategory({{ $category->id }})" wire:loading.attr="disabled" wire:loading.class="opacity-50" icon="pencil">
                                            <span wire:loading.remove>Edit</span>
                                            <span wire:loading>Editing...</span>
                                        </flux:menu.item>
                                        <flux:menu.item as="button" wire:click="confirmDelete({{ $category->id }})" wire:loading.attr="disabled" wire:loading.class="opacity-50" icon="trash">
                                            <span wire:loading.remove>Delete</span>
                                            <span wire:loading>Deleting...</span>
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
                                <flux:icon name="folder" class="h-12 w-12 text-gray-400" />
                                <flux:heading size="lg" class="text-gray-900 dark:text-white">
                                    No categories found
                                </flux:heading>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Get started by creating your first category.
                                </p>
                                <flux:button variant="primary" wire:click="addCategory">
                                    <flux:icon name="plus" class="w-4 h-4 mr-2" />
                                    Add Category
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
        {{ $categories->links() }}
    </div>

    {{-- Delete Confirmation Modal --}}
    <flux:modal wire:model="confirmingDelete" max-width="sm" dismissible>
        <div class="p-6">
            <flux:heading size="lg" class="mb-4">{{ __('Confirm Delete') }}</flux:heading>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">{{ __('Are you sure you want to delete this category? This action cannot be undone.') }}</p>
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('confirmingDelete', false)">
                    {{ __('Cancel') }}
                </flux:button>
                <flux:button variant="danger" wire:click="deleteCategory" wire:loading.attr="disabled" wire:loading.class="opacity-50" autofocus>
                    <span wire:loading.remove>{{ __('Delete') }}</span>
                    <span wire:loading>Deleting...</span>
                </flux:button>
            </div>
        </div>
    </flux:modal>

</div>
