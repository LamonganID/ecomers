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
                {{ __('Edit Product') }}
            </flux:heading>
            <flux:subheading class="text-gray-500 dark:text-gray-400">
                {{ __('Update product information') }}
            </flux:subheading>
        </div>
        <flux:button variant="ghost" color="gray" size="sm" href="{{ route('admin.products.index') }}" class="shadow-sm">
            <flux:icon name="arrow-left" class="w-4 h-4 mr-2" />
            Back to Products
        </flux:button>
    </div>

    {{-- Form --}}
    <div class="bg-white dark:bg-gray-900 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-6">
        <form wire:submit.prevent="update" enctype="multipart/form-data" class="space-y-6">
            <flux:fieldset class="space-y-4">
                <flux:field>
                    <flux:label for="name">Product Name *</flux:label>
                    <flux:input id="name" wire:model="name" placeholder="Enter product name" />
                    @error('name') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>

                <flux:field>
                    <flux:label for="slug">Slug</flux:label>
                    <flux:input id="slug" wire:model="slug" placeholder="product-slug" readonly />
                    <flux:description>Auto-generated from product name</flux:description>
                </flux:field>

                <flux:field>
                    <flux:label for="description">Description</flux:label>
                    <flux:textarea id="description" wire:model="description" rows="4" placeholder="Enter product description" />
                    @error('description') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <flux:field>
                        <flux:label for="price">Price *</flux:label>
                        <flux:input id="price" type="number" wire:model="price" step="0.01" min="0" placeholder="0.00" />
                        @error('price') <flux:error>{{ $message }}</flux:error> @enderror
                    </flux:field>

                    <flux:field>
                        <flux:label for="stock">Stock *</flux:label>
                        <flux:input id="stock" type="number" wire:model="stock" min="0" placeholder="0" />
                        @error('stock') <flux:error>{{ $message }}</flux:error> @enderror
                    </flux:field>
                </div>

                <flux:field>
                    <flux:label for="category_id">Category *</flux:label>
                    <flux:select id="category_id" wire:model="category_id">
                        <flux:select.option value="">Select a category</flux:select.option>
                        @foreach($categories as $category)
                            <flux:select.option value="{{ $category->id }}">{{ $category->name }}</flux:select.option>
                        @endforeach
                    </flux:select>
                    @error('category_id') <flux:error>{{ $message }}</flux:error> @enderror
                </flux:field>

                {{-- Existing Images --}}
                @if(!empty($existingImages))
                    <flux:field>
                        <flux:label>Current Images</flux:label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($existingImages as $image)
                                <div class="relative">
                                    <img src="{{ asset('storage/' . $image['image_path']) }}" alt="Product Image" class="w-full h-24 object-cover rounded-lg border">
                                    <button type="button" wire:click="removeImage({{ $image['id'] }})" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600">
                                        ×
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </flux:field>
                @endif

                <flux:field>
                    <flux:label for="images">Add New Images</flux:label>
                    <input type="file" id="images" wire:model="images" multiple accept="image/*" class="block w-full text-sm text-gray-500
                        file:mr-4 file:py-2 file:px-4
                        file:rounded-full file:border-0
                        file:text-sm file:font-semibold
                        file:bg-violet-50 file:text-violet-700
                        hover:file:bg-violet-100
                    "/>
                    @error('images.*') <flux:error>{{ $message }}</flux:error> @enderror
                    @if ($images)
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4">
                        @foreach($images as $preview)
                            <img src="{{ $preview->temporaryUrl() }}" class="rounded-lg shadow border">
                        @endforeach
                    </div>
                    @endif

                </flux:field>
            </flux:fieldset>

            {{-- Footer --}}
            <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                <flux:button variant="ghost" color="gray" href="{{ route('admin.products.index') }}">
                    Cancel
                </flux:button>
                <flux:button variant="primary" type="submit">
                    <flux:icon name="pencil" class="w-4 h-4 mr-2" />
                    Update Product
                </flux:button>
            </div>
        </form>
    </div>
</div>
