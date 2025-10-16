<footer class="bg-black text-gray-300 border-t border-red-900 mt-10">
  <div class="max-w-7xl mx-auto px-4 md:px-6 py-8 md:py-12 grid grid-cols-1 md:grid-cols-4 gap-6 md:gap-8">
    
    <!-- Brand & Tagline -->
    <div>
      <h2 class="text-2xl font-bold text-gold mb-4">LUXEWEAR</h2>
      <p class="text-sm text-gray-400">
        Elegansi yang dirancang untuk Anda. Fashion premium dengan sentuhan modern dan eksklusif.
      </p>
    </div>

    <!-- Navigasi -->
    <div>
      <h3 class="text-lg font-semibold text-gold mb-4">Navigasi</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="{{ route('home') }}" class="hover:text-red-600 transition">Beranda</a></li>
        <li><a href="#product-list" class="hover:text-red-600 transition">Colection</a></li>
        <li><a href="{{ route('shop') }}" class="hover:text-red-600 transition">Shop</a></li>
        <li><a href="{{ route('about') }}" class="hover:text-red-600 transition">About</a></li>
        <li><a href="#" class="hover:text-red-600 transition">Kontak</a></li>
      </ul>
    </div>

    <!-- Bantuan -->
    <div>
      <h3 class="text-lg font-semibold text-gold mb-4">Bantuan</h3>
      <ul class="space-y-2 text-sm">
        <li><a href="{{ route('faq') }}" class="hover:text-red-600 transition">FAQ</a></li>
        <li><a href="#" class="hover:text-red-600 transition">Pengembalian</a></li>
        <li><a href="#" class="hover:text-red-600 transition">Kebijakan Privasi</a></li>
        <li><a href="#" class="hover:text-red-600 transition">Syarat & Ketentuan</a></li>
      </ul>
    </div>

    <!-- Newsletter -->
    <div>
      <h3 class="text-lg font-semibold text-gold mb-4">Berlangganan</h3>
      <p class="text-sm text-gray-400 mb-3">
        Dapatkan info terbaru, penawaran eksklusif, dan koleksi terbaru langsung ke email Anda.
      </p>
      <form class="flex">
        <input type="email" placeholder="Email Anda" 
               class="w-full px-3 border-slate-800 py-2 rounded-l-lg text-white focus:outline-none dark:text-black" />
        <button class="bg-red-700 px-4 py-2 rounded-r-lg text-white hover:bg-red-600 transition">
          Kirim
        </button>
      </form>
    </div>
  </div>

  <!-- Bottom -->
  <div class="border-t border-gray-800 py-4 md:py-5 text-center text-xs md:text-sm text-gray-500">
    © 2025 LUXEWEAR. Semua Hak Dilindungi.
  </div>
</footer>

<style>
  .text-gold {
    color: #d4af37; /* warna emas */
  }
</style>
