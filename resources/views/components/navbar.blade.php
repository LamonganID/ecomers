<div>
    <!-- It is quality rather than quantity that matters. - Lucius Annaeus Seneca -->

    {{-- @if (Auth::check() && auth()->user()-> role === 'customers')
        <h1>Masuk</h1>
    @else
        Belum Masuk
    @endif --}}

<header class="fixed top-0 left-0 w-full z-50 bg-black/70 backdrop-blur-md border-b border-[#D4AF37]/20">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex items-center justify-between h-16">
      
      {{-- Navigasi kiri --}}
      <nav class="hidden md:flex space-x-8 text-sm font-medium">
        <a href="" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Home</a>
        <a href="" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Shop</a>
        <a href="" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Collections</a>
        <a href="" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">About</a>
        <a href="" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Contact</a>
      </nav>

      {{-- Logo di tengah --}}
      <div class="absolute left-1/2 transform -translate-x-1/2">
        <a href="" class="font-playfair text-2xl font-bold text-[#D4AF37] tracking-wide">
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
        {{-- Login/Register --}}
        <a href="{{ route('login') }}" class="text-[#F6F3F0] hover:text-[#D4AF37] text-sm">Login</a>
        <a href="{{ route('register') }}" class="bg-[#D4AF37] text-black px-3 py-1 rounded-full text-sm font-medium hover:bg-[#b8952c] transition">
          Register
        </a>
        {{-- Cart --}}
        <button class="relative text-[#F6F3F0] hover:text-[#D4AF37]">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.2 6h12.4M7 13l-4-8h18M9 21a1 1 0 11-2 0 1 1 0 012 0zm10 0a1 1 0 11-2 0 1 1 0 012 0z" />
          </svg>
          <span class="absolute -top-1 -right-2 bg-[#7B0A0A] text-white text-xs rounded-full px-1">2</span>
        </button>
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
      <a href="" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Home</a>
      <a href="" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Shop</a>
      <a href="" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Collections</a>
      <a href="" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">About</a>
      <a href="" class="text-[#F6F3F0] hover:text-[#D4AF37] transition">Contact</a>
    </nav>
  </div>
</header>


</div>
