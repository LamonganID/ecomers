<div class="space-y-6 md:space-y-8 min-h-screen p-4 md:p-6">
    @if($cartItems->isEmpty())
        <flux:card class="text-center bg-black backdrop-blur-sm border-0 shadow-2xl">
            <div class="p-8">
                <flux:heading size="lg" class="text-gray-800 dark:text-white mb-2">Your Cart is Empty</flux:heading>
                <flux:subheading class="text-gray-600 dark:text-gray-300 mb-6">Add some items to your cart first</flux:subheading>
                <flux:button href="{{ route('shop') }}" variant="primary" color="gold" icon="shopping-bag" class="px-8 py-3 text-lg">
                    Continue Shopping
                </flux:button>
            </div>
        </flux:card>
    @else
        <flux:card class="bg-white/90 dark:bg-gray-900/90 backdrop-blur-sm border-0 shadow-2xl">
            <div class="flex flex-col lg:flex-row gap-6 md:gap-8 p-4 md:p-6">
                {{-- LEFT: Order Details --}}
                <div class="flex-1 space-y-6">
                    <flux:heading size="lg" class="text-gray-800 dark:text-white border-b border-amber-200 pb-2">
                        Order Details
                    </flux:heading>

                    @foreach($cartItems as $item)
                        <flux:card
                            variant="outline"
                            class="p-4 md:p-6 bg-white dark:bg-gray-800 border border-[#D4AF37]/50 shadow-lg"
                        >
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                {{-- Product Info --}}
                                <div class="flex items-center gap-4">
                                    <div class="relative">
                                        <img 
                                            src="{{ $item->product->path_gambar ?? '/images/placeholder.jpg' }}" 
                                            alt="{{ $item->product->name }}" 
                                            class="w-24 h-24 object-cover rounded-lg border border-gray-200 dark:border-gray-700"
                                        >
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-gray-800 dark:text-white">{{ $item->product->name }}</h3>
                                        @if($item->variant)
                                            <p class="text-sm text-gray-600 dark:text-gray-300">Size: {{ $item->variant->size }}</p>
                                        @endif
                                        <p class="text-sm text-gray-600 dark:text-gray-300">Quantity: {{ $item->quantity }}</p>
                                        <p class="text-[#D4AF37] font-semibold mt-1">
                                            Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </flux:card>
                    @endforeach
                </div>

                {{-- RIGHT: Shipping & Payment --}}
                <div class="lg:w-1/3">
                    <flux:card
                        variant="outline"
                        class="p-4 md:p-6 bg-white dark:bg-gray-800 border border-[#D4AF37]/50 shadow-xl sticky top-6"
                    >
                        <flux:heading size="lg" class="text-gray-800 dark:text-white mb-6 border-b border-amber-200 pb-2">
                            Shipping Address
                        </flux:heading>

                        @if($addresses->isEmpty())
                            <div class="text-center py-4">
                                <p class="text-gray-600 dark:text-gray-300 mb-4">No shipping address found</p>
                                <flux:button href="{{ route('address.create') }}" variant="primary" color="gold" class="w-full">
                                    Add Address
                                </flux:button>
                            </div>
                        @else
                            <div class="space-y-4">
                                @foreach($addresses as $address)
                                    <label class="flex items-start gap-3 p-3 border rounded-lg cursor-pointer {{ $selectedAddressId == $address->id ? 'border-[#D4AF37]' : 'border-gray-200 dark:border-gray-700' }}">
                                        <input 
                                            type="radio" 
                                            wire:model="selectedAddressId" 
                                            value="{{ $address->id }}" 
                                            class="mt-1"
                                        >
                                        <div>
                                            <p class="font-medium text-gray-800 dark:text-white">{{ $address->name }}</p>
                                            <p class="text-sm text-gray-600 dark:text-gray-300">{{ $address->address }}</p>
                                            <p class="text-sm text-gray-600 dark:text-gray-300">{{ $address->phone }}</p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                                <flux:button 
                                    wire:click="processCheckout" 
                                    variant="primary" 
                                    color="gold" 
                                    class="w-full justify-center py-3"
                                >
                                    Place Order
                                </flux:button>
                            </div>
                        @endif
                    </flux:card>
                </div>
            </div>
        </flux:card>
    @endif
</div>