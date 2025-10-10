<div class="space-y-6">
    <form wire:submit="save" class="space-y-6">

        {{-- Message --}}
        @if (session()->has('message'))
            <div class="bg-green-100 text-green-700 p-3 rounded-lg">
                {{ session('message') }}
            </div>
        @endif

        {{-- Product Info --}}
        <x-admin.components.form-section title="Product Information" subtitle="Fields marked required must be filled">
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
            </div>

            <div>
                <label class="block mb-1 font-medium">DescriPption</label>
                <textarea wire:model="description" rows="4"
                    class="w-full border rounded-lg px-3 py-2 dark:bg-zinc-800 dark:border-zinc-700"></textarea>
                @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </x-admin.components.form-section>

        {{-- Upload Images --}}
        <x-admin.components.form-section title="Product Images" subtitle="Up to 3 images recommended">

            @error('images.*.file') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="image-upload-grid">
            @foreach ($images as $index => $image)
                <div class="image-card border-2 border-dashed border-gray-300 dark:border-zinc-600 rounded-lg p-4 text-center relative hover:border-blue-400 transition-colors">
                    <div 
                        class="drop-zone cursor-pointer" 
                        data-index="{{ $index }}" 
                        onclick="document.getElementById('file-input-{{ $index }}').click()"
                    >
                        {{-- Input File --}}
                        <input 
                            type="file" 
                            wire:model="images.{{ $index }}.file" 
                            id="file-input-{{ $index }}" 
                            accept="image/*" 
                            class="hidden"
                            onchange="previewImage(event, {{ $index }})"
                        >

                        {{-- Preview Area --}}
                        <div class="preview-area mb-2">
                            <img 
                                id="preview-{{ $index }}" 
                                class="max-w-full h-32 object-cover rounded mx-auto {{ isset($image['file']) ? '' : 'hidden' }}"
                                @if(isset($image['file']) && method_exists($image['file'], 'temporaryUrl'))
                                    src="{{ $image['file']->temporaryUrl() }}"
                                @endif
                            >
                            <div id="icon-{{ $index }}" class="upload-icon text-gray-400 {{ isset($image['file']) ? 'hidden' : '' }}">
                                <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                    </path>
                                </svg>
                                <p class="text-sm">Drop image here or click to select</p>
                            </div>
                        </div>
                    </div>

                    {{-- Input Info --}}
                    <div class="mt-2 space-y-2">
                        <input 
                            type="text" 
                            wire:model="images.{{ $index }}.alt" 
                            placeholder="Alt text" 
                            class="w-full border rounded px-2 py-1 text-sm dark:bg-zinc-700 dark:border-zinc-600"
                        >
                        <label class="flex items-center justify-center text-sm">
                            <input type="checkbox" wire:model="images.{{ $index }}.is_primary" class="mr-2"> Primary
                        </label>
                        <button 
                            type="button" 
                            wire:click="removeImage({{ $index }})" 
                            class="text-red-500 text-sm absolute top-2 right-2 hover:text-red-700"
                        >
                            ×
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

            <div class="flex justify-end">
                <flux:button variant="primary" color="blue" wire:click="addImage">+ Add Image</flux:button>
            </div>
        </x-admin.components.form-section>

        {{-- Variants --}}
        <x-admin.components.form-section title="Variants">
            <div class="flex justify-end mb-4">
                <button type="button" wire:click="addVariant"
                    class="bg-blue-600 text-white px-3 py-1.5 rounded-lg hover:bg-blue-700">+ Add Variant</button>
            </div>

            @foreach ($varians as $index => $varian)
                <div class="grid grid-cols-1 md:grid-cols-5 gap-3 items-end border p-3 rounded-lg bg-gray-50 dark:bg-zinc-800">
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
                        <label class="block mb-1 font-medium">Price (Rp)</label>
                        <input type="number" wire:model="varians.{{ $index }}.price"
                            class="w-full border rounded-lg px-3 py-2 dark:bg-zinc-700 dark:border-zinc-600">
                        @error("varians.{$index}.price") <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <button type="button" wire:click="removeVariant({{ $index }})"
                            class="bg-red-600 text-white px-3 py-2 rounded-lg hover:bg-red-700">Remove</button>
                    </div>
                </div>
            @endforeach
        </x-admin.components.form-section>

        {{-- Submit --}}
        <div class="flex justify-end">
            <button type="submit"
                class="bg-green-600 text-white px-5 py-2.5 rounded-lg hover:bg-green-700">Save Product</button>
        </div>
    </form>

</div>
{{-- Script Preview Image --}}
<script>
function previewImage(event, index) {
    const input = event.target;
    const file = input.files[0];
    const preview = document.getElementById(`preview-${index}`);
    const icon = document.getElementById(`icon-${index}`);

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            icon.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    } else {
        preview.classList.add('hidden');
        icon.classList.remove('hidden');
    }
}
</script>