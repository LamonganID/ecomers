<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Faq::create([
            'question' => 'Apa itu Ecomers?',
            'answer' => 'Ecomers adalah platform e-commerce yang menyediakan berbagai produk berkualitas dengan pengiriman cepat dan aman.',
            'order' => 1,
        ]);

        Faq::create([
            'question' => 'Bagaimana cara memesan produk?',
            'answer' => 'Untuk memesan produk, pilih produk yang diinginkan, tambahkan ke keranjang, lalu lanjutkan ke checkout dan ikuti instruksi pembayaran.',
            'order' => 2,
        ]);

        Faq::create([
            'question' => 'Apakah ada biaya pengiriman?',
            'answer' => 'Ya, biaya pengiriman tergantung pada lokasi tujuan dan berat produk. Biaya akan ditampilkan saat checkout.',
            'order' => 3,
        ]);

        Faq::create([
            'question' => 'Bagaimana cara mengembalikan produk?',
            'answer' => 'Jika produk tidak sesuai, Anda dapat mengajukan pengembalian dalam waktu 7 hari setelah menerima produk. Hubungi customer service kami untuk bantuan.',
            'order' => 4,
        ]);

        Faq::create([
            'question' => 'Apakah pembayaran aman?',
            'answer' => 'Ya, kami menggunakan sistem pembayaran yang aman dan terenkripsi. Kami menerima berbagai metode pembayaran seperti transfer bank, kartu kredit, dan e-wallet.',
            'order' => 5,
        ]);
    }
}
