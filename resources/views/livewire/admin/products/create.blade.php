<div class="space-y-6">
    <form wire:submit="save" class="space-y-6">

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

                {{-- <div>
                    <label class="block mb-1 font-medium">Stock</label>
                    <input type="number" wire:model="stock"
                        class="w-full border rounded-lg px-3 py-2 dark:bg-zinc-800 dark:border-zinc-700">
                    @error('stock') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div> --}}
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

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="image-upload-grid">
                @foreach ($images as $index => $image)
                    <div class="image-card border-2 border-dashed border-gray-300 dark:border-zinc-600 rounded-lg p-4 text-center relative hover:border-blue-400 transition-colors">
                        <div class="drop-zone" data-index="{{ $index }}">
                            <input type="file" wire:model="images.{{ $index }}.file" class="hidden" id="file-input-{{ $index }}" accept="image/*">
                            <div class="preview-area mb-2">
                                <img id="preview-{{ $index }}" class="max-w-full h-32 object-cover rounded mx-auto hidden">
                                <div class="upload-icon text-gray-400">
                                    <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    <p class="text-sm">Drop image here or click to select</p>
                                </div>
                            </div>
                            <button type="button" onclick="document.getElementById('file-input-{{ $index }}').click()" class="text-blue-500 text-sm hover:text-blue-700">Select Image</button>
                        </div>
                        <div class="mt-2 space-y-2">
                            <input type="text" wire:model="images.{{ $index }}.alt" placeholder="Alt text" class="w-full border rounded px-2 py-1 text-sm dark:bg-zinc-700 dark:border-zinc-600">
                            <label class="flex items-center justify-center text-sm">
                                <input type="checkbox" wire:model="images.{{ $index }}.is_primary" class="mr-2"> Primary
                            </label>
                            <button type="button" wire:click="removeImage({{ $index }})" class="text-red-500 text-sm absolute top-2 right-2 hover:text-red-700">×</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <flux:button variant="primary" color="blue" wire:click="addImage">+ Add Image</flux:button>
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

    {{-- Product Preview --}}
    {{-- <div class="bg-white dark:bg-zinc-900 shadow rounded-lg p-6">
        <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Product Preview</h2>

        <article class="bg-gray-900 rounded-2xl shadow-lg overflow-hidden border border-gray-700 max-w-sm mx-auto">
            <div class="relative overflow-hidden">
                <img id="product-preview-image" src="/images/placeholder.jpg" alt="Product Preview" class="w-full h-64 object-cover">
            </div>

            <div class="p-5">
                <div class="mb-2">
                    <span class="text-xs text-gray-400 uppercase tracking-wide font-semibold">
                        @if($category_id)
                            {{ \App\Models\Category::find($category_id)->name ?? 'General' }}
                        @else
                            General
                        @endif
                    </span>
                </div>

                <h3 class="text-lg font-bold text-white mb-2 line-clamp-2">
                    {{ $name ?: 'Product Name' }}
                </h3>

                <div class="flex items-center justify-between">
                    <div class="flex flex-col">
                        <span class="text-2xl font-bold text-white">
                            Rp {{ number_format($price, 0, ',', '.') }}
                        </span>
                        @if($stock > 0)
                            <span class="text-xs text-green-400 font-medium">
                                {{ $stock }} in stock
                            </span>
                        @else
                            <span class="text-xs text-red-400 font-medium">
                                Out of stock
                            </span>
                        @endif
                    </div>

                    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors duration-300">
                        View Details
                    </button>
                </div>
            </div>
        </article>
    </div> --}}

    <script>
    document.addEventListener('livewire:loaded', () => {
        document.querySelectorAll('.drop-zone').forEach(zone => {
            const index = zone.dataset.index;
            const fileInput = document.getElementById(`file-input-${index}`);
            const preview = document.getElementById(`preview-${index}`);
            const uploadIcon = zone.querySelector('.upload-icon');

            zone.addEventListener('dragover', (e) => {
                e.preventDefault();
                zone.closest('.image-card').classList.add('border-blue-500');
            });

            zone.addEventListener('dragleave', () => {
                zone.closest('.image-card').classList.remove('border-blue-500');
            });

            zone.addEventListener('drop', (e) => {
                e.preventDefault();
                zone.closest('.image-card').classList.remove('border-blue-500');
                const files = e.dataTransfer.files;
                if (files.length) {
                    fileInput.files = files;
                    fileInput.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });

            fileInput.addEventListener('change', () => {
                const file = fileInput.files[0];
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        preview.src = e.target.result;
                        preview.classList.remove('hidden');
                        uploadIcon.classList.add('hidden');

                        // Update product preview if primary
                        const primaryCheckbox = zone.querySelector('input[type="checkbox"]');
                        if (primaryCheckbox && primaryCheckbox.checked) {
                            document.getElementById('product-preview-image').src = e.target.result;
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Handle primary checkbox change
            const primaryCheckbox = zone.querySelector('input[type="checkbox"]');
            if (primaryCheckbox) {
                primaryCheckbox.addEventListener('change', () => {
                    if (primaryCheckbox.checked && preview.src && !preview.classList.contains('hidden')) {
                        document.getElementById('product-preview-image').src = preview.src;
                    } else if (!primaryCheckbox.checked) {
                        // Find another primary image or set placeholder
                        let hasPrimary = false;
                        document.querySelectorAll('.drop-zone input[type="checkbox"]').forEach(cb => {
                            if (cb.checked) {
                                const idx = cb.closest('.drop-zone').dataset.index;
                                const prv = document.getElementById(`preview-${idx}`);
                                if (prv && !prv.classList.contains('hidden')) {
                                    document.getElementById('product-preview-image').src = prv.src;
                                    hasPrimary = true;
                                }
                            }
                        });
                        if (!hasPrimary) {
                            document.getElementById('product-preview-image').src = '/images/placeholder.jpg';
                        }
                    }
                });
            }
        });
    });
    </script>
</div>
