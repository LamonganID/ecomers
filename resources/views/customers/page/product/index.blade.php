@extends('customers.layouts.app')
@section('title', 'Shop - Our Products')
@section('content')
    <div class="container mx-auto px-4 py-8 my-8">
        @livewire('customers.components.list-products')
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
