<div class="space-y-6">
    {{-- Flash message --}}
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg shadow-md text-sm flex items-center gap-2">
            <flux:icon name="check-circle" class="w-5 h-5 text-green-500" />
            {{ session('message') }}
        </div>
    @endif

    {{--  Header --}}
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="2xl" class="font-bold text-gray-900 dark:text-white">
                {{ __('Products') }}
            </flux:heading>
            <flux:subheading class="text-gray-500 dark:text-gray-400">
                {{ __('Manage your product inventory efficiently') }}
            </flux:subheading>
        </div>
        <flux:button variant="primary" color="sky" size="sm" wire:click="$set('showModal', true)" class="shadow-sm">
            <flux:icon name="plus" class="w-4 h-4 mr-2" />
            Add Product
        </flux:button>
    </div>

    {{-- Filters --}}
    <div class="flex flex-wrap gap-4 items-center">
        <flux:input size="md" placeholder="🔍 Search product name or code..."
            class="w-64" wire:model.live="search" />

        <select
            class="border border-gray-300 dark:border-gray-700 rounded-lg px-3 py-2 text-sm bg-white dark:bg-gray-800 focus:ring-2 focus:ring-sky-500 focus:outline-none transition"
            wire:model.live="categoryFilter">
            <option value="">All Categories</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    {{-- Products Table --}}
    <div class="overflow-x-auto rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900">
        <flux:table>
            <flux:table.head class="bg-gray-100 dark:bg-gray-800">
                <flux:table.row>
                    <flux:table.heading class="px-4 py-3">#</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Product</flux:table.heading>
                    <flux:table.heading class="px-4 py-3">Code</flux:table.heading>
                    <flux:table.heading sortable :sorted="$sortBy === 'category_id'" :direction="$sortDirection"
                        wire:click="sort('category_id')" class="px-4 py-3">Category</flux:table.heading>
                    <flux:table.heading sortable :sorted="$sortBy === 'price'" :direction="$sortDirection"
                        wire:click="sort('price')" class="px-4 py-3">Price</flux:table.heading>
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
                    <flux:table.row :key="$product->id"
                        class="hover:bg-gray-50 dark:hover:bg-gray-800 transition duration-200">
                        
                        {{-- Number --}}
                        <flux:table.cell>
                            {{ ($products->currentPage() - 1) * $products->perPage() + $loop->iteration }}
                        </flux:table.cell>

                        {{-- Product --}}
                        <flux:table.cell class="flex items-center gap-3">
                            <flux:avatar size="sm" src="{{ $product->path_gambar }}" />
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
                        <flux:table.cell variant="strong" class="text-gray-900 dark:text-gray-100">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </flux:table.cell>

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
                            <div class="flex justify-end gap-2">
                                <flux:button variant="primary" color="sky" size="sm"
                                    wire:click="editProduct({{ $product->id }})" aria-label="Edit">
                                    <flux:icon name="pencil" class="w-4 h-4" />
                                </flux:button>
                                <flux:button variant="danger" size="sm"
                                    wire:click="deleteProduct({{ $product->id }})"
                                    wire:confirm="Are you sure you want to delete this product?"
                                    aria-label="Delete">
                                    <flux:icon name="trash" class="w-4 h-4" />
                                </flux:button>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="9" class="text-center py-8">
                            <div class="flex flex-col items-center gap-3">
                                <flux:icon name="package" class="h-12 w-12 text-gray-400" />
                                <flux:heading size="lg" class="text-gray-900 dark:text-white">
                                    No products found
                                </flux:heading>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    Get started by creating your first product.
                                </p>
                                <flux:button variant="primary" wire:click="$set('showModal', true)">
                                    <flux:icon name="plus" class="w-4 h-4 mr-2" />
                                    Add Product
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
        {{ $products->links() }}
    </div>

    {{-- Modal --}}
    <flux:modal wire:model="showModal" max-width="2xl">
        <div class="space-y-6">
            {{-- Header --}}
            <div class="flex items-center justify-between border-b pb-3">
                <flux:heading size="xl" class="text-gray-900 dark:text-white">
                    {{ $editingId ? 'Edit Product' : 'Add New Product' }}
                </flux:heading>
            </div>

            <form wire:submit.prevent="{{ $editingId ? 'updateProduct' : 'addProduct' }}">
                <flux:fieldset class="space-y-4">
                    <flux:field>
                        <flux:label for="name">Product Name</flux:label>
                        <flux:input id="name" wire:model="editingProduct.name" placeholder="Enter product name" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="description">Description</flux:label>
                        <flux:textarea id="description" wire:model="editingProduct.description" rows="3"
                            placeholder="Enter product description" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="price">Price</flux:label>
                        <flux:input id="price" type="number" wire:model="editingProduct.price" step="0.01"
                            placeholder="0.00" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="category">Category</flux:label>
                        <flux:select id="category" wire:model="editingProduct.category_id">
                            <flux:select.option value="">Select a category</flux:select.option>
                            @foreach($categories as $category)
                                <flux:select.option value="{{ $category->id }}">{{ $category->name }}</flux:select.option>
                            @endforeach
                        </flux:select>
                    </flux:field>
                </flux:fieldset>

                {{-- Footer --}}
                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button type="button" wire:click="$set('showModal', false)"
                        class="px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 transition">
                        Cancel
                    </button>
                    <flux:button variant="primary" type="submit">
                        {{ $editingId ? 'Update Product' : 'Create Product' }}
                    </flux:button>
                </div>
            </form>
        </div>
    </flux:modal>
</div>
