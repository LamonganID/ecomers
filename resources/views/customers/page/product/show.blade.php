@extends('customers.layouts.app')
@section('title', $product->name)
@section('content')
    <div class="container mx-auto px-4 pt-25">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Product Image -->
            <div class="space-y-4" data-aos="fade-right">
                <div class="bg-gray-900 rounded-2xl overflow-hidden shadow-2xl">
                    <img src="{{ $product->path_gambar ?? '/images/placeholder.jpg' }}"
                         alt="{{ $product->name }}"
                         class="w-full h-96 lg:h-[600px] object-cover">
                </div>

                <!-- Thumbnail Images (if you have multiple images) -->
                @if($product->varians->count() > 0)
                <div class="grid grid-cols-4 gap-2">
                    @foreach($product->varians->take(4) as $variant)
                        <div class="bg-gray-900 rounded-lg overflow-hidden cursor-pointer hover:opacity-80 transition-opacity">
                            <img src="{{ $variant->image ?? $product->path_gambar ?? '/images/placeholder.jpg' }}"
                                 alt="{{ $variant->name }}"
                                 class="w-full h-20 object-cover">
                        </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Product Details -->
            <div class="space-y-6" data-aos="fade-left">
                <div>
                    <span class="text-sm text-gray-400 uppercase tracking-wide font-semibold">
                        {{ $product->category->name ?? 'General' }}
                    </span>
                    <h1 class="text-3xl lg:text-4xl font-bold text-white mt-2 mb-4">
                        {{ $product->name }}
                    </h1>

                    <div class="flex items-center space-x-4 mb-6">
                        <span class="text-3xl font-bold text-white">
                            ${{ number_format($product->price, 0, ',', '.') }}
                        </span>
                        @if($product->total_stock > 0)
                            <span class="bg-green-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                                In Stock ({{ $product->total_stock }})
                            </span>
                        @else
                            <span class="bg-red-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                                Out of Stock
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <h3 class="text-xl font-semibold text-white mb-3">Description</h3>
                    <p class="text-gray-300 leading-relaxed">
                        {{ $product->description ?? 'No description available for this product.' }}
                    </p>
                </div>

                <!-- Variants (if any) -->
                @if($product->varians->count() > 0)
                <div>
                    <h3 class="text-xl font-semibold text-white mb-3">Available Options</h3>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach($product->varians as $variant)
                            <div class="bg-gray-800 rounded-lg p-3 border border-gray-700">
                                <div class="flex justify-between items-center">
                                    <span class="text-white font-medium">{{ $variant->name }}</span>
                                    <span class="text-gray-300">${{ number_format($variant->price ?? $product->price, 0, ',', '.') }}</span>
                                </div>
                                @if($variant->stock > 0)
                                    <span class="text-xs text-green-400">In Stock</span>
                                @else
                                    <span class="text-xs text-red-400">Out of Stock</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6">
                    @if($product->total_stock > 0)
                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition-colors duration-300 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6"></path>
                            </svg>
                            Add to Cart
                        </button>
                    @else
                        <button class="flex-1 bg-gray-600 text-white font-medium py-3 px-6 rounded-lg cursor-not-allowed" disabled>
                            Out of Stock
                        </button>
                    @endif

                    <button class="flex-1 border-2 border-gray-600 text-white font-medium py-3 px-6 rounded-lg hover:bg-gray-700 transition-colors duration-300 flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        Add to Wishlist
                    </button>
                </div>

                <!-- Product Meta -->
                <div class="border-t border-gray-700 pt-6">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-400">Product Code:</span>
                            <span class="text-white ml-2">{{ $product->kodeproducts ?? 'N/A' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400">Category:</span>
                            <span class="text-white ml-2">{{ $product->category->name ?? 'General' }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400">Added:</span>
                            <span class="text-white ml-2">{{ $product->created_at->format('M d, Y') }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400">Last Updated:</span>
                            <span class="text-white ml-2">{{ $product->updated_at->format('M d, Y') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
        <div class="mt-16" data-aos="fade-up">
            <h2 class="text-2xl font-bold text-white mb-8 text-center">Related Products</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $relatedProduct)
                <article class="group bg-gray-900 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-700">
                    <div class="relative overflow-hidden">
                        <img src="{{ $relatedProduct->path_gambar ?? '/images/placeholder.jpg' }}"
                             alt="{{ $relatedProduct->name }}"
                             class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110">

                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300 flex items-center justify-center">
                            <a href="{{ route('products.show', $relatedProduct->id) }}"
                               class="bg-white text-gray-900 px-4 py-2 rounded-full font-medium transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 opacity-0 group-hover:opacity-100 shadow-lg hover:bg-gray-50">
                                Quick View
                            </a>
                        </div>
                    </div>

                    <div class="p-4">
                        <h3 class="text-lg font-bold text-white mb-2 line-clamp-2">
                            <a href="{{ route('products.show', $relatedProduct->id) }}" class="hover:text-blue-400">
                                {{ $relatedProduct->name }}
                            </a>
                        </h3>

                        <div class="flex items-center justify-between">
                            <span class="text-xl font-bold text-white">
                                ${{ number_format($relatedProduct->price, 0, ',', '.') }}
                            </span>
                            <a href="{{ route('products.show', $relatedProduct->id) }}"
                               class="bg-blue-600 text-white px-3 py-1 rounded text-sm font-medium hover:bg-blue-700 transition-colors duration-300">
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
