<a href="{{ route('cart') }}" class="btn btn-ghost btn-circle relative">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
    </svg>
        @if(isset($count) && $count > 0)
            <span class="absolute -top-1 -right-1 bg-[#D4AF37] text-black text-xs font-bold rounded-full h-5 min-w-[20px] px-1 flex items-center justify-center">
                {{ $count }}
            </span>
        @endif
</a>
