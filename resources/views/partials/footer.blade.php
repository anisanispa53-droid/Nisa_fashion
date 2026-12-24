<footer class="bg-[#1E202B] text-slate-300 pt-16 pb-8 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-slate-800">
            
            <!-- Col 1: Store Bio -->
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#38BDF8] to-[#0284C7] flex items-center justify-center text-white shadow-md">
                        <i class="fa-solid fa-gem text-base"></i>
                    </div>
                    <div>
                        <span class="font-serif text-2xl font-bold tracking-tight text-white">
                            Nisa<span class="text-[#38BDF8]">.</span>Fashion
                        </span>
                        <span class="block text-[10px] uppercase tracking-widest text-slate-400 font-semibold">
                            Women's Exclusive Boutique
                        </span>
                    </div>
                </div>

                <p class="text-sm text-slate-400 leading-relaxed max-w-sm">
                    Platform digital commerce butik pakaian khusus wanita milik <strong class="text-white">Nisa</strong>. Menghadirkan busana anggun, modern, dan nyaman dengan standar bahan premium untuk setiap momen istimewa Anda.
                </p>

                <div class="pt-2 flex items-center gap-3">
                    <a href="#" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-[#38BDF8] hover:text-slate-900 text-slate-300 flex items-center justify-center transition">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-[#38BDF8] hover:text-slate-900 text-slate-300 flex items-center justify-center transition">
                        <i class="fa-brands fa-tiktok"></i>
                    </a>
                    <a href="#" class="w-9 h-9 rounded-full bg-slate-800 hover:bg-[#38BDF8] hover:text-slate-900 text-slate-300 flex items-center justify-center transition">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', env('WHATSAPP_NUMBER', '6281234567890')) }}" target="_blank" class="w-9 h-9 rounded-full bg-emerald-600/30 hover:bg-emerald-500 text-emerald-400 hover:text-white flex items-center justify-center transition">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </div>
            </div>

            <!-- Col 2: Kategori Populer -->
            <div class="space-y-4">
                <h4 class="text-white font-bold text-sm uppercase tracking-wider">Kategori Pilihan</h4>
                <ul class="space-y-2.5 text-sm text-slate-400">
                    <li><a href="{{ route('products.index', ['kategori' => 'dress']) }}" class="hover:text-[#38BDF8] transition">Dress & Gaun Pesta</a></li>
                    <li><a href="{{ route('products.index', ['kategori' => 'blouse-atasan']) }}" class="hover:text-[#38BDF8] transition">Blouse & Kemeja Chic</a></li>
                    <li><a href="{{ route('products.index', ['kategori' => 'outer-cardigan']) }}" class="hover:text-[#38BDF8] transition">Cardigan & Outerwear</a></li>
                    <li><a href="{{ route('products.index', ['kategori' => 'rok-kulot']) }}" class="hover:text-[#38BDF8] transition">Rok Plisket & Kulot</a></li>
                    <li><a href="{{ route('products.index', ['kategori' => 'hijab-aksesoris']) }}" class="hover:text-[#38BDF8] transition">Hijab Silk & Voal</a></li>
                </ul>
            </div>

            <!-- Col 3: Navigasi Cepat -->
            <div class="space-y-4">
                <h4 class="text-white font-bold text-sm uppercase tracking-wider">Navigasi Butik</h4>
                <ul class="space-y-2.5 text-sm text-slate-400">
                    <li><a href="{{ route('products.index') }}" class="hover:text-[#38BDF8] transition">Katalog Lengkap</a></li>
                    <li><a href="{{ route('promo') }}" class="hover:text-[#38BDF8] transition">Promo Diskon Spesial</a></li>
                    <li><a href="{{ route('wishlist.index') }}" class="hover:text-[#38BDF8] transition">Wishlist Impian</a></li>
                    <li><a href="{{ route('blogs.index') }}" class="hover:text-[#38BDF8] transition">Tips Fashion Wanita</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-[#38BDF8] transition">Tentang Owner & Toko</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-[#38BDF8] transition">Login Akun / Admin</a></li>
                </ul>
            </div>

            <!-- Col 4: Informasi Toko & Layanan Konsultasi WA -->
            <div class="space-y-4">
                <h4 class="text-white font-bold text-sm uppercase tracking-wider">Kontak & Butik</h4>
                <div class="space-y-3 text-sm text-slate-400">
                    <p class="flex items-start gap-2.5">
                        <i class="fa-solid fa-location-dot text-[#38BDF8] mt-1 shrink-0"></i>
                        <span>Jl. Melati Indah No. 45, Kebayoran Baru, Jakarta Selatan</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <i class="fa-solid fa-clock text-[#38BDF8] shrink-0"></i>
                        <span>Senin - Minggu: 08.00 - 21.00 WIB</span>
                    </p>
                    <p class="flex items-center gap-2.5">
                        <i class="fa-solid fa-envelope text-[#38BDF8] shrink-0"></i>
                        <span>nisa@nisafashion.com</span>
                    </p>
                </div>

                <div class="pt-2">
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', env('WHATSAPP_NUMBER', '6281234567890')) }}?text=Halo%20Mbak%20Nisa%2C%20saya%20ingin%20konsultasi%20fashion%20dan%20tanya%20produk" 
                        target="_blank"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded-full text-xs font-bold transition shadow-lg shadow-emerald-950/40">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        <span>Chat WhatsApp Nisa</span>
                    </a>
                </div>
            </div>

        </div>

        <!-- Bottom Copyright -->
        <div class="pt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500">
            <p>© {{ date('Y') }} <strong>Nisa Fashion</strong>. Platform Digital Commerce Berbasis Web Sebagai Media Pemasaran Online.</p>
            <div class="flex items-center gap-4">
                <span class="inline-flex items-center gap-1.5 text-slate-400">
                    <i class="fa-solid fa-shield-halved text-[#38BDF8]"></i>
                    Jaminan Kualitas 100% Original Butik
                </span>
            </div>
        </div>
    </div>
</footer>

