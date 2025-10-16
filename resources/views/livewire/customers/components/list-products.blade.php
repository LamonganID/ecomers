<div class="pt-10">
    {{--  Products Grid  --}}
    <div id="product-list">
        @if($products->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $index => $product)
                    <x-product-card :product="$product" :index="$index" />
                @endforeach
            </div>
            {{-- Paginate --}}
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @else
            {{-- No Products Found  --}}
            <div class="text-center py-16" data-aos="fade-up" data-aos-delay="200">
                <div class="bg-gray-800 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M9 21h6m-6 0v-5m6 5v-5"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-white mb-2">No Products Found</h3>
                <p class="text-gray-300">No products available.</p>
            </div>
        @endif
    </div>
</div>
