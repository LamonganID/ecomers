@extends('customers.layouts.app')

@section('title', 'FAQ - Pertanyaan Umum')

@section('content')
<div class="min-h-screen bg-black text-gray-200 py-16">
    <div class="container mx-auto px-6 md:px-12 lg:px-24" data-aos="fade-up">
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-extrabold text-gold mb-4 uppercase tracking-wide">
                Pertanyaan Umum
            </h1>
            <p class="text-gray-400 max-w-2xl mx-auto">
                Temukan jawaban untuk pertanyaan yang sering diajukan tentang produk, pengiriman, dan kebijakan kami.
            </p>
        </div>

        <!-- FAQ Accordion -->
        @if($faqs->count() > 0)
        <div class="space-y-6">
            @foreach ($faqs as $index => $faq)
            <div 
                x-data="{ open: false }" 
                class="border border-slate-700 bg-gray-900/50 rounded-xl shadow-lg overflow-hidden"
                data-aos="fade-up" 
                data-aos-delay="{{ $index * 100 }}"
            >
                <button 
                    @click="open = !open"
                    class="w-full flex justify-between items-center px-6 py-4 text-left text-lg font-semibold text-gold hover:text-yellow-400 focus:outline-none"
                >
                    <span>{{ $faq->question }}</span>
                    <svg 
                        x-show="!open" 
                        xmlns="http://www.w3.org/2000/svg" 
                        class="w-6 h-6 text-red-700 transition-transform duration-300" 
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    <svg 
                        x-show="open" 
                        xmlns="http://www.w3.org/2000/svg" 
                        class="w-6 h-6 text-red-700 transition-transform duration-300 rotate-180" 
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
                    </svg>
                </button>

                <div 
                    x-show="open"
                    x-transition.duration.500ms
                    class="px-6 pb-6 text-gray-300 text-sm leading-relaxed border-t border-slate-700 pt-5"
                >
                    {{ $faq->answer }}
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-12">
            <p class="text-gray-500 dark:text-gray-400">Tidak ada pertanyaan yang tersedia saat ini.</p>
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

{{-- @push('scripts')
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endpush --}}
