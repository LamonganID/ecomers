<div>
    {{-- Variant Selection --}}
    @if($product->varians->count() > 0)
        <div class="mb-6 space-y-4">
            {{-- Size Filter --}}
            @if($product->varians->pluck('size')->filter()->unique()->count() > 0)
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Size</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->varians->pluck('size')->filter()->unique() as $size)
                            <input type="radio" id="size-{{ $size }}" name="size" value="{{ $size }}" wire:model.live="selectedSize" class="hidden peer" />
                            <label for="size-{{ $size }}" class="px-4 py-2 bg-gray-700 text-white rounded-lg cursor-pointer hover:bg-gray-600 peer-checked:bg-[#D4AF37] peer-checked:text-black transition-colors duration-200">
                                {{ $size }}
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Color Filter --}}
            @if($product->varians->pluck('color')->filter()->unique()->count() > 0)
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Color</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($product->varians->pluck('color')->filter()->unique() as $color)
                            <input type="radio" id="color-{{ $color }}" name="color" value="{{ $color }}" wire:model.live="selectedColor" class="hidden peer" />
                            <label for="color-{{ $color }}" class="px-4 py-2 bg-gray-700 text-white rounded-lg cursor-pointer hover:bg-gray-600 peer-checked:bg-[#D4AF37] peer-checked:text-black transition-colors duration-200">
                                {{ $color }}
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Selected Variant Info --}}
            @if($selectedSize || $selectedColor)
                @php
                    $selectedVariant = $product->varians->first(function($v) {
                        return (!$this->selectedSize || $v->size == $this->selectedSize) &&
                               (!$this->selectedColor || $v->color == $this->selectedColor);
                    });
                @endphp
                @if($selectedVariant)
                    <div class="bg-gray-800 p-3 rounded-lg">
                        <p class="text-sm text-gray-300">
                            Selected:
                            @if($selectedVariant->size) Size {{ $selectedVariant->size }} @endif
                            @if($selectedVariant->color) Color {{ $selectedVariant->color }} @endif
                            - Stock: {{ $selectedVariant->stock }}
                            @if($selectedVariant->price > 0)
                                - Price: Rp{{ number_format($selectedVariant->price, 0, ',', '.') }}
                            @endif
                        </p>
                    </div>
                @endif
            @endif
        </div>
    @endif

    <div class="flex gap-4">
        <button type="button" wire:click="addToCart" class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart" viewBox="0 0 16 16">
                <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
            </svg>
            Add to Cart
        </button>
        <button type="button" wire:click="buyNow" class="bg-[#D4AF37] hover:bg-[#f5d46b] text-black px-6 py-3 rounded-lg font-medium transition-colors duration-200 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-lightning" viewBox="0 0 16 16">
                <path d="M11.251.068a.5.5 0 0 1 .227.58L9.677 6.5H13a.5.5 0 0 1 .364.843l-8 8.5a.5.5 0 0 1-.842-.49L6.323 9.5H3a.5.5 0 0 1-.364-.843l8-8.5a.5.5 0 0 1 .615-.09zM4.157 8.5H7a.5.5 0 0 1 .478.647L6.11 13.59l5.732-6.09H8a.5.5 0 0 1-.478-.647L9.89 2.41z"/>
            </svg>
            Buy Now
        </button>
    </div>
</div>
