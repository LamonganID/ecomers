<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.customerHead')
</head>
<body class="bg-black text-[#F6F3F0] antialiased">
    <header class="fixed top-0 left-0 w-full z-50 bg-black/70 backdrop-blur-md border-b border-[#D4AF37]/20" x-data="{open: false, userOpen: false, searchOpen: false}">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between h-16">

        {{-- Navigasi kiri & Cart mobile --}}
        <div class="flex items-center space-x-2">
            {{-- Search mobile --}}
            <div class="md:hidden">
            <button @click="searchOpen = !searchOpen" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </button>
            </div>
            {{-- Cart mobile --}}
            <div class="md:hidden">
            @if(auth()->check())
                @livewire('customer.components.icon-shop')
            @endif
            </div>
            {{-- Navigasi desktop --}}
            <nav class="hidden md:flex space-x-8 text-sm font-medium">
            <a href="{{ route('home') }}" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Home</a>
            @if (Route::currentRouteName() === 'home')
            <a href="#product-list" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Collections</a>
            @else
            <a href="{{ route('home') }}#product-list" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Collections</a>
            @endif
            <a href="{{ route('shop') }}" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Shop</a>
            <a href="{{ route('about') }}" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">About</a>
            <a href="" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Contact</a>
            </nav>
        </div>

        {{-- Logo di tengah --}}
        <div class="absolute left-1/2 transform -translate-x-1/2">
            <a href="{{ route('home') }}" class="font-playfair text-2xl font-bold text-[#D4AF37] tracking-wide">
            BrandName
            </a>
        </div>

        {{-- Aksi kanan --}}
        <div class="flex items-center space-x-4">
            {{-- Search --}}
            <div class="hidden md:block relative">
            <form method="GET" action="{{ route('shop') }}" class="relative">
                <input type="text" name="search" placeholder="Search for products, categories..."
                class="w-72 pl-10 pr-4 py-2.5 bg-[#0B0B0B]/80 text-[#F6F3F0] placeholder-gray-500 text-sm rounded-full border border-transparent focus:border-[#D4AF37]/50 focus:ring-1 focus:ring-[#D4AF37] transition-all duration-300 shadow-sm hover:shadow-md" />
                <button type="submit" class="absolute left-3 top-1/2 transform -translate-y-1/2 text-[#D4AF37]/70 hover:text-[#D4AF37] transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                </button>
            </form>
            </div>
            {{-- Login/Register atau User Icon --}}
            <div class="hidden md:block">
            @auth
            <div class="relative group">
                <button class="btn btn-ghost btn-circle" @click="userOpen = !userOpen">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                </button>
                {{-- Dropdown Menu --}}
                <div class="absolute right-0 mt-2 w-48 bg-black/90 rounded-md shadow-lg py-1 invisible group-hover:visible" x-show="userOpen">
                <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-[#F6F3F0] hover:text-[#D4AF37]">My Profile</a>
                <a href="#" class="block px-4 py-2 text-sm text-[#F6F3F0] hover:text-[#D4AF37]">My Orders</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-[#F6F3F0] hover:text-[#D4AF37]">
                    Logout
                    </button>
                </form>
                </div>
            </div>
            @else
            <div class="flex items-center space-x-4">
                <a href="{{ route('login') }}" class="text-[#F6F3F0] hover:text-[#D4AF37] text-sm">Login</a>
                <a href="{{ route('register') }}" class="bg-[#D4AF37] text-black px-3 py-1 rounded-full text-sm font-medium hover:bg-[#b8952c] transition">
                Register
                </a>
            </div>
            @endauth
            </div>
            {{-- Cart --}}
            <div class="hidden md:block">
            @if(auth()->check())
            @livewire('customer.components.icon-shop')
            @endif
            </div>
        </div>

        {{-- Hamburger (mobile) --}}
        <div class="md:hidden">
            <button @click="open = !open" class="text-[#F6F3F0] focus:outline-none">
            <svg class="h-6 w-6" fill="none" stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16" />
            </svg>
            </button>
        </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div class="md:hidden bg-black/90 border-t border-[#D4AF37]/20" x-show="open" x-transition>
        <nav class="flex flex-col space-y-2 px-6 py-4 text-sm">
        <a href="{{ route('home') }}" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Home</a>
        <a href="{{ route('shop') }}" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Shop</a>
            @if (Request::routeIs('home'))
            <a href="#product-list" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Collections</a>
            @else
            <a href="{{ route('home') }}#product-list" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Collections</a>
            @endif
            <a href="{{ route('about') }}" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">About</a>
        <a href="" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Contact</a>
            {{-- Auth --}}
        @if (auth()->check())
            <div class="relative">
            <button @click="userOpen = !userOpen" class="btn btn-ghost btn-circle">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
            </button>
            <div class="mt-2 w-full bg-black/90 rounded-md shadow-lg py-1" x-show="userOpen">
                <a href="{{ route('profile') }}" class="block px-4 py-2 text-sm text-[#F6F3F0] hover:text-[#D4AF37]">My Profile</a>
                <a href="#" class="block px-4 py-2 text-sm text-[#F6F3F0] hover:text-[#D4AF37]">My Orders</a>
                <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-[#F6F3F0] hover:text-[#D4AF37]">
                    Logout
                </button>
                </form>
            </div>
            </div>
        @else
        <div class="flex space-x-4">
            <a href="{{ route('login') }}" class="text-[#F6F3F0] hover:text-[#D4AF37] text-sm">Login</a>
            <a href="{{ route('register') }}" class="bg-[#D4AF37] text-black px-3 py-1 rounded-full text-sm font-medium hover:bg-[#b8952c] transition">
                Register
            </a>
        </div>
        @endif
        </nav>
    </div>

    {{-- Mobile Search --}}
    <div class="md:hidden bg-black/90 border-t border-[#D4AF37]/20" x-show="searchOpen" x-transition>
        <div class="px-6 py-4">
        <form method="GET" action="{{ route('shop') }}" class="flex">
            <input type="text" name="search" placeholder="Search for products, categories..."
            class="w-full px-4 py-2 bg-[#0B0B0B]/80 text-[#F6F3F0] placeholder-gray-500 text-sm rounded-l-full border border-transparent focus:border-[#D4AF37]/50 focus:ring-1 focus:ring-[#D4AF37] transition-all duration-300" />
            <button type="submit" class="bg-[#D4AF37] px-4 py-2 rounded-r-full text-black hover:bg-[#b8952c] transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            </button>
        </form>
        </div>
    </div>
    </header>
    <main class="min-h-screen pt-16">
        {{ $slot }}
    </main>

    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true,
            offset: 100
        });

        // Refresh AOS on Livewire updates
        document.addEventListener('livewire:updated', function () {
            AOS.refresh();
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
    @stack('scripts')
</body>
</html>
