@extends('customers.layouts.app')
@section('title','Checkout')
@section('content')
@auth
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold mb-8">Checkout</h1>

            <!-- Cart Items -->
            <div class="bg-gray-800 rounded-lg p-6 mb-8">
                <h2 class="text-xl font-semibold mb-4">Order Summary</h2>
                <!-- Add cart items here -->
                <p class="text-gray-400">Cart items will be displayed here.</p>
            </div>

            <!-- Address Selection -->
            <div class="bg-gray-800 rounded-lg p-6 mb-8">
                <h2 class="text-xl font-semibold mb-4">Shipping Address</h2>
                <!-- Add address selection here -->
                <p class="text-gray-400">Address selection will be here.</p>
            </div>

            <!-- Payment -->
            <div class="bg-gray-800 rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4">Payment</h2>
                <!-- Add payment form here -->
                <p class="text-gray-400">Payment options will be here.</p>
            </div>
        </div>
    </div>
@endauth
@endsection
