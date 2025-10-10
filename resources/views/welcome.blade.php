@extends('customers.layouts.app')
@section('title', 'Welcome Page')
@section('content')
    <x-header></x-header>

    <div class="container mx-auto px-4 py-8" id="product-list">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($featuredProducts as $index => $product)
                <x-product-card :product="$product" :index="$index" />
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
