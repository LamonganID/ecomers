@extends('customers.layouts.app')
@section('title', 'Shop - Our Products')
@section('content')
    <div class="container mx-auto px-4 py-8 my-8">
        {{-- Filters Section  --}}
        <form method="GET" action="{{ route('shop') }}" class="bg-gray-900 rounded-2xl p-6 mb-8" data-aos="fade-up" data-aos-delay="200">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                {{-- Category Filter  --}}
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Category</label>
                    <select name="category"
                            class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Sort  --}}
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Sort By</label>
                    <select name="sort"
                            class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="name" {{ $sort == 'name' ? 'selected' : '' }}>Name (A-Z)</option>
                        <option value="price_low" {{ $sort == 'price_low' ? 'selected' : '' }}>Price (Low to High)</option>
                        <option value="price_high" {{ $sort == 'price_high' ? 'selected' : '' }}>Price (High to Low)</option>
                        <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Newest First</option>
                    </select>
                </div>

                {{-- Buttons  --}}
                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-300">
                        Apply Filters
                    </button>
                    <a href="{{ route('shop') }}"
                       class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-300">
                        Clear
                    </a>
                </div>
            </div>
        </form>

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
                    <p class="text-gray-300 mb-6">No products match your current filters.</p>
                    <button wire:click="clearFilters"
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors duration-300">
                        Clear All Filters
                    </button>
                </div>
            @endif
        </div>
    </div>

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
@endsection
