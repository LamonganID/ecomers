@extends('customers.layouts.app')

@section('title', 'About Us')

@section('content')
<div class="min-h-screen bg-black text-gray-200 py-16">
    <div class="container mx-auto px-6 md:px-12 lg:px-24" data-aos="fade-up">
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gold mb-4 uppercase tracking-wide">
                About Us
            </h1>
            <p class="text-gray-400 max-w-2xl mx-auto">
                Learn more about our company, mission, and values.
            </p>
        </div>

        <section class="mb-12">
            <h2 class="text-3xl font-semibold text-gold mb-6">Our Story</h2>
            <p class="text-gray-300 leading-relaxed text-lg">
                Founded in 2023, our company has been dedicated to providing the best products and services to our customers. We believe in quality, integrity, and customer satisfaction.
            </p>
        </section>

        <section class="mb-12">
            <h2 class="text-3xl font-semibold text-gold mb-6">Our Mission</h2>
            <p class="text-gray-300 leading-relaxed text-lg">
                Our mission is to deliver exceptional value and quality through our products, ensuring a great experience for every customer.
            </p>
        </section>

        <section class="mb-12">
            <h2 class="text-3xl font-semibold text-gold mb-6">Our Values</h2>
            <ul class="list-disc list-inside text-gray-300 text-lg space-y-2">
                <li>Customer Centricity</li>
                <li>Quality Assurance</li>
                <li>Innovation and Improvement</li>
                <li>Integrity and Transparency</li>
                <li>Community Engagement</li>
            </ul>
        </section>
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
