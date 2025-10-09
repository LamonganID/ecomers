@extends('customers.layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="min-h-screen bg-black text-gray-200 py-16">
    <div class="container mx-auto px-6 md:px-12 lg:px-24">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gold mb-4 uppercase tracking-wide">
                Shopping Cart
            </h1>
            <p class="text-gray-400 max-w-2xl mx-auto">
                Review your selected items before checkout.
            </p>
        </div>

        @if($cartItems->count() > 0)
            <div class="bg-gray-900 rounded-lg p-6 mb-8">
                <div class="space-y-4">
                    @foreach($cartItems as $item)
                        <div class="flex items-center justify-between border-b border-gray-700 pb-4">
                            <div class="flex items-center space-x-4">
                                <img src="{{ $item->product->path_gambar ?? 'https://via.placeholder.com/100' }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded">
                                <div>
                                    <h3 class="text-lg font-semibold text-gold">{{ $item->product->name }}</h3>
                                    @if($item->variant)
                                        <p class="text-gray-400">{{ $item->variant->name }}</p>
                                    @endif
                                    <p class="text-gray-400">Quantity: {{ $item->quantity }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-semibold text-gold">{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }} IDR</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-6 pt-4 border-t border-gray-700">
                    <div class="flex justify-between items-center">
                        <span class="text-xl font-semibold text-gray-200">Total:</span>
                        <span class="text-xl font-bold text-gold">{{ number_format($cartItems->sum(function($item) { return $item->product->price * $item->quantity; }), 0, ',', '.') }} IDR</span>
                    </div>
                </div>
            </div>
            <div class="text-center">
                <a href="{{ route('checkout') }}" class="bg-gold text-black px-8 py-3 rounded-full font-semibold hover:bg-yellow-600 transition">
                    Proceed to Checkout
                </a>
            </div>
        @else
            <div class="text-center">
                <p class="text-gray-400 text-lg mb-6">Your cart is empty.</p>
                <a href="{{ route('shop') }}" class="bg-gold text-black px-6 py-3 rounded-full font-semibold hover:bg-yellow-600 transition">
                    Continue Shopping
                </a>
            </div>
        @endif
    </div>
</div>

@push('head')
<style>
    .text-gold {
        color: #d4af37;
    }
</style>
@endpush
@endsection
