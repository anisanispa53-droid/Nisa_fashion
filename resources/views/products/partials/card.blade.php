@php
    $isInWishlist = in_array($product->id, session('wishlist', []));
@endphp

<div class="bg-[#F8FAFC] rounded-2xl overflow-hidden border border-slate-200/80 hover:border-[#38BDF8] shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between group">
    
    <!-- Top Image Container -->
    <div class="relative aspect-[3/4] overflow-hidden bg-slate-200">
        <a href="{{ route('products.show', $product->slug) }}" class="block w-full h-full">
            <img src="{{ $product->image_url }}" 
                 alt="{{ $product->name }}" 
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                 onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80';">
        </a>

        <!-- Badges (Discount, Bestseller, Trending) -->
        <div class="absolute top-3 left-3 flex flex-col gap-1 items-start z-10 pointer-events-none">
            @if($product->has_discount)
                <span class="px-2.5 py-0.5 rounded-full bg-rose-500 text-white text-[10px] font-extrabold uppercase tracking-wider shadow-sm">
                    -{{ $product->discount_percentage }}%
                </span>
            @endif

            @if($product->is_bestseller)
                <span class="px-2.5 py-0.5 rounded-full bg-amber-500 text-white text-[10px] font-extrabold uppercase tracking-wider shadow-sm flex items-center gap-1">
                    <i class="fa-solid fa-crown text-[9px]"></i> Bestseller
                </span>
            @elseif($product->is_trending)
                <span class="px-2.5 py-0.5 rounded-full bg-[#38BDF8] text-slate-900 text-[10px] font-extrabold uppercase tracking-wider shadow-sm flex items-center gap-1">
                    <i class="fa-solid fa-fire text-[9px] text-rose-500"></i> Trending
                </span>
            @endif
        </div>

        <!-- Wishlist Button (Heart) -->
        <button type="button" 
                onclick="toggleWishlist({{ $product->id }}, this)" 
                class="absolute top-3 right-3 w-9 h-9 rounded-full bg-white/90 backdrop-blur-sm hover:bg-white text-slate-700 hover:text-rose-500 flex items-center justify-center shadow-md transition z-10"
                title="Simpan ke Wishlist">
            <i class="{{ $isInWishlist ? 'fa-solid fa-heart text-rose-500' : 'fa-regular fa-heart text-slate-400' }} text-sm transition"></i>
        </button>

        <!-- Quick View Pill Overlay on Hover -->
        <a href="{{ route('products.show', $product->slug) }}" 
           class="absolute bottom-3 left-1/2 -translate-x-1/2 bg-slate-900/85 hover:bg-slate-900 text-white text-[11px] font-bold px-4 py-1.5 rounded-full opacity-0 group-hover:opacity-100 transition-all duration-300 shadow-md whitespace-nowrap">
            <i class="fa-solid fa-eye text-xs mr-1"></i> Lihat Detail
        </a>
    </div>

    <!-- Product Details Content -->
    <div class="p-4 flex-1 flex flex-col justify-between">
        
        <div>
            <!-- Category & Rating -->
            <div class="flex items-center justify-between text-[11px] text-slate-400 mb-1.5">
                <span class="font-semibold uppercase tracking-wider text-[#0284C7]">
                    {{ $product->category ? $product->category->name : 'Busana Wanita' }}
                </span>
                <span class="flex items-center gap-1 text-slate-600 font-bold">
                    <i class="fa-solid fa-star text-amber-400 text-[10px]"></i>
                    {{ $product->rating }}
                </span>
            </div>

            <!-- Product Title -->
            <h3 class="font-semibold text-sm text-slate-900 group-hover:text-[#0284C7] transition line-clamp-1 mb-2 leading-snug">
                <a href="{{ route('products.show', $product->slug) }}">
                    {{ $product->name }}
                </a>
            </h3>

            <!-- Sizes Available Pill -->
            <div class="flex items-center gap-1 text-[10px] text-slate-500 mb-3">
                <span class="text-slate-400">Ukuran:</span>
                @foreach(array_slice($product->sizes_array, 0, 4) as $s)
                    <span class="px-1.5 py-0.5 bg-slate-200/70 rounded text-[9px] font-bold text-slate-700">{{ $s }}</span>
                @endforeach
            </div>
        </div>

        <!-- Price Section & Buttons -->
        <div class="pt-2 border-t border-slate-200/70">
            <div class="mb-3">
                @if($product->has_discount)
                    <div class="flex items-baseline gap-2">
                        <span class="text-base font-extrabold text-[#0284C7]">
                            {{ $product->formatted_discount_price }}
                        </span>
                        <span class="text-xs text-slate-400 line-through">
                            {{ $product->formatted_price }}
                        </span>
                    </div>
                @else
                    <span class="text-base font-extrabold text-slate-900">
                        {{ $product->formatted_price }}
                    </span>
                @endif
            </div>

            <!-- Action Buttons: Detail & Beli via WA -->
            <div class="grid grid-cols-2 gap-2">
                <a href="{{ route('products.show', $product->slug) }}" 
                   class="py-2 px-2.5 rounded-full border border-slate-200 hover:border-slate-900 bg-white text-slate-700 hover:text-slate-900 text-xs font-bold text-center transition">
                    Detail
                </a>
                
                <a href="{{ route('products.wa-click', $product->id) }}" 
                   class="py-2 px-2.5 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold text-center transition flex items-center justify-center gap-1 shadow-sm shadow-emerald-500/20"
                   title="Pesan via WhatsApp">
                    <i class="fa-brands fa-whatsapp text-sm"></i>
                    <span>Beli WA</span>
                </a>
            </div>
        </div>

    </div>

</div>

