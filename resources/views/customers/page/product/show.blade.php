@extends('customers.layouts.app')
@section('title', $product->name)

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        {{-- Product Image Section --}}
        <div data-aos="fade-right">
            <div class="bg-gray-900 rounded-2xl overflow-hidden shadow-2xl">
                <img src="{{ $product->path_gambar ?? '/images/placeholder.jpg' }}"
                     alt="{{ $product->name }}"
                     class="w-full h-[550px] object-cover hover:scale-105 transition-transform duration-300">
            </div>

            {{-- Thumbnail Gallery --}}
            @if($product->varians->count() > 0)
                <div class="grid grid-cols-4 gap-3 mt-4">
                    @foreach($product->varians->take(4) as $variant)
                        <div class="bg-gray-800 rounded-xl overflow-hidden cursor-pointer border border-gray-700 hover:border-[#D4AF37] transition-all duration-200">
                            <img src="{{ $variant->image ?? $product->path_gambar ?? '/images/placeholder.jpg' }}"
                                 alt="{{ $variant->name }}"
                                 class="w-full h-24 object-cover hover:scale-110 transition-transform duration-300">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Product Info Section --}}
        <div data-aos="fade-left" class="space-y-6">
            <div>
                <p class="text-sm uppercase text-gray-400 tracking-wide">{{ $product->category->name ?? 'General' }}</p>
                <h1 class="text-4xl font-bold text-white mt-2">{{ $product->name }}</h1>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-3xl font-bold text-[#D4AF37]">${{ number_format($product->price, 0, ',', '.') }}</span>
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
            @livewire('customers.components.buttun-add-to-cart', ['product' => $product])
            {{-- Product Meta --}}
            <div class="border-t border-gray-700 pt-6 grid grid-cols-2 gap-3 text-sm text-gray-400">
                <p>Code: <span class="text-white">{{ $product->kodeproducts ?? 'N/A' }}</span></p>
                <p>Category: <span class="text-white">{{ $product->category->name ?? 'General' }}</span></p>
                <p>Added: <span class="text-white">{{ $product->created_at->format('M d, Y') }}</span></p>
                <p>Updated: <span class="text-white">{{ $product->updated_at->format('M d, Y') }}</span></p>
            </div>
        </div>
    </div>

    {{-- Related Products --}}
    @if($relatedProducts->count() > 0)
        <div class="mt-20" data-aos="fade-up">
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
                            <span class="text-xl font-bold text-[#D4AF37]">${{ number_format($relatedProduct->price, 0, ',', '.') }}</span>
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
@endsection
