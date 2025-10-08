<div class="space-y-6">
    <form wire:submit="update" class="space-y-6">

        {{-- FAQ Info --}}
        <x-admin.components.form-section title="FAQ Information" subtitle="Update the frequently asked question">
            <div>
                <label class="block mb-1 font-medium">Question</label>
                <input type="text" wire:model="question" placeholder="Enter the FAQ question"
                    class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 dark:bg-zinc-800 dark:border-zinc-700">
                @error('question') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Answer</label>
                <textarea wire:model="answer" rows="6" placeholder="Enter the FAQ answer"
                    class="w-full border rounded-lg px-3 py-2 dark:bg-zinc-800 dark:border-zinc-700"></textarea>
                @error('answer') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block mb-1 font-medium">Order</label>
                <input type="number" wire:model="order" placeholder="0"
                    class="w-full border rounded-lg px-3 py-2 dark:bg-zinc-800 dark:border-zinc-700">
                @error('order') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </x-admin.components.form-section>

        {{-- Submit --}}
        <div class="flex justify-end">
            <button type="submit"
                class="bg-green-600 text-white px-5 py-2.5 rounded-lg hover:bg-green-700">Update FAQ</button>
        </div>
    </form>

</div>
