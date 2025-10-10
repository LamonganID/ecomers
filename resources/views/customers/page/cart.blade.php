@extends('customers.layouts.app')

@section('title', 'Shopping Cart')

@section('content')
@if($cartItems->count() > 0)
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const drawer = document.getElementById('drawer');
        if (drawer) {
            drawer.showModal();
            // Initialize AOS after modal is shown
            if (typeof AOS !== 'undefined') {
                AOS.init({
                    duration: 800,
                    once: true,
                    offset: 100
                });
                // Refresh to trigger animations in the modal
                setTimeout(() => {
                    AOS.refresh();
                }, 300);
            }
        }
    });
</script>
<div class="min-h-screen bg-black text-gray-200 py-16" >
    <div class="container mx-auto px-6 md:px-12 lg:px-24">
        <div class="text-center">
            <p class="text-gray-400 text-lg mb-6">Your cart is open in the drawer. Click the cart icon in the navbar to view it.</p>
            <a href="{{ route('shop') }}" class="bg-gold text-black px-6 py-3 rounded-full font-semibold hover:bg-yellow-600 transition">
                Continue Shopping
            </a>
        </div>
    </div>
</div>
@else
<div class="min-h-screen bg-black text-gray-200 py-16">
    <div class="container mx-auto px-6 md:px-12 lg:px-24">
        <div class="text-center">
            <p class="text-gray-400 text-lg mb-6">Your cart is empty.</p>
            <a href="{{ route('shop') }}" class="bg-gold text-black px-6 py-3 rounded-full font-semibold hover:bg-yellow-600 transition">
                Continue Shopping
            </a>
        </div>
    </div>
</div>
@endif

@push('head')
<script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css" />
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<style>
    .text-gold {
        color: #d4af37;
    }
</style>
@endpush
@endsection
