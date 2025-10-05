<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Edit Product</h1>
        <x-button wire:click="update" class="bg-blue-600 hover:bg-blue-700 text-white">Update</x-button>
    </div>

    <form wire:submit.prevent="update" class="space-y-6">
        <div class="grid md:grid-cols-2 gap-6">
            <!-- Product Info -->
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium">Product Name</label>
                    <input type="text" wire:model.live="name" class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Slug</label>
                    <input type="text" wire:model="slug" class="w-full border rounded p-2" readonly>
                </div>

                <div>
                    <label class="block text-sm font-medium">Price</label>
                    <input type="number" wire:model="price" class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block text-sm font-medium">Category</label>
                    <select wire:model="category_id" class="w-full border rounded p-2">
                        <option value="">-- Select Category --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium">Stock</label>
                    <input type="number" wire:model="stock" class="w-full border rounded p-2">
                </div>
            </div>

            <!-- Images -->
            <div class="space-y-4">
                <label class="block text-sm font-medium">Existing Images</label>

                @if($existingImages)
                    <div class="grid grid-cols-3 gap-3">
                        @foreach($existingImages as $img)
                            <div class="relative border rounded overflow-hidden">
                                <img src="{{ asset('storage/'.$img['image_path']) }}" class="w-full h-32 object-cover">
                                
                                @if($img['is_primary'])
                                    <span class="absolute top-1 right-1 bg-green-600 text-white text-xs px-2 py-1 rounded">Primary</span>
                                @else
                                    <button wire:click.prevent="$dispatch('setPrimary', {{ $img['id'] }})"
                                        class="absolute top-1 right-1 bg-gray-700 text-white text-xs px-2 py-1 rounded hover:bg-blue-600">
                                        Set Primary
                                    </button>
                                @endif

                                <button wire:click.prevent="removeImage({{ $img['id'] }})"
                                    class="absolute bottom-1 right-1 bg-red-600 text-white text-xs px-2 py-1 rounded">
                                    Delete
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="mt-4">
                    <label class="block text-sm font-medium">Add New Images</label>
                    <input type="file" wire:model="images" multiple class="w-full border p-2 rounded">
                    @if($images)
                        <div class="grid grid-cols-3 gap-3 mt-2">
                            @foreach($images as $image)
                                <img src="{{ $image->temporaryUrl() }}" class="rounded shadow w-full h-32 object-cover">
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Variants -->
        <div class="border-t pt-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold">Variants</h2>
                <x-button wire:click.prevent="addVariant" class="bg-gray-200 hover:bg-gray-300 text-sm">Add Variant</x-button>
            </div>

            <div class="space-y-3 mt-3">
                @foreach($varians as $index => $variant)
                    <div class="grid md:grid-cols-4 gap-3">
                        <input type="text" wire:model="varians.{{ $index }}.size" placeholder="Size" class="border rounded p-2">
                        <input type="text" wire:model="varians.{{ $index }}.color" placeholder="Color" class="border rounded p-2">
                        <input type="number" wire:model="varians.{{ $index }}.stock" placeholder="Stock" class="border rounded p-2">
                        <x-button wire:click.prevent="removeVariant({{ $index }})" class="bg-red-600 hover:bg-red-700 text-white">Remove</x-button>
                    </div>
                @endforeach
            </div>
        </div>
    </form>
</div>
