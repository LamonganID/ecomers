<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Brand Name</title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/@tailwindplus/elements@1" type="module"></script>
        
        <!-- AOS Animation Library -->
        <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
        <script src="https://unpkg.com/aos@next/dist/aos.js"></script>

        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>


        @vite('resources/css/app.css')
        @stack('head')
        @assets('css/style.css')
        @assets('js/script.js')
        <!-- Styles -->
        @livewireStyles
        @livewireScripts

</head>
<body class="bg-black text-[#F6F3F0] antialiased">
    <x-navbar></x-navbar>
    {{-- <div class="container mx-auto"> --}}
        <main class="min-h-screen pt-16">
            @if(session('message'))
                <div class="fixed top-20 left-1/2 transform -translate-x-1/2 bg-green-500 text-white px-4 py-2 rounded shadow-lg z-50">
                    {{ session('message') }}
                </div>
            @endif
            @yield('content')
        </main>
    {{-- </div> --}}
    <x-footer></x-footer>

    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });

        // Smooth scroll untuk tombol Shop the Collection
        document.addEventListener('DOMContentLoaded', function() {
            const shopButton = document.querySelector('a[href="#product-list"]');
            if (shopButton) {
                shopButton.addEventListener('click', function(e) {
                    e.preventDefault();
                    const productList = document.querySelector('#product-list');
                    if (productList) {
                        productList.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            }
        });
    </script>

    @livewireScripts
</body>
</html>
