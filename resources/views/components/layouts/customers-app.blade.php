<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.customerHead')
</head>
<body class="bg-black text-[#F6F3F0] antialiased">
    <x-navbar></x-navbar>
    {{-- <div class="container mx-auto"> --}}
        <main class="min-h-screen pt-16">
            {{ $slot }}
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
