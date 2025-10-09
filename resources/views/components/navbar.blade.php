    <!-- It is quality rather than quantity that matters. - Lucius Annaeus Seneca -->

<header class="fixed top-0 left-0 w-full z-50 bg-black/70 backdrop-blur-md border-b border-[#D4AF37]/20" x-data="{open: false, userOpen: false}">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex items-center justify-between h-16">
      
      {{-- Navigasi kiri --}}
      <nav class="hidden md:flex space-x-8 text-sm font-medium">
        <a href="{{ route('home') }}" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Home</a>
        <a href="{{ route('shop') }}" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Shop</a>
        @if (Route::currentRouteName() === 'home')
        <a href="#product-list" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Collections</a>
        @else
        <a href="{{ route('home') }}#product-list" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Collections</a>
        @endif
        <a href="{{ route('about') }}" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">About</a>
        <a href="" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Contact</a>
      </nav>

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
          <input type="text" placeholder="Search"
            class="rounded-full px-4 py-1 bg-[#0B0B0B] text-[#F6F3F0] focus:ring-2 focus:ring-[#D4AF37] placeholder-gray-400 text-sm w-40 transition" />
        </div>
        {{-- Login/Register atau User Icon --}}
        <div class="hidden md:block">
        @auth
          <div class="relative group">
            <button class="flex items-center text-[#F6F3F0] hover:text-[#D4AF37] transition" @click="userOpen = !userOpen">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
              {{-- <span class="ml-2 text-sm">{{ Auth::user()->name }}</span> --}}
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
          <a href="{{ route('login') }}" class="text-[#F6F3F0] hover:text-[#D4AF37] text-sm">Login</a>
          <a href="{{ route('register') }}" class="bg-[#D4AF37] text-black px-3 py-1 rounded-full text-sm font-medium hover:bg-[#b8952c] transition">
            Register
          </a>
        @endauth
        </div>
        {{-- Cart --}}
        <div class="hidden md:block">
        <a href="{{ route('cart') }}" class="relative text-[#F6F3F0] hover:text-[#D4AF37]">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.2 6h12.4M7 13l-4-8h18M9 21a1 1 0 11-2 0 1 1 0 012 0zm10 0a1 1 0 11-2 0 1 1 0 012 0z" />
          </svg>
          @if(auth()->check())
            @php
              $cartCount = auth()->user()->carts()->first()?->cartItems()->sum('quantity') ?? 0;
            @endphp
            @if($cartCount > 0)
              <span class="absolute -top-1 -right-2 bg-[#7B0A0A] text-white text-xs rounded-full px-1">{{ $cartCount }}</span>
            @endif
          @endif
        </a>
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
          <button @click="userOpen = !userOpen" class="flex items-center text-[#F6F3F0] hover:text-[#D4AF37] transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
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
        <a href="{{ route('login') }}" class="text-[#F6F3F0] hover:text-[#D4AF37] text-sm">Login</a>
        <a href="{{ route('register') }}" class="bg-[#D4AF37] text-black px-3 py-1 rounded-full text-sm font-medium hover:bg-[#b8952c] transition">
          Register
        </a>
      @endif
      {{-- Cart --}}
      <a href="{{ route('cart') }}" class="relative text-[#F6F3F0] hover:text-[#D4AF37]">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
          viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.2 6h12.4M7 13l-4-8h18M9 21a1 1 0 11-2 0 1 1 0 012 0zm10 0a1 1 0 11-2 0 1 1 0 012 0z" />
        </svg>
        @if(auth()->check())
          @php
            $cartCount = auth()->user()->carts()->first()?->cartItems()->sum('quantity') ?? 0;
          @endphp
          @if($cartCount > 0)
            <span class="absolute -top-1 -right-2 bg-[#7B0A0A] text-white text-xs rounded-full px-1">{{ $cartCount }}</span>
          @endif
        @endif
      </a>
    </nav>
  </div>
</header>


