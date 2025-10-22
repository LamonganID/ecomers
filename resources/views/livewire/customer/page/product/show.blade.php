<div class="">
    {{-- Flash Message --}}
    @if (session()->has('message'))
        <div class="bg-[#D4AF37] text-black p-4 rounded-lg shadow-lg text-center font-medium mb-4 mx-4 animate-fadeOut">
            {{ session('message') }}
        </div>
    @endif

    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            {{-- Product Image Section --}}
            <div>
                <div class="bg-gray-900 rounded-2xl overflow-hidden shadow-2xl">
                    @if($selectedVariantId)
                        @php $selectedVariant = $product->varians->find($selectedVariantId); @endphp
                        <img src="{{ $selectedVariant->image ?? $product->path_gambar ?? '/images/placeholder.jpg' }}"
                            alt="{{ $selectedVariant->name ?? $product->name }}"
                            class="w-full h-[550px] object-cover hover:scale-105 transition-transform duration-300">
                    @else
                        <img src="{{ $product->path_gambar ?? '/images/placeholder.jpg' }}"
                            alt="{{ $product->name }}"
                            class="w-full h-[550px] object-cover hover:scale-105 transition-transform duration-300">
                    @endif
                </div>

                {{-- Thumbnail Gallery --}}
                @if($product->varians->count() > 0)
                    <div class="grid grid-cols-4 gap-3 mt-4">
                        @foreach($product->varians->take(4) as $variant)
                            <div class="bg-gray-800 rounded-xl overflow-hidden cursor-pointer border {{ $selectedVariantId == $variant->id ? 'border-[#D4AF37]' : 'border-gray-700' }} hover:border-[#D4AF37] transition-all duration-200"
                                wire:click="selectVariant({{ $variant->id }})">
                                <img src="{{ $variant->image ?? $product->path_gambar ?? '/images/placeholder.jpg' }}"
                                    alt="{{ $variant->name }}"
                                    class="w-full h-24 object-cover hover:scale-110 transition-transform duration-300">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Product Info Section --}}
            <div class="space-y-6">
                <div>
                    <p class="text-sm uppercase text-gray-400 tracking-wide">{{ $product->category->name ?? 'General' }}</p>
                    <h1 class="text-4xl font-bold text-white mt-2">{{ $product->name }}</h1>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-3xl font-bold text-[#D4AF37]">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                    @if($product->total_stock > 0)
                        <span class="bg-green-700/40 border border-green-600 px-3 py-1 rounded-full text-sm text-green-400">In Stock ({{ $product->total_stock }})</span>
                    @else
                        <span class="bg-red-700/40 border border-red-600 px-3 py-1 rounded-full text-sm text-red-400">Out of Stock</span>
                    @endif
                </div>

                {{-- Description --}}
                <div>
                    <h3 class="text-xl font-semibold text-white mb-2">Description</h3>
                    <p class="text-gray-300 leading-relaxed">{{ $product->description ?? 'No description available.' }}</p>
                </div>
                {{-- Product Meta --}}
                <div class="border-t border-gray-700 pt-6 grid grid-cols-2 gap-3 text-sm text-gray-400">
                    <p>Code: <span class="text-white">{{ $product->kodeproducts ?? 'N/A' }}</span></p>
                    <p>Category: <span class="text-white">{{ $product->category->name ?? 'General' }}</span></p>
                    <p>Added: <span class="text-white">{{ $product->created_at->format('M d, Y') }}</span></p>
                    <p>Updated: <span class="text-white">{{ $product->updated_at->format('M d, Y') }}</span></p>
                </div>
                {{-- Variant Selection --}}
                @if($product->varians->count() > 0)
                    <div class="space-y-4">
                        <h3 class="text-xl font-semibold text-white">Select Variant</h3>
                        <div class="flex flex-wrap gap-3">
                            @foreach($product->varians as $variant)
                                <button
                                    wire:click="selectVariant({{ $variant->id }})"
                                    class="px-4 py-2 rounded-full border {{ $selectedVariantId == $variant->id ? 'border-[#D4AF37] bg-[#D4AF37] text-black' : 'border-gray-600 text-gray-300 hover:border-[#D4AF37]' }} transition-all duration-200">
                                    {{ $variant->size }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
                <div class="flex flex-col sm:flex-row gap-4 pt-6">
                <!-- Tombol Tambahkan ke Keranjang -->
                    <button
                        wire:click="addToCart"
                        class="flex items-center justify-center gap-2 bg-[#D4AF37] text-black font-semibold px-6 py-3 rounded-full
                            hover:bg-[#f5d46b] transition duration-300 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.3 5.3A1 1 0 007 20h10a1 1 0 00.9-.6L21 13M7 13L5 5m2 8a1 1 0 100-2 1 1 0 000 2zm10 0a1 1 0 100-2 1 1 0 000 2z" />
                        </svg>
                        Tambahkan ke Keranjang
                    </button>

                <!-- Tombol Beli Sekarang -->
                    <button
                        wire:click="buyNow"
                        class="flex items-center justify-center gap-2 bg-transparent border border-[#D4AF37] text-[#D4AF37] font-semibold
                            px-6 py-3 rounded-full hover:bg-[#D4AF37] hover:text-black transition duration-300 shadow-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Beli Sekarang
                    </button>
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if($relatedProducts->count() > 0)
            <div class="mt-20">
                <h2 class="text-2xl font-bold text-center text-white mb-10">Related Products</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $relatedProduct)
                    <article class="group bg-gray-900 border border-gray-700 rounded-2xl overflow-hidden transition-all hover:shadow-xl hover:border-[#D4AF37]">
                        <div class="relative overflow-hidden">
                            <img src="{{ $relatedProduct->path_gambar ?? '/images/placeholder.jpg' }}"
                                alt="{{ $relatedProduct->name }}"
                                class="w-full h-56 object-cover transition-transform duration-500 group-hover:scale-110 hover:scale-105">
                            <div class="absolute inset-0 flex items-center justify-center bg-black/30 opacity-0 group-hover:opacity-100 transition-all">
                                <a href="{{ route('products.show', $relatedProduct->id) }}"
                                class="bg-[#D4AF37] text-black font-medium px-4 py-2 rounded-full hover:bg-[#f5d46b] transition">
                                Quick View
                                </a>
                            </div>
                        </div>
                        <div class="p-4 space-y-2">
                            <h3 class="text-lg font-semibold line-clamp-2">
                                <a href="{{ route('products.show', $relatedProduct->id) }}" class="hover:text-[#D4AF37]">
                                    {{ $relatedProduct->name }}
                                </a>
                            </h3>
                            <div class="flex justify-between items-center">
                                <span class="text-xl font-bold text-[#D4AF37]">Rp{{ number_format($relatedProduct->price, 0, ',', '.') }}</span>
                                <a href="{{ route('products.show', $relatedProduct->id) }}"
                                class="text-sm bg-[#D4AF37] text-black px-3 py-1 rounded-md font-medium hover:bg-[#f5d46b] transition">
                                View
                                </a>
                            </div>
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
