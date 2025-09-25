<div>
    @extends('customers.layouts.app')
    @section('title', 'Shop - Our Products')
    @section('content')
        <div class="container mx-auto px-4 py-8">
            <!-- Page Header -->
            <div class="text-center mb-12" data-aos="fade-up">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Our Products</h1>
                <p class="text-gray-300 text-lg max-w-2xl mx-auto">
                    Discover our curated collection of premium products, carefully selected for quality and style.
                </p>
            </div>

            <!-- Filters Section -->
            <div class="bg-gray-900 rounded-2xl p-6 mb-8" data-aos="fade-up" data-aos-delay="200">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Search</label>
                        <input type="text"
                               wire:model.live.debounce.300ms="search"
                               placeholder="Search products..."
                               class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Category</label>
                        <select wire:model.live="category_id"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">All Categories</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sort -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-2">Sort By</label>
                        <select wire:model.live="sort"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="name">Name (A-Z)</option>
                            <option value="price_low">Price (Low to High)</option>
                            <option value="price_high">Price (High to Low)</option>
                            <option value="newest">Newest First</option>
                        </select>
                    </div>

                    <!-- Clear Filters -->
                    <div class="flex items-end">
                        <button wire:click="clearFilters"
                                class="w-full px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-300">
                            Clear Filters
                        </button>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div id="product-list">
                @if($products->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                        @foreach($products as $index => $product)
                        <article class="group bg-gray-900 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-700"
                                 data-aos="fade-up"
                                 data-aos-delay="{{ $index * 100 }}"
                                 data-aos-duration="600">
                            <div class="relative overflow-hidden">
                                <img src="{{ $product->path_gambar ?? '/images/placeholder.jpg' }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">

                                <!-- Quick View Button -->
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300 flex items-center justify-center">
                                    <a href="{{ route('products.show', $product->id) }}"
                                       class="bg-white text-gray-900 px-4 py-2 rounded-full font-medium transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 opacity-0 group-hover:opacity-100 shadow-lg hover:bg-gray-50">
                                        Quick View
                                    </a>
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
                                    <span class="text-xs text-gray-400 uppercase tracking-wide font-semibold">
                                        {{ $product->category->name ?? 'General' }}
                                    </span>
                                </div>

                                <h3 class="text-lg font-bold text-white mb-2 line-clamp-2 group-hover:text-blue-400 transition-colors duration-300">
                                    <a href="{{ route('products.show', $product->id) }}" class="hover:text-blue-400">
                                        {{ $product->name }}
                                    </a>
                                </h3>

                                <p class="text-gray-300 text-sm mb-4 line-clamp-2 leading-relaxed">
                                    {{ $product->description }}
                                </p>

                                <div class="flex items-center justify-between">
                                    <div class="flex flex-col">
                                        <span class="text-2xl font-bold text-white">
                                            ${{ number_format($product->price, 0, ',', '.') }}
                                        </span>
                                        @if($product->stock > 0)
                                            <span class="text-xs text-green-400 font-medium">
                                                {{ $product->stock }} in stock
                                            </span>
                                        @else
                                            <span class="text-xs text-red-400 font-medium">
                                                Out of stock
                                            </span>
                                        @endif
                                    </div>

                                    <a href="{{ route('products.show', $product->id) }}"
                                       class="bg-blue-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-blue-700 transition-colors duration-300 flex items-center gap-2 group/btn">
                                        <span>View Details</span>
                                        <svg class="w-4 h-4 transform group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12">
                        {{ $products->links() }}
                    </div>
                @else
                    <!-- No Products Found -->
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
</div>
