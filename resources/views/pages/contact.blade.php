@extends('layouts.app')

@section('title', 'Hubungi Nisa Fashion - Layanan Pelanggan & Pemesanan WA')

@section('content')

<!-- Header Banner -->
<div class="bg-gradient-to-b from-sky-50/50 to-white py-12 border-b border-slate-100">
    <div class="max-w-4xl mx-auto px-4 text-center space-y-3">
        <span class="inline-block px-3 py-1 bg-sky-100 text-[#0284C7] text-xs font-bold uppercase tracking-wider rounded-full">
            Customer Support & Inquiries
        </span>
        <h1 class="font-serif text-3xl sm:text-5xl font-bold text-slate-900">
            Hubungi Butik Nisa Fashion
        </h1>
        <p class="text-sm sm:text-base text-slate-600 max-w-xl mx-auto">
            Punya pertanyaan mengenai ukuran, ketersediaan warna, atau pemesanan khusus? Mbak Nisa dan tim siap melayani Anda dengan sepenuh hati.
        </p>
    </div>
</div>

<section class="py-14 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
            
            <!-- Contact Info Cards (5 cols) -->
            <div class="lg:col-span-5 space-y-6">
                
                <!-- WhatsApp Priority Card -->
                <div class="p-6 rounded-3xl bg-emerald-50 border border-emerald-200 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white flex items-center justify-center text-2xl shadow-md">
                            <i class="fa-brands fa-whatsapp"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-emerald-950 text-base">Pesan & Konsultasi WhatsApp</h3>
                            <span class="text-xs text-emerald-700 font-semibold">Respon tercepat langsung dari Mbak Nisa</span>
                        </div>
                    </div>
                    <p class="text-xs text-emerald-800 leading-relaxed">
                        Dapatkan panduan fitting ukuran busana dan ketersediaan stok warna sebelum melakukan transfer pembayaran.
                    </p>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', env('WHATSAPP_NUMBER', '6281234567890')) }}?text=Halo%20Mbak%20Nisa%2C%20saya%20ingin%20tanya%20produk%20di%20Nisa%20Fashion" 
                       target="_blank" 
                       class="inline-flex items-center justify-center gap-2 w-full py-3 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition">
                        <i class="fa-brands fa-whatsapp text-lg"></i>
                        <span>Buka Chat WhatsApp Sekarang</span>
                    </a>
                </div>

                <!-- Store Info Card -->
                <div class="p-6 rounded-3xl bg-slate-50 border border-slate-200 space-y-4 text-xs text-slate-600">
                    <h3 class="font-serif text-base font-bold text-slate-900">Lokasi Butik & Jam Kerja</h3>
                    
                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-location-dot text-[#0284C7] text-base mt-0.5"></i>
                        <div>
                            <strong class="block text-slate-800">Alamat Butik Nisa:</strong>
                            <span>Jl. Melati Indah No. 45, Kebayoran Baru, Jakarta Selatan, 12160</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-clock text-[#0284C7] text-base mt-0.5"></i>
                        <div>
                            <strong class="block text-slate-800">Jam Operasional:</strong>
                            <span>Senin s/d Minggu: 08.00 - 21.00 WIB (Setiap Hari)</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <i class="fa-solid fa-envelope text-[#0284C7] text-base mt-0.5"></i>
                        <div>
                            <strong class="block text-slate-800">Email Korespondensi:</strong>
                            <span>nisa@nisafashion.com</span>
                        </div>
                    </div>
                </div>

            </div>

            <!-- FAQ or Contact Form Placeholder (7 cols) -->
            <div class="lg:col-span-7 bg-white p-8 rounded-3xl border border-slate-200 shadow-sm space-y-6">
                <div>
                    <span class="text-xs font-bold text-[#0284C7] uppercase tracking-wider block mb-1">Pertanyaan Sering Diajukan</span>
                    <h3 class="font-serif text-2xl font-bold text-slate-900">Frequently Asked Questions (FAQ)</h3>
                </div>

                <div class="space-y-4 text-xs">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <h4 class="font-bold text-slate-900 text-sm flex items-center gap-2">
                            <i class="fa-solid fa-circle-question text-[#38BDF8]"></i>
                            Bagaimana cara memesan baju di Nisa Fashion?
                        </h4>
                        <p class="text-slate-600 mt-2 leading-relaxed">
                            Pilih produk favorit Anda di halaman Katalog, klik ukuran yang diinginkan, lalu tekan tombol "Pesan Sekarang via WhatsApp". Sistem kami akan otomatis membuatkan format chat pemesanan ke nomor resmi Mbak Nisa untuk diproses pengirimannya.
                        </p>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <h4 class="font-bold text-slate-900 text-sm flex items-center gap-2">
                            <i class="fa-solid fa-circle-question text-[#38BDF8]"></i>
                            Apakah bisa tukar ukuran (size exchange)?
                        </h4>
                        <p class="text-slate-600 mt-2 leading-relaxed">
                            Bisa! Kami memberikan garansi penukaran ukuran maksimal 3 hari setelah paket diterima dengan syarat tag butik masih utuh dan pakaian belum pernah dicuci.
                        </p>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                        <h4 class="font-bold text-slate-900 text-sm flex items-center gap-2">
                            <i class="fa-solid fa-circle-question text-[#38BDF8]"></i>
                            Berapa lama estimasi pengiriman pesanan?
                        </h4>
                        <p class="text-slate-600 mt-2 leading-relaxed">
                            Untuk wilayah Jabodetabek berkisar antara 1-2 hari kerja. Untuk luar pulau Jawa berkisar 2-4 hari kerja menggunakan ekspedisi terpercaya (JNE, SiCepat, J&T).
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

