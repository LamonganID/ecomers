@extends('customers.layouts.app')
@section('title', 'Welcome Page')
@section('content')
    <x-header></x-header>

    <div class="container mx-auto px-4 py-8" id="product-list">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($featuredProducts as $index => $product)
            <article class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-600"
                     data-aos="fade-up"
                     data-aos-delay="{{ $index * 100 }}"
                     data-aos-duration="600">
                <div class="relative overflow-hidden">
                    <img src="{{ $product->path_gambar ?? '/images/placeholder.jpg' }}"
                         alt="{{ $product->name }}"
                         class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">

                    <!-- Quick View Button -->
                    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300 flex items-center justify-center">
                        <button class="bg-white text-gray-900 px-4 py-2 rounded-full font-medium transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 opacity-0 group-hover:opacity-100 shadow-lg hover:bg-gray-50">
                            Quick View
                        </button>
                    </div>

                    <!-- Wishlist Button -->
                    <button class="absolute top-3 right-3 bg-white/90 p-2 rounded-full shadow-md hover:bg-white transition-all duration-300 opacity-0 group-hover:opacity-100">
                        <svg class="w-5 h-5 text-gray-600 hover:text-red-500 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                    </button>
                </div>

                <div class="p-5">
                    <div class="mb-2">
                        <span class="text-xs text-gray-500 uppercase tracking-wide font-semibold">
                            {{ $product->category->name ?? 'General' }}
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors duration-300">
                        {{ $product->name }}
                    </h3>

                    <p class="text-gray-600 text-sm mb-4 line-clamp-2 leading-relaxed">
                        {{ $product->description }}
                    </p>

                    <div class="flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="text-2xl font-bold text-gray-900">
                                ${{ number_format($product->price, 0, ',', '.') }}
                            </span>
                            @if($product->stock > 0)
                                <span class="text-xs text-green-600 font-medium">
                                    {{ $product->stock }} in stock
                                </span>
                            @else
                                <span class="text-xs text-red-600 font-medium">
                                    Out of stock
                                </span>
                            @endif
                        </div>

                        <button class="bg-gray-900 text-white px-4 py-2 rounded-lg font-medium hover:bg-gray-800 transition-colors duration-300 flex items-center gap-2 group/btn">
                            <span>Add to Cart</span>
                            <svg class="w-4 h-4 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        @if($featuredProducts->isEmpty())
        <div class="text-center py-16" data-aos="fade-up" data-aos-delay="200">
            <div class="bg-gray-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-4">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M9 21h6m-6 0v-5m6 5v-5"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">No Products Found</h3>
            <p class="text-gray-600">There are no products available at the moment.</p>
        </div>
        @endif

        <!-- View All Products Button -->
        <div class="text-center mt-12" data-aos="fade-up" data-aos-delay="400">
            <a href="{{ route('shop') }}"
               class="inline-flex items-center gap-2 bg-gray-900 text-white px-8 py-4 rounded-full font-medium hover:bg-gray-800 transition-colors duration-300 shadow-lg hover:shadow-xl">
                <span>View All Products</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
@endsection

@push('head')
<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endpush
