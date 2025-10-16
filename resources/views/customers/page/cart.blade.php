@extends('customers.layouts.app')
@section('title', 'Cart')
@section('content')
<div class="container mx-auto px-4 md:px-6 py-6 md:py-8">
    <h1 class="text-2xl md:text-3xl font-bold mb-6 md:mb-8 text-center">Your Shopping Cart</h1>

    @livewire('customers.cart-manager')
</div>
@endsection
