@if($count > 0)
<button command="show-modal" commandfor="cart-drawer" class="relative text-[#F6F3F0] hover:text-[#D4AF37]">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
    viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.2 6h12.4M7 13l-4-8h18M9 21a1 1 0 11-2 0 1 1 0 012 0zm10 0a1 1 0 11-2 0 1 1 0 012 0z" />
  </svg>
  <span class="absolute -top-1 -right-2 bg-[#7B0A0A] text-white text-xs rounded-full px-1">{{ $count }}</span>
</button>
@else
<a href="{{ route('cart') }}" class="relative text-[#F6F3F0] hover:text-[#D4AF37]">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
    viewBox="0 0 24 24" stroke="currentColor">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-1.2 6h12.4M7 13l-4-8h18M9 21a1 1 0 11-2 0 1 1 0 012 0zm10 0a1 1 0 11-2 0 1 1 0 012 0z" />
  </svg>
</a>
@endif
