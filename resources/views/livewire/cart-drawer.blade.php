
<el-dialog>
    <dialog id="drawer" wire:ignore.self aria-labelledby="drawer-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-hidden bg-transparent not-open:hidden backdrop:bg-transparent">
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
                    <ul role="list" class="-my-6 divide-y divide-gray-200">
                    @foreach($cartItems as $item)
                        <li class="flex py-6">
                            <div class="size-24 shrink-0 overflow-hidden rounded-md border border-gray-200">
                            <img src="{{ $item->product->path_gambar ?? asset('images/default-product.jpg') }}" class="size-full object-cover" />
                            </div>

                            <div class="ml-4 flex flex-1 flex-col">
                            <div>
                                <div class="flex justify-between text-base font-medium text-white">
                                <h3>
                                    <a href="{{ route('products.show', $item->product) }}">{{ $item->product->name }}</a>
                                </h3>
                                <p class="ml-4">Rp{{ number_format($item->product->price, 0, ',', '.') }}</p>
                                </div>
                                <p class="mt-1 text-sm text-gray-300">
                                    @if($item->variant)
                                        {{ $item->variant->size }} / {{ $item->variant->color }}
                                    @else
                                        Default
                                    @endif
                                </p>
                            </div>
                            <div class="flex flex-1 items-end justify-between text-sm">
                                <div class="flex items-center space-x-2">
                                    <button wire:click="decrementQuantity({{ $item->id }})" type="button" class="px-2 py-1 bg-gray-600 text-white rounded hover:bg-gray-500" wire:loading.attr="disabled" wire:target="decrementQuantity">
                                        <span wire:loading.remove wire:target="decrementQuantity">-</span>
                                        <svg wire:loading wire:target="decrementQuantity" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </button>
                                    <input type="number" value="{{ $item->quantity }}" class="w-12 text-center bg-gray-800 text-white border border-gray-600 rounded" readonly />
                                    <button wire:click="incrementQuantity({{ $item->id }})" type="button" class="px-2 py-1 bg-gray-600 text-white rounded hover:bg-gray-500" wire:loading.attr="disabled" wire:target="incrementQuantity">
                                        <span wire:loading.remove wire:target="incrementQuantity">+</span>
                                        <svg wire:loading wire:target="incrementQuantity" class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                    </button>
                                </div>

                                <div class="flex">
                                <button wire:click="removeItem({{ $item->id }})" type="button" class="font-medium text-red-600 hover:text-red-500">Remove</button>
                                </div>
                            </div>
                            </div>
                        </li>
                    @endforeach
                    </ul>
                </div>
                </div>
            </div>

            <div class="border-t border-gray-200 px-4 py-6 sm:px-6">
                <div class="flex justify-between text-base font-medium text-gray-300">
                <p>Subtotal</p>
                <p>Rp{{ number_format($subtotal, 0, ',', '.') }}</p>
                </div>
                <p class="mt-0.5 text-sm text-gray-500">Shipping and taxes calculated at checkout.</p>
                <div class="mt-6">
                <a href="{{ route('checkout') }}" class="flex items-center justify-center rounded-md border border-transparent bg-indigo-600 px-6 py-3 text-base font-medium text-white shadow-xs hover:bg-indigo-700">Checkout</a>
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