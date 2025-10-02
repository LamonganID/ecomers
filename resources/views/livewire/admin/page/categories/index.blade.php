<div class="p-4">
    <button wire:click="addCategory" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4">Add Category</button>
    <table class="min-w-full border border-gray-300">
        <thead>
            <tr class="bg-gray-200">
                <th class="border border-gray-300 px-4 py-2 text-left">#</th>
                <th class="border border-gray-300 px-4 py-2 text-left">Name</th>
                <th class="border border-gray-300 px-4 py-2 text-left">Slug</th>
                <th class="border border-gray-300 px-4 py-2 text-left">Image</th>
                <th class="border border-gray-300 px-4 py-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach ($categories as $category)
            <tr class="border border-gray-300 hover:bg-gray-100">
                <td class="border border-gray-300 px-4 py-2">{{ $loop->iteration }}</td>
                <td class="border border-gray-300 px-4 py-2">{{ $category->name }}</td>
                <td class="border border-gray-300 px-4 py-2">{{ $category->slug }}</td>
                <td class="border border-gray-300 px-4 py-2">
                    @if ($category->path_gambar)
                        <img src="{{ asset('storage/' . $category->path_gambar) }}" alt="{{ $category->name }}" width="50" class="rounded">
                    @else
                        No Image
                    @endif
                </td>
                <td class="border border-gray-300 px-4 py-2">
                    <button wire:click="deleteCategory({{ $category->id }})" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded">Delete</button>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
