@extends('layouts.app')

@section('title', 'Nisa Fashion - Busana Wanita Modern & Trendy')

@section('content')

<!-- ==========================================
     1. HERO SECTION
     ========================================== -->
<section class="relative bg-gradient-to-b from-sky-50/60 via-white to-white py-12 lg:py-20 overflow-hidden">
    <!-- Decorative Glow Circles -->
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-sky-200/40 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 -right-24 w-96 h-96 bg-pink-100/40 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            
            <!-- Left Column: Copywriting -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                
                <!-- Tagline Biru -->
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-sky-100 text-[#0284C7] text-xs font-extrabold uppercase tracking-widest shadow-sm">
                    <i class="fa-solid fa-sparkles text-[#38BDF8]"></i>
                    <span>TRENDY FASHION COLLECTIONS</span>
                </div>

                <!-- Headline Serif Besar -->
                <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-bold text-slate-900 leading-[1.15]">
                    Fashion create <br class="hidden sm:inline">
                    <span class="relative inline-block text-slate-900">
                        good lifestyle
                        <svg class="absolute -bottom-2 left-0 w-full" height="10" viewBox="0 0 250 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2 7C70 2 180 2 248 7" stroke="#38BDF8" stroke-width="4" stroke-linecap="round"/>
                        </svg>
                    </span>
                </h1>

                <!-- Deskripsi Singkat Butik Nisa -->
                <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-xl mx-auto lg:mx-0">
                    Selamat datang di <strong>Nisa Fashion</strong>, butik online eksklusif pilihan wanita cerdas. Kami mempersembahkan koleksi dress, blouse, outer, kulot, dan hijab berkualitas butik dengan potongan menawan yang dirancang untuk mempercantik hari-hari istimewa Anda.
                </p>

                <!-- Action Button Group -->
                <div class="pt-2 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <!-- Tombol Biru Kapsul "Lihat Koleksi" -->
                    <a href="{{ route('products.index') }}" 
                       class="w-full sm:w-auto px-8 py-4 rounded-full bg-[#38BDF8] hover:bg-[#0284C7] text-white font-bold text-sm tracking-wide shadow-lg shadow-sky-400/30 hover:shadow-sky-500/40 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2">
                        <span>Lihat Koleksi</span>
                        <i class="fa-solid fa-arrow-right-long text-xs"></i>
                    </a>

                    <!-- Tombol Cepat Konsultasi WA -->
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', env('WHATSAPP_NUMBER', '6281234567890')) }}?text=Halo%20Mbak%20Nisa%2C%20saya%20tertarik%20dengan%20koleksi%20terbaru%20Nisa%20Fashion" 
                       target="_blank"
                       class="w-full sm:w-auto px-7 py-4 rounded-full border border-slate-200 hover:border-emerald-500 bg-white hover:bg-emerald-50/40 text-slate-700 hover:text-emerald-700 font-bold text-sm transition-all duration-300 flex items-center justify-center gap-2 shadow-sm">
                        <i class="fa-brands fa-whatsapp text-emerald-500 text-lg"></i>
                        <span>Chat WhatsApp Butik</span>
                    </a>
                </div>

                <!-- Highlight Metrics -->
                <div class="pt-6 border-t border-slate-100 grid grid-cols-3 gap-4 max-w-md mx-auto lg:mx-0">
                    <div class="text-center lg:text-left">
                        <p class="font-serif text-2xl font-bold text-slate-900">500+</p>
                        <p class="text-xs text-slate-500 font-medium">Pelanggan Puas</p>
                    </div>
                    <div class="text-center lg:text-left border-x border-slate-100 px-3">
                        <p class="font-serif text-2xl font-bold text-slate-900">100%</p>
                        <p class="text-xs text-slate-500 font-medium">Bahan Premium</p>
                    </div>
                    <div class="text-center lg:text-left">
                        <p class="font-serif text-2xl font-bold text-slate-900 flex items-center justify-center lg:justify-start gap-1">
                            <span>4.9</span>
                            <i class="fa-solid fa-star text-amber-400 text-sm"></i>
                        </p>
                        <p class="text-xs text-slate-500 font-medium">Rating Butik</p>
                    </div>
                </div>

            </div>

            <!-- Right Column: Female Model Photo & Floating Discount Card -->
            <div class="lg:col-span-5 relative flex justify-center">
                <div class="relative w-full max-w-md">
                    
                    <!-- Decorative Background Card -->
                    <div class="absolute inset-0 bg-gradient-to-tr from-[#38BDF8] to-purple-400 rounded-3xl rotate-3 scale-95 opacity-20 blur-sm"></div>

                    <!-- Main Model Photo -->
                    <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white bg-slate-100 aspect-[3/4]">
                        <img src="https://i.pinimg.com/736x/96/15/6b/96156b3bbe1c0717566d4ce239f2cd90.jpg" 
                             alt="Model Nisa Fashion" 
                             class="w-full h-full object-cover object-top hover:scale-105 transition-transform duration-700"
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=1200&auto=format&fit=crop&q=80';">
                    </div>

                    <!-- Floating Card Badge "30% OFF All Products" -->
                    <div class="absolute -bottom-6 -left-6 sm:bottom-6 sm:-left-8 bg-white/95 backdrop-blur-md p-4 rounded-2xl shadow-xl border border-slate-100 flex items-center gap-3 animate-bounce" style="animation-duration: 3s;">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-[#38BDF8] to-[#0284C7] flex items-center justify-center text-white font-extrabold text-base shadow-md">
                            %
                        </div>
                        <div>
                            <span class="block font-serif text-lg font-bold text-slate-900 leading-tight">30% OFF</span>
                            <span class="block text-xs font-semibold text-slate-500">All Products Promo</span>
                        </div>
                    </div>

                    <!-- Floating Boutique Seal -->
                    <div class="absolute -top-4 -right-4 sm:top-6 sm:-right-6 bg-slate-900 text-white px-4 py-2 rounded-full shadow-lg text-xs font-bold flex items-center gap-2">
                        <i class="fa-solid fa-crown text-amber-300"></i>
                        <span>Nisa Original Store</span>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- ==========================================
     2. TRENDING FASHION (DARK CONTAINER #2B2D42)
     Dengan 3 Kartu Berwarna Pastel Cerah:
     1. Ungu Muda (Lavender Pastel)
     2. Kuning Hangat (Warm Pastel)
     3. Pink Lembut (Soft Rose Pastel)
     ========================================== -->
<section class="py-16 bg-[#2B2D42] text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-[#38BDF8] text-xs font-bold uppercase tracking-widest block mb-2">Kurasi Pilihan Nisa</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold tracking-tight text-white">
                    Trending Fashion
                </h2>
                <p class="text-slate-300 text-sm mt-2 max-w-lg">
                    Busana wanita paling diminati minggu ini dengan potongan siluet modern dan sentuhan warna pastel yang menenangkan.
                </p>
            </div>
            <div>
                <a href="{{ route('products.index', ['trending' => 1]) }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#38BDF8] hover:text-white transition">
                    <span>Lihat Semua Trending</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- 3 Pastel Cards Grid -->
        @php
            $pastelThemes = [
                // 1. Ungu Muda
                [
                    'bg' => 'bg-[#EDE9FE]',
                    'border' => 'border-purple-200',
                    'tag_bg' => 'bg-purple-600',
                    'text' => 'text-purple-950',
                    'desc' => 'text-purple-900/80',
                    'badge' => 'Trending 01 • Dress'
                ],
                // 2. Kuning Hangat
                [
                    'bg' => 'bg-[#FEF3C7]',
                    'border' => 'border-amber-200',
                    'tag_bg' => 'bg-amber-600',
                    'text' => 'text-amber-950',
                    'desc' => 'text-amber-900/80',
                    'badge' => 'Trending 02 • Blouse'
                ],
                // 3. Pink Lembut
                [
                    'bg' => 'bg-[#FCE7F3]',
                    'border' => 'border-pink-200',
                    'tag_bg' => 'bg-pink-600',
                    'text' => 'text-pink-950',
                    'desc' => 'text-pink-900/80',
                    'badge' => 'Trending 03 • Outer'
                ],
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($trendingProducts as $index => $prod)
                @php 
                    $theme = $pastelThemes[$index % 3]; 
                @endphp
                <div class="{{ $theme['bg'] }} rounded-3xl p-6 border {{ $theme['border'] }} shadow-xl transition-all duration-300 hover:-translate-y-2 flex flex-col justify-between group">
                    
                    <div>
                        <!-- Top Pill & Wishlist -->
                        <div class="flex items-center justify-between mb-4">
                            <span class="{{ $theme['tag_bg'] }} text-white text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">
                                {{ $theme['badge'] }}
                            </span>
                            
                            <button type="button" 
                                    onclick="toggleWishlist({{ $prod->id }}, this)" 
                                    class="w-9 h-9 rounded-full bg-white/80 hover:bg-white flex items-center justify-center text-slate-700 shadow-sm transition">
                                <i class="{{ in_array($prod->id, session('wishlist', [])) ? 'fa-solid fa-heart text-rose-500' : 'fa-regular fa-heart text-slate-400' }}"></i>
                            </button>
                        </div>

                        <!-- Product Image in Pastel Container -->
                        <a href="{{ route('products.show', $prod->slug) }}" class="block relative rounded-2xl overflow-hidden aspect-[4/5] mb-5 bg-white shadow-inner">
                            <img src="{{ $prod->image_url }}" 
                                 alt="{{ $prod->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80';">

                            @if($prod->has_discount)
                                <div class="absolute top-3 left-3 bg-rose-500 text-white text-[11px] font-extrabold px-2.5 py-1 rounded-full shadow">
                                    Hemat {{ $prod->discount_percentage }}%
                                </div>
                            @endif
                        </a>

                        <!-- Product Title -->
                        <h3 class="font-serif text-xl font-bold {{ $theme['text'] }} line-clamp-1 group-hover:text-[#0284C7] transition">
                            <a href="{{ route('products.show', $prod->slug) }}">
                                {{ $prod->name }}
                            </a>
                        </h3>

                        <!-- Rating Stars -->
                        <div class="flex items-center gap-1.5 mt-2">
                            <div class="flex text-amber-500 text-xs">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                            </div>
                            <span class="text-xs font-bold {{ $theme['text'] }}">({{ $prod->rating }})</span>
                            <span class="text-xs text-slate-500">• {{ $prod->reviews_count }} Ulasan</span>
                        </div>

                        <!-- Description excerpt -->
                        <p class="text-xs {{ $theme['desc'] }} mt-2 line-clamp-2 leading-relaxed">
                            {{ $prod->description }}
                        </p>
                    </div>

                    <!-- Price & Actions -->
                    <div class="pt-5 mt-4 border-t border-black/10">
                        <div class="flex items-baseline gap-2 mb-3">
                            <span class="font-serif text-2xl font-bold {{ $theme['text'] }}">
                                {{ $prod->formatted_discount_price }}
                            </span>
                            @if($prod->has_discount)
                                <span class="text-xs text-slate-400 line-through">
                                    {{ $prod->formatted_price }}
                                </span>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <a href="{{ route('products.show', $prod->slug) }}" 
                               class="py-2.5 px-3 rounded-full bg-white hover:bg-slate-900 hover:text-white text-slate-800 text-xs font-bold text-center transition shadow-sm">
                                Detail Busana
                            </a>
                            <a href="{{ route('products.wa-click', $prod->id) }}" 
                               class="py-2.5 px-3 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold text-center transition flex items-center justify-center gap-1.5 shadow-md">
                                <i class="fa-brands fa-whatsapp text-sm"></i>
                                <span>Beli via WA</span>
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>

    </div>
</section>


<!-- ==========================================
     3. PROMO COLLECTIONS (2 HORIZONTAL BANNERS)
     ========================================== -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            @if($promoBanners->count() >= 2)
                @foreach($promoBanners as $banner)
                    <div class="relative rounded-3xl overflow-hidden bg-slate-900 text-white min-h-[260px] flex items-center p-8 sm:p-10 shadow-lg group">
                        <!-- Background Image with Gradient Overlay -->
                        <img src="{{ $banner->image_url }}" 
                             alt="{{ $banner->title }}" 
                             class="absolute inset-0 w-full h-full object-cover opacity-45 group-hover:scale-105 transition-transform duration-700"
                             onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=800&auto=format&fit=crop&q=80';">
                        
                        <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/70 to-transparent"></div>

                        <!-- Banner Content -->
                        <div class="relative z-10 max-w-sm space-y-3">
                            <span class="inline-block px-3 py-1 bg-[#38BDF8] text-slate-900 text-[10px] font-extrabold uppercase tracking-widest rounded-full">
                                {{ $banner->badge_text ?? 'PROMO SPESIAL' }}
                            </span>
                            <h3 class="font-serif text-2xl sm:text-3xl font-bold text-white leading-snug">
                                {{ $banner->title }}
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-300 line-clamp-2">
                                {{ $banner->subtitle }}
                            </p>
                            <div class="pt-2">
                                <a href="{{ $banner->button_link ?? route('products.index') }}" 
                                   class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-white text-slate-900 font-bold text-xs hover:bg-[#38BDF8] hover:text-white transition shadow-md">
                                    <span>{{ $banner->button_text ?? 'Belanja Sekarang' }}</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <!-- Fallback 2 Promo Cards -->
                <div class="relative rounded-3xl overflow-hidden bg-slate-900 text-white min-h-[260px] flex items-center p-8 sm:p-10 shadow-lg group">
                    <img src="https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=800&auto=format&fit=crop&q=80" 
                         alt="Koleksi Dress Pesta" 
                         class="absolute inset-0 w-full h-full object-cover opacity-45 group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/70 to-transparent"></div>
                    <div class="relative z-10 max-w-sm space-y-3">
                        <span class="inline-block px-3 py-1 bg-[#38BDF8] text-slate-900 text-[10px] font-extrabold uppercase tracking-widest rounded-full">
                            UP TO 50% OFF
                        </span>
                        <h3 class="font-serif text-2xl sm:text-3xl font-bold text-white">
                            Koleksi Dress Pesta
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-300">
                            Tampil memukau di acara istimewa dengan potongan siluet anggun rancangan Nisa.
                        </p>
                        <div class="pt-2">
                            <a href="{{ route('products.index', ['kategori' => 'dress']) }}" 
                               class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-white text-slate-900 font-bold text-xs hover:bg-[#38BDF8] hover:text-white transition">
                                <span>Lihat Gaun Pesta</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="relative rounded-3xl overflow-hidden bg-slate-900 text-white min-h-[260px] flex items-center p-8 sm:p-10 shadow-lg group">
                    <img src="https://images.unsplash.com/photo-1485968579580-b6d095142e6e?w=800&auto=format&fit=crop&q=80" 
                         alt="Outfit Wanita Modern" 
                         class="absolute inset-0 w-full h-full object-cover opacity-45 group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/70 to-transparent"></div>
                    <div class="relative z-10 max-w-sm space-y-3">
                        <span class="inline-block px-3 py-1 bg-pink-500 text-white text-[10px] font-extrabold uppercase tracking-widest rounded-full">
                            UP TO 30% OFF
                        </span>
                        <h3 class="font-serif text-2xl sm:text-3xl font-bold text-white">
                            Outfit Wanita Modern
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-300">
                            Kombinasi blouse chic, outerwear rajut, dan kulot linen untuk gaya harian stylish.
                        </p>
                        <div class="pt-2">
                            <a href="{{ route('products.index', ['kategori' => 'blouse-atasan']) }}" 
                               class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-white text-slate-900 font-bold text-xs hover:bg-[#38BDF8] hover:text-white transition">
                                <span>Jelajahi Outfit</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</section>


<!-- ==========================================
     4. OUR PRODUCTS
     Tab Filter Interaktif:
     - Semua Produk
     - Terlaris (Bestseller)
     - Sedang Diskon
     Grid 4 Kolom (8 Produk)
     ========================================== -->
<section class="py-16 bg-slate-50 border-y border-slate-200/60" id="our-products">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header & Interactive Filter Tabs -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-6">
            <div>
                <span class="text-[#0284C7] text-xs font-bold uppercase tracking-widest block mb-1">Pilihan Terbaik</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">
                    Our Products
                </h2>
                <p class="text-sm text-slate-500 mt-1">Busana wanita dengan material adem dan jahitan berstandar butik</p>
            </div>

            <!-- Tab Buttons -->
            <div class="flex items-center p-1.5 rounded-full bg-white border border-slate-200 shadow-sm overflow-x-auto">
                <button type="button" 
                        onclick="switchProductTab('all')" 
                        id="tab-btn-all"
                        class="product-tab-btn px-5 py-2 rounded-full text-xs font-bold transition-all bg-[#38BDF8] text-white shadow-sm">
                    Semua Produk
                </button>
                <button type="button" 
                        onclick="switchProductTab('bestseller')" 
                        id="tab-btn-bestseller"
                        class="product-tab-btn px-5 py-2 rounded-full text-xs font-bold transition-all text-slate-600 hover:text-slate-900">
                    <i class="fa-solid fa-fire text-rose-500 mr-1"></i> Terlaris
                </button>
                <button type="button" 
                        onclick="switchProductTab('discount')" 
                        id="tab-btn-discount"
                        class="product-tab-btn px-5 py-2 rounded-full text-xs font-bold transition-all text-slate-600 hover:text-slate-900">
                    <i class="fa-solid fa-tags text-sky-500 mr-1"></i> Sedang Diskon
                </button>
            </div>
        </div>

        <!-- Tab 1: Semua Produk (8 items) -->
        <div id="tab-content-all" class="product-tab-content grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($allProducts as $product)
                @include('products.partials.card', ['product' => $product])
            @endforeach
        </div>

        <!-- Tab 2: Terlaris (Bestseller items) -->
        <div id="tab-content-bestseller" class="product-tab-content hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($bestsellerProducts as $product)
                @include('products.partials.card', ['product' => $product])
            @empty
                <div class="col-span-4 text-center py-12 text-slate-400">Belum ada produk terlaris yang ditampilkan.</div>
            @endforelse
        </div>

        <!-- Tab 3: Sedang Diskon -->
        <div id="tab-content-discount" class="product-tab-content hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($discountProducts as $product)
                @include('products.partials.card', ['product' => $product])
            @empty
                <div class="col-span-4 text-center py-12 text-slate-400">Belum ada produk diskon yang aktif.</div>
            @endforelse
        </div>

        <!-- View Full Catalog Button -->
        <div class="mt-12 text-center">
            <a href="{{ route('products.index') }}" 
               class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full border border-slate-300 hover:border-[#38BDF8] bg-white hover:bg-sky-50 text-slate-800 hover:text-[#0284C7] font-bold text-sm shadow-sm transition">
                <span>Jelajahi Seluruh Katalog (10+ Produk)</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

    </div>
</section>


<!-- ==========================================
     5. WHAT OUR CUSTOMER SAYS (TESTIMONIALS)
     Testimoni elegan bersebelahan dengan foto flatlay fashion
     ========================================== -->
<section class="py-16 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-[#0284C7] text-xs font-bold uppercase tracking-widest block mb-2">Testimoni Asli</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">
                What Our Customer Says
            </h2>
            <p class="text-slate-500 text-sm mt-2">
                Kepuasan dan senyum bahagia para wanita anggun yang telah mempercayakan penampilan mereka pada Nisa Fashion.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            
            <!-- Left Side: Fashion Flatlay Image -->
            <div class="lg:col-span-5 relative">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-slate-50 aspect-[4/5] bg-slate-100">
                    <img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80" 
                         alt="Fashion Flatlay Nisa" 
                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-700"
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80';">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent flex items-end p-6">
                        <div class="text-white">
                            <span class="text-xs text-[#38BDF8] font-bold uppercase tracking-widest block">Original Design</span>
                            <h4 class="font-serif text-xl font-bold">Kenyamanan Berbusana Tanpa Kompromi</h4>
                            <p class="text-xs text-slate-300 mt-1">Setiap helai pakaian dikurasi langsung oleh Nisa.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: 3 Testimonial Cards -->
            <div class="lg:col-span-7 space-y-5">
                @foreach($testimonials as $testi)
                    <div class="p-6 rounded-2xl bg-[#F8FAFC] border border-slate-200/80 hover:border-[#38BDF8] shadow-sm hover:shadow-md transition duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $testi->photo_url }}" 
                                     alt="{{ $testi->name }}" 
                                     class="w-12 h-12 rounded-full object-cover border-2 border-white shadow-sm"
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&auto=format&fit=crop&q=80';">
                                <div>
                                    <h4 class="font-bold text-slate-900 text-sm">{{ $testi->name }}</h4>
                                    <p class="text-xs text-slate-500">{{ $testi->role_or_city ?? 'Pelanggan Setia' }}</p>
                                </div>
                            </div>
                            <div class="flex text-amber-400 text-xs">
                                @for($i = 1; $i <= $testi->rating; $i++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                            </div>
                        </div>

                        <p class="text-slate-600 text-sm leading-relaxed italic">
                            "{{ $testi->content }}"
                        </p>
                    </div>
                @endforeach
            </div>

        </div>

    </div>
</section>


<!-- ==========================================
     6. LATEST NEWS & BLOG (3 ARTIKEL FASHION)
     ========================================== -->
<section class="py-16 bg-slate-50 border-t border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="text-[#0284C7] text-xs font-bold uppercase tracking-widest block mb-2">Inspirasi & Tips</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900 tracking-tight">
                    Latest News & Blog
                </h2>
                <p class="text-slate-500 text-sm mt-1">Panduan gaya busana wanita, tren warna, dan tips mix-and-match dari butik Nisa.</p>
            </div>
            <div>
                <a href="{{ route('blogs.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-[#0284C7] hover:underline">
                    <span>Lihat Semua Artikel</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($latestBlogs as $blog)
                <article class="bg-white rounded-3xl overflow-hidden border border-slate-200 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between group">
                    <div>
                        <!-- Blog Image -->
                        <a href="{{ route('blogs.show', $blog->slug) }}" class="block relative aspect-[16/10] overflow-hidden bg-slate-100">
                            <img src="{{ $blog->image_url }}" 
                                 alt="{{ $blog->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800&auto=format&fit=crop&q=80';">
                            <span class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm text-slate-800 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">
                                {{ $blog->category_name }}
                            </span>
                        </a>

                        <!-- Body -->
                        <div class="p-6">
                            <div class="flex items-center gap-3 text-xs text-slate-400 mb-2">
                                <span><i class="fa-regular fa-clock mr-1"></i> {{ $blog->read_time }}</span>
                                <span>•</span>
                                <span>Oleh {{ $blog->author }}</span>
                            </div>

                            <h3 class="font-serif text-lg font-bold text-slate-900 group-hover:text-[#0284C7] transition line-clamp-2 leading-snug">
                                <a href="{{ route('blogs.show', $blog->slug) }}">
                                    {{ $blog->title }}
                                </a>
                            </h3>

                            <p class="text-xs text-slate-600 mt-2 line-clamp-2 leading-relaxed">
                                {{ $blog->excerpt }}
                            </p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-2">
                        <a href="{{ route('blogs.show', $blog->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#0284C7] group-hover:gap-2.5 transition-all">
                            <span>Baca Selengkapnya</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
    function switchProductTab(tabName) {
        // Hide all contents
        document.querySelectorAll('.product-tab-content').forEach(el => el.classList.add('hidden'));
        // Remove active button classes
        document.querySelectorAll('.product-tab-btn').forEach(btn => {
            btn.classList.remove('bg-[#38BDF8]', 'text-white', 'shadow-sm');
            btn.classList.add('text-slate-600');
        });

        // Show active content
        const targetContent = document.getElementById(`tab-content-${tabName}`);
        if (targetContent) {
            targetContent.classList.remove('hidden');
        }

        // Set active button
        const targetBtn = document.getElementById(`tab-btn-${tabName}`);
        if (targetBtn) {
            targetBtn.classList.remove('text-slate-600');
            targetBtn.classList.add('bg-[#38BDF8]', 'text-white', 'shadow-sm');
        }
    }
</script>
@endpush