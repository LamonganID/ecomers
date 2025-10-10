<div class="space-y-6">
    {{-- Flash message --}}
    <livewire:admin.components.flash-message />

    {{--  Header --}}
    <livewire:admin.components.page-header
        title="Products"
        subtitle="Manage your product inventory efficiently"
        addAction="addProduct"
        addLabel="Add Product">
        <div>
            <flux:input size="md" placeholder="Search product name or code..."
                class="w-10" wire:model.lazy="search" />
        </div>
        <div>
            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Category</label>
            <select
                class="w-full border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-800 focus:ring-2 focus:ring-sky-500 focus:outline-none transition"
                wire:model.lazy="categoryFilter">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Stock</label>
            <select
                class="w-full border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-800 focus:ring-2 focus:ring-sky-500 focus:outline-none transition"
                wire:model.lazy="stockFilter">
                <option value="">All Stock</option>
                <option value="in_stock">In Stock</option>
                <option value="low_stock">Low Stock</option>
                <option value="out_of_stock">Out of Stock</option>
            </select>
        </div>
        <div class="flex items-center justify-between pt-2 border-t border-gray-100 dark:border-gray-800">
            <button type="button"
                class="text-xs text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white"
                wire:click="resetFilters">
                Clear filters
            </button>
            <button type="button"
                class="flex items-center px-3 py-1 text-xs font-medium text-white bg-slate-800 border border-transparent rounded-lg shadow-sm hover:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-900 focus:ring-offset-2"
                wire:click="addProduct">
                <flux:icon name="plus" class="w-4 h-4 mr-1"/>
                Add product
            </button>
        </div>
    </livewire:admin.components.page-header>

    {{-- Statistics --}}
    <livewire:admin.partials.statistic />

    {{-- Products Table --}}
    <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900">
        <flux:table wire:loading.class="opacity-50 cursor-not-allowed" >
            <flux:table.head class="bg-gray-100 dark:bg-gray-800">
                <flux:table.row>
                    <flux:table.heading class="px-4 py-3">#</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Product</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Code</flux:table.heading>
                    <flux:table.heading sortable :sorted="$sortBy === 'category_id'" :direction="$sortDirection"
                        wire:click="sort('category_id')" class="px-4 py-3">Category</flux:table.heading>
                    {{-- <flux:table.heading sortable :sorted="$sortBy === 'price'" :direction="$sortDirection"
                        wire:click="sort('price')" class="px-4 py-3">Price</flux:table.heading> --}}
                    <flux:table.heading class="px-4 py-3">Stock</flux:table.heading>
                    <flux:table.heading sortable :sorted="$sortBy === 'total_stock'" :direction="$sortDirection"
                        wire:click="sort('total_stock')" class="px-4 py-3">Total</flux:table.heading>
                    <flux:table.heading sortable :sorted="$sortBy === 'created_at'" :direction="$sortDirection"
                        wire:click="sort('created_at')" class="px-4 py-3">Date</flux:table.heading>
                    <flux:table.heading class="px-4 py-3 text-right">Actions</flux:table.heading>
                </flux:table.row>
            </flux:table.head>

            <flux:table.body>
                @forelse ($products as $product)
                {{-- @dd($product) --}}
                    <flux:table.row :key="$product->id"
                        class="hover:bg-gray-50 dark:hover:bg-gray-800 transition duration-200">

                        {{-- Number --}}
                        <flux:table.cell wire:key="getRowNumberAttribute">
                            {{ $product->row_number ?? $loop->iteration }}
                        </flux:table.cell>

                        {{-- Product --}}
                        <flux:table.cell class="flex items-center gap-3">
                            <img class="w-16 h-16 object-cover rounded" src="{{ $product->path_gambar ?? 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjQiIGhlaWdodD0iNjQiIHZpZXdCb3g9IjAgMCA2NCA2NCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHJlY3Qgd2lkdGg9IjY0IiBoZWlnaHQ9IjY0IiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik0yMCAyMEgyNFYyNEgyMFYyMFoiIGZpbGw9IiM5Q0E0QUYiLz4KPHBhdGggZD0iTTIwIDI0SDI0VjI4SDIwVjI0WiIgZmlsbD0iIzlDQTQ5QSIvPgo8cGF0aCBkPSJNMjQgMjBIMjhWMjRIMjRWIDIwWiIgZmlsbD0iIzlDQTQ5QSIvPgo8L3N2Zz4=' }}" alt="{{ $product->name }}" />
                            <div>
                                <span class="font-medium text-gray-900 dark:text-gray-200">
                                    {{ $product->name }}
                                </span>
                                @if($product->description)
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ Str::limit($product->description, 40) }}
                                    </p>
                                @endif
                            </div>
                        </flux:table.cell>

                        {{-- Code --}}
                        <flux:table.cell class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $product->kodeproducts }}
                        </flux:table.cell>

                        {{-- Category --}}
                        <flux:table.cell>
                            @if($product->category)
                                <flux:badge size="sm" color="primary">
                                    {{ $product->category->name }}
                                </flux:badge>
                            @else
                                <span class="text-sm text-gray-500 dark:text-gray-400">No Category</span>
                            @endif
                        </flux:table.cell>

                        {{-- Price --}}
                        {{-- <flux:table.cell variant="strong" class="text-gray-900 dark:text-gray-100">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </flux:table.cell> --}}

                        {{-- Stock Status --}}
                        <flux:table.cell>
                            <flux:badge size="sm" :color="$product->total_stock_status_color">
                                {{ $product->total_stock_status }}
                            </flux:badge>
                        </flux:table.cell>

                        {{-- Total Stock --}}
                        <flux:table.cell>
                            <div class="text-sm text-gray-900 dark:text-gray-200">
                                {{ $product->total_stock }}
                            </div>
                            @if($product->varians->count() > 0)
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    +{{ $product->varians->sum('stock') }} variants
                                </div>
                            @endif
                        </flux:table.cell>

                        {{-- Date --}}
                        <flux:table.cell class="text-sm text-gray-600 dark:text-gray-400">
                            {{ $product->created_at->format('Y-m-d') }}
                        </flux:table.cell>

                        {{-- Actions --}}
                        <flux:table.cell>
                            <div class="flex justify-end">
                                <x-admin.components.action-dropdown>
                                    @if($product->varians->count() > 0)
                                        <flux:menu.item color="green" as="button" wire:click="showVariants({{ $product->id }})" icon="eye">
                                            Variants
                                        </flux:menu.item>
                                    @endif
                                    <flux:menu.item  as="button" href="{{ route('admin.products.edit', $product) }}" icon="pencil">
                                        Edit
                                    </flux:menu.item>
                                    <flux:menu.item as="button" variant="danger" icon="trash" wire:click="confirmDelete({{ $product->id }})">Delete</flux:menu.item>
                                </x-admin.components.action-dropdown>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <livewire:admin.components.empty-state
                        icon="archive-box"
                        title="No products found"
                        message="Get started by creating your first product."
                        action="addProduct"
                        actionLabel="Add Product"
                        colspan="9" />
                @endforelse
            </flux:table.body>
        </flux:table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $products->links() }}
    </div>

    {{-- Delete Confirmation Modal --}}
    <x-admin.components.delete-modal
        model="confirmingDelete"
        itemType="product"
        deleteAction="deleteProduct" />

    {{-- Delete Variant Confirmation Modal --}}
    <flux:modal wire:model="confirmingDeleteVarian" max-width="sm" dismissible>
        <div class="p-6">
            <flux:heading size="lg" class="mb-4">{{ __('Confirm Delete Variant') }}</flux:heading>
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-6">{{ __('Are you sure you want to delete this variant? This action cannot be undone.') }}</p>
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" wire:click="$set('confirmingDeleteVarian', false)">
                    {{ __('Cancel') }}
                </flux:button>
                <flux:button variant="danger" wire:click="deleteVarian" autofocus>
                    {{ __('Delete') }}
                </flux:button>
            </div>
        </div>
    </flux:modal>

    {{-- Variants Modal --}}
    <flux:modal wire:model="showVariantsModal" max-width="4xl" dismissible>
        <div class="p-6">
            <flux:heading size="lg" class="mb-4">{{ __('Variants for') }} {{ $selectedProduct->name ?? '' }}</flux:heading>
            @if($selectedProduct && $selectedProduct->varians->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                        <thead class="bg-gray-100 dark:bg-gray-900">
                            <tr>
                                <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">Size</th>
                                <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">Color</th>
                                <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">Price</th>
                                <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">Stock</th>
                                <th class="px-4 py-2 text-left text-gray-700 dark:text-gray-300">Status</th>
                                <th class="px-4 py-2 text-right text-gray-700 dark:text-gray-300">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($selectedProduct->varians as $varian)
                            <tr>
                                <td class="px-4 py-2">{{ $varian->size }}</td>
                                <td class="px-4 py-2">{{ $varian->color }}</td>
                                <td class="px-4 py-2">{{Number_Format ($varian->price, '0',',','.') }}</td>
                                <td class="px-4 py-2">{{ $varian->stock }}</td>
                                <td class="px-4 py-2">
                                    @if($varian->stock <= 0)
                                        <span class="text-red-600 font-semibold">Out of Stock</span>
                                    @elseif($varian->stock <= 10)
                                        <span class="text-yellow-600 font-semibold">Low Stock</span>
                                    @else
                                        <span class="text-green-600 font-semibold">In Stock</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2 text-right">
                                    <flux:button size="xs" variant="danger" wire:click="confirmDeleteVarian({{ $varian->id }})">
                                        Delete
                                    </flux:button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('No variants found for this product.') }}</p>
            @endif
            <div class="flex justify-end mt-4">
                <flux:button variant="ghost" wire:click="$set('showVariantsModal', false)">
                    {{ __('Close') }}
                </flux:button>
            </div>
        </div>
    </flux:modal>

</div>
