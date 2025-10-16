@props(['product', 'index' => 0])

<article class="group bg-gray-900 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-700 min-h-[400px] flex flex-col"
         data-aos="fade-up"
         data-aos-delay="{{ $index * 100 }}"
         data-aos-duration="600">
    <div class="relative overflow-hidden">
        <img src="{{ $product->path_gambar ?? '/images/placeholder.jpg' }}"
             alt="{{ $product->name }}"
             class="w-full h-48 sm:h-64 object-cover transition-transform duration-500 group-hover:scale-110">

        {{-- Quick View Button  --}}
        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300 flex items-center justify-center">
            <a href="{{ route('products.show', $product->id) }}"
               class="bg-white text-gray-900 px-4 py-2 rounded-full font-medium transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 opacity-0 group-hover:opacity-100 shadow-lg hover:bg-gray-50">
                Quick View
            </a>
        </div>


    </div>

    <div class="p-4 sm:p-5 flex-1 flex flex-col">
        <div class="mb-2">
            <span class="text-xs text-gray-400 uppercase tracking-wide font-semibold">
                {{ $product->category->name ?? 'General' }}
            </span>
        </div>

        <h3 class="text-lg font-bold text-white mb-2 line-clamp-2 group-hover:text-blue-400 transition-colors duration-300">
            <a href="{{ route('products.show', $product->id) }}" class="hover:text-blue-400">
                {{ $product->name }}
            </a>
        </h3>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 sm:gap-0 mt-auto">
            <div class="flex flex-col">
                <span class="text-xl font-bold text-white">
                    Rp{{ number_format($product->price, 0, ',', '.') }}
                </span>
                @if($product->total_stock > 0)
                    <span class="text-xs text-green-400 font-medium">
                        {{ $product->total_stock }} in stock
                    </span>
                @else
                    <span class="text-xs text-red-400 font-medium">
                        Out of stock
                    </span>
                @endif
            </div>

            <a href="{{ route('products.show', $product->id) }}"
                class="bg-transparent backdrop-blur-sm text-white px-4 py-2 rounded-full font-medium border border-red-500 hover:bg-red-500 hover:bg-opacity-20 transition-colors duration-300 flex items-center justify-center gap-2 group/btn w-full sm:w-auto">
                <span>Details</span>
                <svg class="w-4 h-4 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </div>
</article>
