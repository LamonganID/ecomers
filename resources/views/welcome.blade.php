@extends('customers.layouts.app')
@section('title', 'Welcome Page')
@section('content')
    <x-header></x-header>

    <div class="container mx-auto px-4 py-8" id="product-list">
        <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($featuredProducts as $index => $product)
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
            @endforeach
        </div>

        @if($featuredProducts->isEmpty())
        <div class="text-center py-16" data-aos="fade-up" data-aos-delay="200">
            <div class="bg-gray-800 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-4">
                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M9 21h6m-6 0v-5m6 5v-5"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-white mb-2">No Products Found</h3>
            <p class="text-gray-300">There are no products available at the moment.</p>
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
