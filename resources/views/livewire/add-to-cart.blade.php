<div class="mt-6 space-y-4">
    {{-- Variants --}}
    @if($product->varians->count() > 0)
        <div>
            <h4 class="text-lg font-semibold text-white mb-3">Select Variant</h4>
            <div class="grid grid-cols-2 gap-3">
                @foreach($product->varians as $variant)
                    <div wire:click="$set('selectedVariant', {{ $variant->id }})"
                         class="p-3 rounded-lg border transition-all cursor-pointer {{ $selectedVariant == $variant->id ? 'border-[#D4AF37] bg-[#1A1A1A]' : 'border-gray-700 hover:border-[#D4AF37]/40' }}">
                        <div class="flex justify-between">
                            <span>{{ $variant->name }}</span>
                            <span class="text-[#D4AF37]">${{ number_format($variant->price ?? $product->price, 0, ',', '.') }}</span>
                        </div>
                        <span class="text-xs {{ $variant->stock > 0 ? 'text-green-400' : 'text-red-400' }}">
                            {{ $variant->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Add to Cart --}}
    @if($product->total_stock > 0)
        <button wire:click="addToCart"
                class="w-full bg-[#D4AF37] hover:bg-[#f5d46b] text-black font-semibold py-3 rounded-lg transition flex items-center justify-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13l-2 5h12"></path>
            </svg>
            Add to Cart
        </button>
    @else
        <button disabled class="w-full bg-gray-700 text-gray-400 font-semibold py-3 rounded-lg cursor-not-allowed">
            Out of Stock
        </button>
    @endif

    {{-- Message --}}
    @if (session()->has('message'))
        <div class="mt-3 p-3 bg-green-700/40 border border-green-600 rounded text-green-300">
            {{ session('message') }}
        </div>
    @endif
</div>
