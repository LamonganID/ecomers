<div class="space-y-6 md:space-y-8 min-h-screen p-4 md:p-6">
    @if($cartItems->isEmpty())
        <flux:card class="text-center bg-black backdrop-blur-sm border-0 shadow-2xl">
            <div class="p-8">
                <flux:heading size="lg" class="text-gray-800 dark:text-white mb-2">Your Cart Awaits</flux:heading>
                <flux:subheading class="text-gray-600 dark:text-gray-300 mb-6">Discover our exquisite collection</flux:subheading>
                <flux:button href="{{ route('home') }}" variant="primary" color="gold" icon="shopping-bag" class="px-8 py-3 text-lg">
                    Continue Shopping
                </flux:button>
            </div>
        </flux:card>
    @else
        <flux:card class="bg-white/90 dark:bg-gray-900/90 backdrop-blur-sm border-0 shadow-2xl">
            <div class="flex flex-col lg:flex-row gap-6 md:gap-8 p-4 md:p-6">
                {{-- LEFT: Cart Items --}}
                <div class="flex-1 space-y-6">
                    <flux:heading size="lg" class="text-gray-800 dark:text-white border-b border-amber-200 pb-2">
                        Your Selection
                    </flux:heading>

                    @foreach($cartItems as $item)
                        <flux:card
                            variant="outline"
                            class="p-4 md:p-6 bg-white dark:bg-gray-800 border border-[#D4AF37]/50 shadow-lg hover:shadow-[#D4AF37]/30 transition-shadow duration-300"
                        >
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                {{-- Product Info --}}
                                <div class="flex items-center gap-4">
                                    <div class="relative">
                                        <img 
                                            src="{{ $item->product->path_gambar ?? '/images/placeholder.jpg' }}" 
                                            alt="{{ $item->product->name }}" 
                                            class="w-20 h-20 object-cover rounded-lg shadow-md"
                                        >
                                        <div class="absolute -top-1 -right-1 w-4 h-4 bg-[#D4AF37] rounded-full border-2 border-white"></div>
                                    </div>
                                    <div>
                                        <h3 class="font-semibold text-lg text-gray-800 dark:text-white">
                                            {{ $item->product->name }}
                                        </h3>
                                        @if($item->variant)
                                            <p class="text-sm text-[#D4AF37] font-medium">
                                                Variant: {{ $item->variant->name }}
                                            </p>
                                        @endif
                                        <p class="text-sm text-gray-600 dark:text-gray-300">
                                            Price:
                                            <span class="font-semibold text-[#D4AF37]">
                                                Rp{{ number_format($item->product->price, 0, ',', '.') }}
                                            </span>
                                        </p>
                                    </div>
                                </div>

                                {{-- Controls --}}
                                <div class="flex flex-col sm:flex-row items-center gap-4 sm:gap-6">
                                    <div class="flex items-center bg-gray-50 dark:bg-gray-800 rounded-full px-3 py-2">
                                        <flux:button
                                            wire:click="decrementQuantity({{ $item->id }})"
                                            variant="ghost"
                                            size="sm"
                                            icon="minus"
                                            class="hover:bg-[#D4AF37]/20 dark:hover:bg-[#D4AF37]/30"
                                        />
                                        <span class="font-bold text-lg w-8 text-center text-white">{{ $item->quantity }}</span>
                                        <flux:button
                                            wire:click="incrementQuantity({{ $item->id }})"
                                            variant="ghost"
                                            size="sm"
                                            icon="plus"
                                            class="hover:bg-[#D4AF37]/20 dark:hover:bg-[#D4AF37]/30"
                                        />
                                    </div>

                                    <div class="text-center sm:text-right">
                                        <p class="font-bold text-lg md:text-xl text-[#D4AF37]">
                                            Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                        </p>
                                        <flux:button
                                            wire:click="removeItem({{ $item->id }})"
                                            variant="ghost"
                                            size="sm"
                                            icon="trash"
                                            class="text-red-500 hover:text-red-700 hover:bg-red-50 dark:hover:bg-red-900/20"
                                        >
                                            Remove
                                        </flux:button>
                                    </div>
                                </div>
                            </div>
                        </flux:card>
                    @endforeach
                </div>

                {{-- RIGHT: Order Summary --}}
                <div class="lg:w-1/3">
                    <flux:card
                        variant="outline"
                        class="p-4 md:p-6 bg-white dark:bg-gray-800 border border-[#D4AF37]/50 shadow-xl sticky top-6"
                    >
                        <flux:heading size="lg" class="text-gray-800 dark:text-white mb-6 text-center">
                            Order Summary
                        </flux:heading>

                        <div class="space-y-3 md:space-y-4">
                            <div class="flex justify-between items-center py-2 border-b border-[#D4AF37]/50">
                                <span class="text-sm md:text-base text-gray-600 dark:text-gray-300">Subtotal</span>
                                <span class="font-semibold text-sm md:text-base">
                                    Rp{{ number_format($cartItems->sum(fn($item) => $item->product->price * $item->quantity), 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="flex justify-between items-center py-2 border-b border-[#D4AF37]/50">
                                <span class="text-sm md:text-base text-gray-600 dark:text-gray-300">Shipping</span>
                                <span class="font-semibold text-green-600 text-sm md:text-base">Free</span>
                            </div>

                            <div class="flex justify-between items-center py-3 md:py-4 border-t-2 border-[#D4AF37]/70">
                                <span class="text-base md:text-lg font-bold text-gray-800 dark:text-white">Total</span>
                                <span class="text-xl md:text-2xl font-bold text-[#D4AF37]">
                                    Rp{{ number_format($cartItems->sum(fn($item) => $item->product->price * $item->quantity), 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <flux:button
                            href="{{ route('checkout') }}"
                            variant="primary"
                            color="gold"
                            class="w-full py-3 md:py-4 mt-4 md:mt-6 text-base md:text-lg font-semibold shadow-lg hover:shadow-xl transition-all duration-300"
                            icon="credit-card"
                        >
                            Complete Purchase
                        </flux:button>
                        <p class="text-xs text-center text-gray-500 dark:text-gray-400 mt-2 md:mt-3">
                            Secure checkout • Free returns
                        </p>
                    </flux:card>
                </div>
            </div>
        </flux:card>
    @endif
</div>
