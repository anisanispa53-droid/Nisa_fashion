@extends('layouts.app')

@section('title', $product->name . ' - Nisa Fashion')
@section('meta_description', Str::limit(strip_tags($product->description), 150))

@section('content')

<!-- Breadcrumb Header -->
<div class="bg-slate-50 border-b border-slate-100 py-4">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex text-xs text-slate-400 gap-2 items-center">
            <a href="{{ route('home') }}" class="hover:text-[#0284C7]">Home</a>
            <span>/</span>
            <a href="{{ route('products.index') }}" class="hover:text-[#0284C7]">Katalog</a>
            @if($product->category)
                <span>/</span>
                <a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}" class="hover:text-[#0284C7]">{{ $product->category->name }}</a>
            @endif
            <span>/</span>
            <span class="text-slate-700 font-semibold truncate max-w-xs">{{ $product->name }}</span>
        </nav>
    </div>
</div>

<!-- Product Main Detail Section -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <!-- Left: Product Image & Badges -->
            <div class="lg:col-span-6 space-y-4">
                <div class="relative rounded-3xl overflow-hidden border border-slate-200/80 aspect-[3/4] bg-slate-100 shadow-lg">
                    <img id="main-product-img" 
                         src="{{ $product->image_url }}" 
                         alt="{{ $product->name }}" 
                         class="w-full h-full object-cover"
                         onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80';">

                    <!-- Floating Badges -->
                    <div class="absolute top-4 left-4 flex flex-col gap-1.5 items-start">
                        @if($product->has_discount)
                            <span class="px-3 py-1 rounded-full bg-rose-500 text-white text-xs font-extrabold uppercase tracking-wider shadow">
                                Diskon {{ $product->discount_percentage }}%
                            </span>
                        @endif

                        @if($product->is_bestseller)
                            <span class="px-3 py-1 rounded-full bg-amber-500 text-white text-xs font-bold uppercase tracking-wider shadow flex items-center gap-1">
                                <i class="fa-solid fa-crown text-[10px]"></i> Bestseller
                            </span>
                        @endif

                        @if($product->is_trending)
                            <span class="px-3 py-1 rounded-full bg-[#38BDF8] text-slate-900 text-xs font-bold uppercase tracking-wider shadow flex items-center gap-1">
                                <i class="fa-solid fa-fire text-rose-500"></i> Trending
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Product Guarantees -->
                <div class="grid grid-cols-3 gap-3 pt-2">
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                        <i class="fa-solid fa-shield-halved text-[#0284C7] text-base mb-1"></i>
                        <p class="text-[11px] font-bold text-slate-700">100% Original</p>
                        <p class="text-[10px] text-slate-400">Butik Nisa Fashion</p>
                    </div>
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                        <i class="fa-solid fa-truck-fast text-emerald-500 text-base mb-1"></i>
                        <p class="text-[11px] font-bold text-slate-700">Pengiriman Cepat</p>
                        <p class="text-[10px] text-slate-400">Seluruh Indonesia</p>
                    </div>
                    <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 text-center">
                        <i class="fa-solid fa-comments text-amber-500 text-base mb-1"></i>
                        <p class="text-[11px] font-bold text-slate-700">Fast Response</p>
                        <p class="text-[10px] text-slate-400">Langsung via WA</p>
                    </div>
                </div>
            </div>

            <!-- Right: Product Information & Ordering Form -->
            <div class="lg:col-span-6 space-y-6">
                
                <!-- Category & Views -->
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 rounded-full bg-sky-50 text-[#0284C7] text-xs font-extrabold uppercase tracking-wider">
                        {{ $product->category ? $product->category->name : 'Busana Wanita' }}
                    </span>
                    <span class="text-xs text-slate-400 flex items-center gap-1">
                        <i class="fa-regular fa-eye"></i> Dilihat {{ $product->views_count }} kali
                    </span>
                </div>

                <!-- Product Name -->
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-slate-900 leading-tight">
                    {{ $product->name }}
                </h1>

                <!-- Rating & Reviews -->
                <div class="flex items-center gap-3">
                    <div class="flex text-amber-400 text-sm">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa-solid fa-star"></i>
                        @endfor
                    </div>
                    <span class="text-xs font-bold text-slate-700">({{ $product->rating }} / 5.0)</span>
                    <span class="text-xs text-slate-400">• {{ $product->reviews_count }} Ulasan Pelanggan</span>
                    <span class="text-xs text-emerald-600 font-semibold">• {{ $product->wa_clicks_count }} Orang Telah Memesan</span>
                </div>

                <!-- Price Box -->
                <div class="p-5 rounded-2xl bg-gradient-to-r from-sky-50/70 to-slate-50 border border-sky-100 flex items-baseline gap-4">
                    <span class="font-serif text-3xl sm:text-4xl font-bold text-[#0284C7]">
                        {{ $product->formatted_discount_price }}
                    </span>
                    @if($product->has_discount)
                        <span class="text-base text-slate-400 line-through">
                            {{ $product->formatted_price }}
                        </span>
                        <span class="px-2 py-0.5 rounded-md bg-rose-100 text-rose-700 text-xs font-extrabold">
                            Hemat {{ $product->discount_percentage }}%
                        </span>
                    @endif
                </div>

                <!-- Form Pemesanan WhatsApp -->
                <form action="{{ route('products.wa-click', $product->id) }}" method="POST" class="space-y-6 pt-2">
                    @csrf
                    
                    <!-- Customer Name (Optional input if guest) -->
                    @guest
                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                Nama Anda (Untuk Sapaan WhatsApp)
                            </label>
                            <input type="text" name="customer_name" placeholder="Contoh: Sisca / Dinda" 
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-xs focus:outline-none focus:border-[#38BDF8]">
                        </div>
                    @endguest

                    <!-- Size Selection -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Pilih Ukuran
                            </label>
                            <span class="text-[11px] text-[#0284C7] font-semibold">Tersedia: {{ implode(', ', $product->sizes_array) }}</span>
                        </div>

                        <div class="flex flex-wrap gap-2.5">
                            @foreach($product->sizes_array as $index => $size)
                                <label class="cursor-pointer">
                                    <input type="radio" name="size" value="{{ $size }}" {{ $index === 0 ? 'checked' : '' }} class="peer sr-only">
                                    <span class="inline-flex items-center justify-center min-w-[50px] px-4 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-slate-700 peer-checked:bg-[#38BDF8] peer-checked:text-white peer-checked:border-[#38BDF8] hover:border-slate-400 transition shadow-sm">
                                        {{ $size }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- Quantity & Stock -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Jumlah Pesanan
                        </label>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-white shadow-sm">
                                <button type="button" onclick="decrementQty()" class="px-3 py-2 text-slate-500 hover:bg-slate-100 font-bold transition">-</button>
                                <input type="number" id="qty-input" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-14 text-center border-none text-xs font-bold focus:ring-0">
                                <button type="button" onclick="incrementQty()" class="px-3 py-2 text-slate-500 hover:bg-slate-100 font-bold transition">+</button>
                            </div>
                            <span class="text-xs text-slate-500">
                                Sisa Stok: <strong class="text-slate-800">{{ $product->stock }} pcs</strong>
                            </span>
                        </div>
                    </div>

                    <!-- Optional Notes -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Catatan Khusus (Opsional)
                        </label>
                        <textarea name="notes" rows="2" placeholder="Contoh: Tolong kirimkan foto asli detail warna di pencahayaan terang..." 
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-xs focus:outline-none focus:border-[#38BDF8]"></textarea>
                    </div>

                    <!-- Primary WhatsApp Ordering Button & Wishlist -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-2">
                        <!-- Tombol Pesan via WhatsApp -->
                        <button type="submit" 
                                class="flex-1 py-4 px-6 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white font-extrabold text-sm flex items-center justify-center gap-2 shadow-xl shadow-emerald-500/25 hover:shadow-emerald-600/35 hover:-translate-y-0.5 transition duration-300">
                            <i class="fa-brands fa-whatsapp text-2xl"></i>
                            <span>Pesan Sekarang via WhatsApp</span>
                        </button>

                        <!-- Tambah ke Wishlist -->
                        <button type="button" 
                                onclick="toggleWishlist({{ $product->id }}, this)" 
                                class="py-4 px-6 rounded-full border border-slate-200 hover:border-rose-400 bg-white hover:bg-rose-50 text-slate-700 hover:text-rose-600 font-bold text-xs flex items-center justify-center gap-2 transition shadow-sm">
                            <i class="{{ in_array($product->id, session('wishlist', [])) ? 'fa-solid fa-heart text-rose-500' : 'fa-regular fa-heart' }} text-base"></i>
                            <span class="whitespace-nowrap">Wishlist</span>
                        </button>
                    </div>

                </form>

                <!-- Deskripsi Produk -->
                <div class="pt-6 border-t border-slate-100">
                    <h3 class="font-serif text-lg font-bold text-slate-900 mb-2">Deskripsi Produk</h3>
                    <div class="text-slate-600 text-xs sm:text-sm leading-relaxed whitespace-pre-line">
                        {{ $product->description }}
                    </div>
                </div>

            </div>

        </div>

        <!-- Related Products Section -->
        @if($relatedProducts->count() > 0)
            <div class="mt-20 pt-12 border-t border-slate-100">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <span class="text-[#0284C7] text-xs font-bold uppercase tracking-widest block mb-1">Rekomendasi Butik</span>
                        <h2 class="font-serif text-2xl sm:text-3xl font-bold text-slate-900">Produk Serupa Lainnya</h2>
                    </div>
                    <a href="{{ route('products.index', ['kategori' => $product->category ? $product->category->slug : '']) }}" class="text-xs font-bold text-[#0284C7] hover:underline">
                        Lihat Kategori Ini →
                    </a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedProducts as $related)
                        @include('products.partials.card', ['product' => $related])
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>

@endsection

@push('scripts')
<script>
    function incrementQty() {
        const input = document.getElementById('qty-input');
        if (input) {
            let val = parseInt(input.value) || 1;
            const max = parseInt(input.max) || 999;
            if (val < max) input.value = val + 1;
        }
    }
    function decrementQty() {
        const input = document.getElementById('qty-input');
        if (input) {
            let val = parseInt(input.value) || 1;
            if (val > 1) input.value = val - 1;
        }
    }
</script>
@endpush

