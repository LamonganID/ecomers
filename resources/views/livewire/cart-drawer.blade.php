{{-- <div class="p-6 bg-black text-gray-200">
    <h2 class="text-xl font-bold text-[#D4AF37] mb-4">Your Cart</h2>

    @if($cartItems->count() > 0)
        <div class="space-y-4">
            @foreach($cartItems as $item)
                <div class="flex items-center space-x-4 border-b border-gray-700 pb-4">
                    <img src="{{ $item->product->images->first()->image_path ?? 'default-image.jpg' }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded">
                    <div class="flex-1">
                        <h3 class="text-sm font-medium text-[#F6F3F0]">{{ $item->product->name }}</h3>
                        <p class="text-[#D4AF37]">${{ number_format($item-a>product->price, 2) }}</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <button wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity - 1 }})" class="text-gray-400 hover:text-[#D4AF37]">-</button>
                        <input type="number" wire:model.live="cartItems.{{ $loop->index }}.quantity" wire:change="updateQuantity({{ $item->id }}, $event.target.value)" value="{{ $item->quantity }}" class="w-12 text-center bg-gray-800 text-white rounded" min="1">
                        <button wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})" class="text-gray-400 hover:text-[#D4AF37]">+</button>
                    </div>
                    <button wire:click="removeItem({{ $item->id }})" class="text-red-500 hover:text-red-700">Remove</button>
                </div>
            @endforeach
        </div>

        <div class="mt-6 border-t border-gray-700 pt-4">
            <div class="flex justify-between text-lg font-bold">
                <span>Subtotal:</span>
                <span class="text-[#D4AF37]">${{ number_format($subtotal, 2) }}</span>
            </div>
        </div>

        <div class="mt-6 space-y-2">
            <a href="{{ route('checkout') }}" class="w-full bg-[#D4AF37] text-black py-2 px-4 rounded-full font-semibold hover:bg-[#b8952c] transition block text-center">Checkout</a>
            <button wire:click="clearCart" class="w-full bg-red-600 text-white py-2 px-4 rounded-full font-semibold hover:bg-red-700 transition">Clear Cart</button>
        </div> 
</div>--}}

<el-dialog>
    <dialog id="drawer" aria-labelledby="drawer-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-hidden bg-transparent not-open:hidden backdrop:bg-transparent">
        <el-dialog-backdrop class="absolute inset-0 bg-gray-500/75 transition-opacity duration-500 ease-in-out data-closed:opacity-0"></el-dialog-backdrop>

        <div tabindex="0" class="absolute inset-0 pl-10 focus:outline-none sm:pl-16">
        <el-dialog-panel class="ml-auto block size-full max-w-md transform transition duration-500 ease-in-out data-closed:translate-x-full sm:duration-700">
            <div class="flex h-full flex-col overflow-y-auto bg-black shadow-xl">
            <div class="flex-1 overflow-y-auto px-4 py-6 sm:px-6">
                <div class="flex items-start justify-between">
                <h2 id="drawer-title" class="text-lg font-medium text-white">Shopping cart</h2>
                <div class="ml-3 flex h-7 items-center">
                    <button type="button" command="close" commandfor="drawer" class="relative -m-2 p-2 text-gray-400 hover:text-gray-500">
                    <span class="absolute -inset-0.5"></span>
                    <span class="sr-only">Close panel</span>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6">
                        <path d="M6 18 18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    </button>
                </div>
                </div>

                <div class="mt-8">
                <div class="flow-root">
                    @foreach($cartItems as $item)
                        <ul role="list" class="-my-6 divide-y divide-gray-200">
                        <li class="flex py-6">
                            <div class="size-24 shrink-0 overflow-hidden rounded-md border border-gray-200">
                            <img src="{{ $item->product->images->first()->image_path ?? 'default-image.jpg' }}" class="size-full object-cover" />
                            </div>

                            <div class="ml-4 flex flex-1 flex-col">
                            <div>
                                <div class="flex justify-between text-base font-medium text-white">
                                <h3>
                                    <a href="#">{{ $item->product->name }}</a>
                                </h3>
                                <p class="ml-4">Rp{{ number_format($item->product->price, 2) }}</p>
                                </div>
                                <p class="mt-1 text-sm text-gray-300">Salmon</p>
                            </div>
                            <div class="flex flex-1 items-end justify-between text-sm">
                                <p class="text-gray-300">Qty 1</p>

                                <div class="flex">
                                <button wire:click="removeItem" type="button" class="font-medium text-red-600 hover:text-red-500">Remove</button>
                                </div>
                            </div>
                            </div>
                        </li>
                        </ul>
                    @endforeach
                </div>
                </div>
            </div>

            <div class="border-t border-gray-200 px-4 py-6 sm:px-6">
                <div class="flex justify-between text-base font-medium text-gray-300">
                <p>Subtotal</p>
                <p>Rp{{ number_format($subtotal, 2) }}</p>
                </div>
                <p class="mt-0.5 text-sm text-gray-500">Shipping and taxes calculated at checkout.</p>
                <div class="mt-6">
                <a href="#" class="flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-xs hover:bg-indigo-700">Checkout</a>
                </div>
                <div class="mt-6 flex justify-center text-center text-sm text-gray-500">
                <p>
                    or
                    <button type="button" command="close" commandfor="drawer" class="font-medium text-indigo-600 hover:text-indigo-500">
                    Continue Shopping
                    <span aria-hidden="true"> &rarr;</span>
                    </button>
                </p>
                </div>
            </div>
            </div>
        </el-dialog-panel>
        </div>
    </dialog>
</el-dialog>