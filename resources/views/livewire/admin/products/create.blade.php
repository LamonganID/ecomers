<div class="space-y-6">
    <form wire:submit.prevent="save" class="space-y-6">

        {{-- Message --}}
        @if (session()->has('message'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg">
                {{ session('message') }}
            </div>
        @endif

        {{-- Product Info --}}
        <div class="bg-white dark:bg-zinc-900 shadow rounded-lg p-6 space-y-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Product Information</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 font-medium">Name</label>
                    <input type="text" wire:model.live="name"
                        class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-zinc-800 dark:border-zinc-700">
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium">Slug</label>
                    <input type="text" wire:model="slug" readonly
                        class="w-full border rounded-lg px-3 py-2 bg-gray-100 dark:bg-zinc-700 dark:text-gray-300">
                </div>

                <div>
                    <label class="block mb-1 font-medium">Category</label>
                    <select wire:model="category_id"
                        class="w-full border rounded-lg px-3 py-2 dark:bg-zinc-800 dark:border-zinc-700">
                        <option value="">-- Select Category --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium">Price (Rp)</label>
                    <input type="number" wire:model="price"
                        class="w-full border rounded-lg px-3 py-2 dark:bg-zinc-800 dark:border-zinc-700">
                    @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium">Stock</label>
                    <input type="number" wire:model="stock"
                        class="w-full border rounded-lg px-3 py-2 dark:bg-zinc-800 dark:border-zinc-700">
                    @error('stock') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
            </div>

            <div>
                <label class="block mb-1 font-medium">Description</label>
                <textarea wire:model="description" rows="4"
                    class="w-full border rounded-lg px-3 py-2 dark:bg-zinc-800 dark:border-zinc-700"></textarea>
                @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Upload Images --}}
        <div class="bg-white dark:bg-zinc-900 shadow rounded-lg p-6 space-y-4">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Product Images</h2>

            @error('images.*.file') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

            <div class="space-y-4">
                @foreach ($images as $index => $image)
                    <div class="flex items-center gap-3">
                        <input type="file" wire:model="images.{{ $index }}.file" class="w-1/3">
                        <input type="text" wire:model="images.{{ $index }}.alt" placeholder="Alt text" class="w-1/3">
                        <input type="checkbox" wire:model="images.{{ $index }}.is_primary"> Primary
                        <button type="button" wire:click="removeImage({{ $index }})" class="text-red-500">Remove</button>
                    </div>
                @endforeach

                <button type="button" wire:click="addImage" class="text-blue-500">+ Add Image</button>
            </div>

        </div>

        {{-- Variants --}}
        <div class="bg-white dark:bg-zinc-900 shadow rounded-lg p-6 space-y-4">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">Variants</h2>
                <button type="button" wire:click="addVariant"
                    class="bg-blue-600 text-white px-3 py-1.5 rounded-lg hover:bg-blue-700">+ Add Variant</button>
            </div>

            @foreach ($varians as $index => $varian)
                <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end border p-3 rounded-lg bg-gray-50 dark:bg-zinc-800">
                    <div>
                        <label class="block mb-1 font-medium">Size</label>
                        <input type="text" wire:model="varians.{{ $index }}.size"
                            class="w-full border rounded-lg px-3 py-2 dark:bg-zinc-700 dark:border-zinc-600">
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Color</label>
                        <input type="text" wire:model="varians.{{ $index }}.color"
                            class="w-full border rounded-lg px-3 py-2 dark:bg-zinc-700 dark:border-zinc-600">
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Stock</label>
                        <input type="number" wire:model="varians.{{ $index }}.stock"
                            class="w-full border rounded-lg px-3 py-2 dark:bg-zinc-700 dark:border-zinc-600">
                    </div>
                    <div>
                        <button type="button" wire:click="removeVariant({{ $index }})"
                            class="bg-red-600 text-white px-3 py-2 rounded-lg hover:bg-red-700">Remove</button>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Submit --}}
        <div class="flex justify-end">
            <button type="submit"
                class="bg-green-600 text-white px-5 py-2.5 rounded-lg hover:bg-green-700">Save Product</button>
        </div>
    </form>
</div>
