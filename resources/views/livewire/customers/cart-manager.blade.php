<div>
    @if($cartItems->isEmpty())
        <div class="text-center">
            <p class="text-xl mb-4">Your cart is empty.</p>
            <a href="{{ route('home') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Continue Shopping
            </a>
        </div>
    @else
        <div class="bg-gray-800 rounded-lg shadow-md p-6">
            <div class="space-y-4">
                @foreach($cartItems as $item)
                    <div class="flex items-center justify-between border-b border-gray-700 pb-4">
                        <div class="flex items-center space-x-4">
                            <img src="{{ $item->product->path_gambar ?? '/images/placeholder.jpg' }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded">
                            <div>
                                <h2 class="text-lg font-semibold text-white">{{ $item->product->name }}</h2>
                                @if($item->variant)
                                    <p class="text-sm text-gray-400">Variant: {{ $item->variant->name }}</p>
                                @endif
                                <p class="text-sm text-gray-400">Price: Rp{{ number_format($item->product->price, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center space-x-2">
                                <button wire:click="decrementQuantity({{ $item->id }})" class="bg-gray-700 hover:bg-gray-600 text-white px-2 py-1 rounded">-</button>
                                <span class="text-white">{{ $item->quantity }}</span>
                                <button wire:click="incrementQuantity({{ $item->id }})" class="bg-gray-700 hover:bg-gray-600 text-white px-2 py-1 rounded">+</button>
                            </div>
                            <p class="text-lg font-semibold text-white">Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</p>
                            <button wire:click="removeItem({{ $item->id }})" class="text-red-500 hover:text-red-700">Remove</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 flex justify-between items-center">
                <p class="text-xl font-bold text-white">Total: Rp{{ number_format($cartItems->sum(function($item) { return $item->product->price * $item->quantity; }), 0, ',', '.') }}</p>
                <a href="{{ route('checkout') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    Proceed to Checkout
                </a>
            </div>
        </div>
    @endif
</div>
