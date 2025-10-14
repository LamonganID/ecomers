<div>
    @if($product->varians->count() > 0)
        <div class="mb-4">
            <h4 class="text-lg font-semibold text-white mb-3">Select Variant</h4>
            <div class="grid grid-cols-2 gap-3">
                @foreach($product->varians as $variant)
                    <div wire:click="$set('selectedVariant', {{ $variant->id }})"
                         class="bg-gray-800 rounded-lg p-3 border cursor-pointer transition-all duration-200 hover:bg-gray-700 {{ $selectedVariant == $variant->id ? 'border-blue-500 bg-blue-900' : 'border-gray-700' }}">
                        <div class="flex justify-between items-center">
                            <span class="text-white font-medium">{{ $variant->name }}</span>
                            <span class="text-gray-300">${{ number_format($variant->price ?? $product->price, 0, ',', '.') }}</span>
                        </div>
                        @if($variant->stock > 0)
                            <span class="text-xs text-green-400">In Stock</span>
                        @else
                            <span class="text-xs text-red-400">Out of Stock</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if($product->total_stock > 0)
        <button wire:click="addToCart" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-300 flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6"></path>
            </svg>
            Add to Cart
        </button>
    @else
        <button class="flex-1 bg-gray-600 text-white font-medium py-3 px-6 rounded-lg cursor-not-allowed" disabled>
            Out of Stock
        </button>
    @endif

    @if (session()->has('message'))
        <div class="mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('message') }}
        </div>
    @endif
</div>
