<section class="py-12 md:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 sm:text-4xl">Cara Pemesanan</h2>
            <p class="mt-4 text-lg text-gray-600">Pesan dengan mudah langsung melalui WhatsApp.</p>
        </div>

        <!-- Steps -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12">
            <div class="flex flex-col items-center text-center">
                <div
                    class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600 mb-4 font-bold text-xl">
                    1</div>
                <h3 class="font-bold text-lg mb-2">Pilih Produk</h3>
                <p class="text-gray-600 text-sm">Lihat katalog kami dan pilih produk yang Anda inginkan.</p>
            </div>
            <div class="flex flex-col items-center text-center">
                <div
                    class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600 mb-4 font-bold text-xl">
                    2</div>
                <h3 class="font-bold text-lg mb-2">Hubungi WhatsApp</h3>
                <p class="text-gray-600 text-sm">Klik tombol WA dan kirimkan format pesanan Anda.</p>
            </div>
            <div class="flex flex-col items-center text-center">
                <div
                    class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600 mb-4 font-bold text-xl">
                    3</div>
                <h3 class="font-bold text-lg mb-2">Lakukan Pembayaran</h3>
                <p class="text-gray-600 text-sm">Transfer sesuai nominal yang disepakati.</p>
            </div>
            <div class="flex flex-col items-center text-center">
                <div
                    class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600 mb-4 font-bold text-xl">
                    4</div>
                <h3 class="font-bold text-lg mb-2">Pengiriman</h3>
                <p class="text-gray-600 text-sm">Pesanan akan segera kami proses dan kirim.</p>
            </div>
        </div>

        <!-- Limits / Info Alert -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 max-w-3xl mx-auto flex gap-4 items-start">
            <div class="text-blue-500 shrink-0">
                <svg class="size-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                </svg>
            </div>
            <div>
                <h4 class="font-bold text-blue-800 text-lg mb-1">Informasi Penting</h4>
                <div class="text-blue-700 text-sm space-y-1 prose prose-sm prose-blue">
                    {!! settings('wa_order_info', '
                    <ul class="list-disc list-inside">
                        <li>Pemesanan via WhatsApp dilayani setiap hari pukul 08.00 - 17.00 WIB.</li>
                        <li>Minimal pembelian untuk pengiriman luar kota adalah 20 box.</li>
                        <li>Khusus area Pekanbaru, bisa menggunakan layanan same-day delivery.</li>
                    </ul>
                    ') !!}
                </div>
            </div>
        </div>
    </div>
</section>