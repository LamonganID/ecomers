<div class="space-y-6">
    <form wire:submit.prevent="save" class="space-y-6">

        {{-- Category Info --}}
        <x-admin.components.form-section title="Category Information" subtitle="Fields marked required must be filled">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 font-medium">Category Name</label>
                    <input type="text" wire:model="name" id="name"
                        class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-zinc-800 dark:border-zinc-700">
                    @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block mb-1 font-medium">Slug</label>
                    <input type="text" wire:model="slug" id="slug"
                        class="w-full border rounded-lg px-3 py-2 bg-gray-100 dark:bg-zinc-700 dark:text-gray-300">
                </div>
            </div>

            <div>
                <label class="block mb-1 font-medium">Category Image</label>
                <input type="file" wire:model="image" id="image"
                    class="w-full border rounded-lg px-3 py-2 dark:bg-zinc-800 dark:border-zinc-700">
                @error('image') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </x-admin.components.form-section>

        {{-- Submit --}}
        <div class="flex justify-end">
            <button type="submit"
                class="bg-green-600 text-white px-5 py-2.5 rounded-lg hover:bg-green-700">Create Category</button>
        </div>
    </form>

</div>
