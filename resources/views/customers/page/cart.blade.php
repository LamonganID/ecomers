@extends('customers.layouts.app')
@section('title', 'Cart')
@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8 text-center">Your Shopping Cart</h1>

    @livewire('customers.cart-manager')
</div>
@endsection
